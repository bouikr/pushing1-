<?php
// app/Controllers/AuthController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ============================================
    // LOGIN (inchangé)
    // ============================================

    public function loginForm()
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->renderAuth('auth/login', array(
            'title' => 'Connexion',
            'csrf_token' => $_SESSION['csrf_token']
        ));
    }

    public function login()
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Token CSRF invalide.');
            header('Location: /login');
            exit;
        }

        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        // Validation basique
        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Tous les champs sont obligatoires.');
            header('Location: /login');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Email invalide.');
            header('Location: /login');
            exit;
        }

        // Recherche l'utilisateur
        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Email ou mot de passe incorrect.');
            header('Location: /login');
            exit;
        }

        // Connexion reussie
        $_SESSION['user'] = array(
            'id' => $user['id'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email'],
            'role' => $user['role'],
            'cne' => $user['cne']
        );

        $redirect = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : '/';
        unset($_SESSION['redirect_after_login']);

        $_SESSION['flash'] = array('type' => 'success', 'message' => 'Bienvenue, ' . htmlspecialchars($user['prenom']) . ' !');
        
        header('Location: ' . $redirect);
        exit;
    }

    // ============================================
    // REGISTER — AVEC OLD INPUT
    // ============================================

    public function registerForm()
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->renderAuth('auth/register', array(
            'title' => 'Inscription',
            'csrf_token' => $_SESSION['csrf_token']
        ));
    }

    public function register()
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Token CSRF invalide.');
            header('Location: /register');
            exit;
        }

        // Recuperation et nettoyage
        $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
        $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
        $cne = isset($_POST['cne']) ? trim($_POST['cne']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $passwordConfirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

        // --- VALIDATIONS ---

        $errors = array();

        if (empty($nom) || strlen($nom) < 2) {
            $errors[] = 'Le nom doit contenir au moins 2 caracteres.';
        }
        if (empty($prenom) || strlen($prenom) < 2) {
            $errors[] = 'Le prenom doit contenir au moins 2 caracteres.';
        }
        if (empty($cne)) {
            $errors[] = 'Le CNE est obligatoire.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caracteres.';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }

        // ============================================
        // ERREURS DE VALIDATION — Sauvegarde old input
        // ============================================
        if (!empty($errors)) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => implode(' ', $errors));
            
            // SAUVEGARDE les valeurs saisies pour re-affichage
            $_SESSION['old'] = array(
                'nom' => $nom,
                'prenom' => $prenom,
                'cne' => $cne,
                'email' => $email
            );
            
            header('Location: /register');
            exit;
        }

        // ============================================
        // EMAIL DEJA UTILISE — Sauvegarde old input
        // ============================================
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Cet email est deja utilise.');
            
            // SAUVEGARDE les valeurs saisies
            $_SESSION['old'] = array(
                'nom' => $nom,
                'prenom' => $prenom,
                'cne' => $cne,
                'email' => $email
            );
            
            header('Location: /register');
            exit;
        }

        // ============================================
        // CNE DEJA ENREGISTRE — Sauvegarde old input
        // ============================================
        if ($this->userModel->findByCne($cne)) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Ce CNE est deja enregistre.');
            
            // SAUVEGARDE les valeurs saisies
            $_SESSION['old'] = array(
                'nom' => $nom,
                'prenom' => $prenom,
                'cne' => $cne,
                'email' => $email
            );
            
            header('Location: /register');
            exit;
        }

        // ============================================
        // CREATION REUSSIE — Supprime old input
        // ============================================
        try {
            $this->userModel->create(array(
                'nom' => htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'),
                'prenom' => htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'),
                'email' => $email,
                'password' => $password,
                'password_confirm' => $passwordConfirm,
                'cne' => htmlspecialchars($cne, ENT_QUOTES, 'UTF-8'),
                'role' => 'etudiant'
            ));

            // Supprime old input en cas de succes
            unset($_SESSION['old']);

            $_SESSION['flash'] = array('type' => 'success', 'message' => 'Compte cree avec succes ! Connectez-vous.');
            header('Location: /login');
            exit;

        } catch (\Exception $e) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Erreur lors de la creation du compte.');
            
            // SAUVEGARDE les valeurs saisies meme en cas d'erreur BDD
            $_SESSION['old'] = array(
                'nom' => $nom,
                'prenom' => $prenom,
                'cne' => $cne,
                'email' => $email
            );
            
            header('Location: /register');
            exit;
        }
    }

    // ============================================
    // LOGOUT (inchangé)
    // ============================================

    public function logout()
    {
        $_SESSION = array();
        
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        
        session_destroy();
        
        header('Location: /');
        exit;
    }

    // ============================================
    // CSRF (inchangé)
    // ============================================

    private function verifyCsrfToken()
    {
        $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        $sessionToken = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';
        
        unset($_SESSION['csrf_token']);
        
        return !empty($token) && !empty($sessionToken) 
            && hash_equals($sessionToken, $token);
    }
}