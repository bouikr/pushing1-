<?php
// app/Controllers/AdminController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Livre;
use App\Models\Emprunt;
use App\Models\User;

class AdminController extends Controller
{
    private $livreModel;
    private $empruntModel;
    private $userModel;

    public function __construct()
    {
        $this->livreModel = new Livre();
        $this->empruntModel = new Emprunt();
        $this->userModel = new User();
    }

    /**
     * Dashboard admin avec statistiques
     */
    public function dashboard()
    {
        Middleware::requireAdmin();

        $totalLivres = $this->livreModel->countTotal();
        $empruntsActifs = $this->empruntModel->countActifs();
        $empruntsRetard = $this->empruntModel->countEnRetard();
        $totalUsers = $this->userModel->countTotal();

        $topLivres = $this->empruntModel->topLivresEmpruntes(5);
        $retards = $this->empruntModel->getEnRetard();
        $activiteRecente = $this->empruntModel->getActiviteRecente(10);
        $empruntsAttente = $this->empruntModel->findEnAttente();

        $this->render('admin/dashboard', array(
            'title' => 'Tableau de bord',
            'kpis' => array(
                'totalLivres' => $totalLivres,
                'empruntsActifs' => $empruntsActifs,
                'empruntsRetard' => $empruntsRetard,
                'totalUsers' => $totalUsers
            ),
            'topLivres' => $topLivres,
            'retards' => $retards,
            'activiteRecente' => $activiteRecente,
            'empruntsAttente' => $empruntsAttente
        ));
    }

    /**
     * Liste des utilisateurs avec filtre
     */
    public function users()
    {
        Middleware::requireAdmin();

        $role = isset($_GET['role']) ? $_GET['role'] : null;
        $users = $this->userModel->findAllWithFilter($role);

        $this->render('admin/users', array(
            'title' => 'Gestion des utilisateurs',
            'users' => $users,
            'filtreActif' => $role
        ));
    }

    /**
     * Profil detaille d'un etudiant
     */
    public function showUser($id)
    {
        Middleware::requireAdmin();

        $data = $this->userModel->findWithEmpruntsActifs($id);

        if (!$data) {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Utilisateur non trouve.');
            header('Location: /admin/users');
            exit;
        }

        $this->render('admin/user-show', array(
            'title' => 'Profil : ' . $data['user']['prenom'] . ' ' . $data['user']['nom'],
            'data' => $data
        ));
    }

    /**
     * Active/desactive un compte
     */
    public function toggleUser($id)
    {
        Middleware::requireAdmin();

        $success = $this->userModel->toggleActif($id);

        if ($success) {
            $_SESSION['flash'] = array('type' => 'success', 'message' => 'Statut du compte mis a jour.');
        } else {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Erreur lors de la mise a jour.');
        }

        header('Location: /admin/users');
        exit;
    }

    /**
     * Validation manuelle des emprunts
     */
    public function validations()
    {
        Middleware::requireAdmin();

        $empruntsAttente = $this->empruntModel->findEnAttente();

        $this->render('admin/validations', array(
            'title' => 'Validation des emprunts',
            'emprunts' => $empruntsAttente
        ));
    }

    /**
     * Valide un emprunt
     */
    public function validerEmprunt($id)
    {
        Middleware::requireAdmin();

        $success = $this->empruntModel->valider($id);

        if ($success) {
            $_SESSION['flash'] = array('type' => 'success', 'message' => 'Emprunt valide avec succes.');
        } else {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Erreur lors de la validation.');
        }

        header('Location: /admin/validations');
        exit;
    }

    /**
     * Refuse un emprunt
     */
    public function refuserEmprunt($id)
    {
        Middleware::requireAdmin();

        $success = $this->empruntModel->refuser($id);

        if ($success) {
            $_SESSION['flash'] = array('type' => 'success', 'message' => 'Emprunt refuse.');
        } else {
            $_SESSION['flash'] = array('type' => 'error', 'message' => 'Erreur lors du refus.');
        }

        header('Location: /admin/validations');
        exit;
    }
}