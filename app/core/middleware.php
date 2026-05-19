<?php
// app/Controllers/EmpruntController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Emprunt;

class EmpruntController extends Controller
{
    public function emprunter(int $livreId): void
    {
        Middleware::requireAuth(); // ← bloque si non connecté
        
        $userId = $_SESSION['user']['id'];
        $emprunt = new Emprunt();
        
        try {
            $emprunt->emprunter($userId, $livreId);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Livre emprunté avec succès !'];
        } catch (\Exception $e) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $e->getMessage()];
        }
        
        header('Location: /livres/' . $livreId);
        exit;
    }

    public function mesEmprunts(): void
    {
        Middleware::requireAuth();
        
        $emprunt = new Emprunt();
        $mesEmprunts = $emprunt->getMesEmprunts($_SESSION['user']['id']);
        
        $this->render('emprunts/mes-emprunts', [
            'title' => 'Mes emprunts',
            'emprunts' => $mesEmprunts
        ]);
    }
}