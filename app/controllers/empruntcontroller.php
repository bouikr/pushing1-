<?php
// app/Controllers/EmpruntController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Emprunt;

class EmpruntController extends Controller
{
    public function mesEmprunts()
    {
        Middleware::requireAuth();
        
        $userId = $_SESSION['user']['id'];
        
        $empruntModel = new Emprunt();
        $emprunts = $empruntModel->getMesEmprunts($userId);
        
        // ========== VERIFIE QUE CES 3 VARIABLES SONT PASSEES ==========
        $this->render('emprunts/mes_emprunts', array(
            'title' => 'Mes emprunts',
            'user' => $_SESSION['user'],      // ← INDISPENSABLE
            'emprunts' => $emprunts            // ← INDISPENSABLE
        ));
    }
}