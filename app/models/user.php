<?php
// app/Models/User.php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected $table = 'users';

    /**
     * Recherche un utilisateur par email
     */
    public function findByEmail($email)
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();
        return $user ? $user : null;
    }

    /**
     * Recherche un utilisateur par CNE
     */
    public function findByCne($cne)
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE cne = :cne LIMIT 1");
        $stmt->bindValue(':cne', $cne, \PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();
        return $user ? $user : null;
    }

    /**
     * Cree un nouvel utilisateur avec mot de passe hache
     */
    public function create(array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        unset($data['password_confirm']);

        return parent::create($data);
    }

    // ============================================
    // METHODES POUR LA GESTION ADMIN
    // ============================================

    /**
     * Nombre total d'utilisateurs
     */
    public function countTotal()
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $stmt->fetch();
        return $result ? (int) $result['total'] : 0;
    }

    /**
     * Liste tous les utilisateurs avec filtre par role
     */
    public function findAllWithFilter($role = null)
    {
        $pdo = Database::getInstance();
        
        if ($role && in_array($role, array('etudiant', 'admin'))) {
            $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE role = :role ORDER BY created_at DESC");
            $stmt->bindValue(':role', $role, \PDO::PARAM_STR);
            $stmt->execute();
        } else {
            $stmt = $pdo->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        }
        
        return $stmt->fetchAll();
    }

    /**
     * Active ou desactive un compte
     */
    public function toggleActif($id)
    {
        $pdo = Database::getInstance();
        
        // Recupere l'etat actuel
        $stmt = $pdo->prepare("SELECT actif FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();
        
        if (!$user) {
            return false;
        }
        
        $nouvelEtat = $user['actif'] ? 0 : 1;
        
        $stmt = $pdo->prepare("UPDATE {$this->table} SET actif = :actif WHERE id = :id");
        $stmt->bindValue(':actif', $nouvelEtat, \PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Recupere un utilisateur avec ses emprunts actifs
     */
    public function findWithEmpruntsActifs($id)
    {
        $pdo = Database::getInstance();
        
        // Utilisateur
        $stmt = $pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();
        
        if (!$user) {
            return null;
        }
        
        // Emprunts actifs
        $stmt = $pdo->prepare("
            SELECT e.*, l.titre as livre_titre, l.isbn, c.nom as categorie
            FROM emprunts e
            JOIN livres l ON e.livre_id = l.id
            LEFT JOIN categories c ON l.categorie_id = c.id
            WHERE e.user_id = :user_id AND e.statut = 'en_cours'
            ORDER BY e.date_emprunt DESC
        ");
        $stmt->bindValue(':user_id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $empruntsActifs = $stmt->fetchAll();
        
        // Historique complet
        $stmt = $pdo->prepare("
            SELECT e.*, l.titre as livre_titre
            FROM emprunts e
            JOIN livres l ON e.livre_id = l.id
            WHERE e.user_id = :user_id
            ORDER BY e.date_emprunt DESC
            LIMIT 10
        ");
        $stmt->bindValue(':user_id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        $historique = $stmt->fetchAll();
        
        return array(
            'user' => $user,
            'emprunts_actifs' => $empruntsActifs,
            'historique' => $historique,
            'nb_emprunts_actifs' => count($empruntsActifs),
            'nb_emprunts_total' => count($historique)
        );
    }
}