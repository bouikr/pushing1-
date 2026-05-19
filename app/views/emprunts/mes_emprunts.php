<?php
// app/Views/emprunts/mes_emprunts.php

// ========== PROTECTIONS OBLIGATOIRES ==========
// Si le contrôleur ne passe pas ces variables, on définit des valeurs par défaut

$user = isset($user) ? $user : array(
    'prenom' => '',
    'nom' => ''
);

$emprunts = isset($emprunts) ? $emprunts : array();

$title = isset($title) ? $title : 'Mes emprunts';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> — LibrUCA</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f6f2;
            color: #0c1420;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 1.8rem;
            color: #0d2545;
            margin-bottom: .3rem;
        }
        
        .page-header p {
            color: #607080;
        }
        
        .welcome {
            background: white;
            border-left: 4px solid #006233;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 0 5px 5px 0;
        }
        
        .date {
            color: #607080;
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }
        
        /* KPIs */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .kpi-card {
            background: white;
            border: 1px solid #d8e0ea;
            border-radius: 5px;
            padding: 1.2rem;
            text-align: center;
        }
        
        .kpi-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #006233;
        }
        
        .kpi-card.retard .kpi-value {
            color: #c0392b;
        }
        
        .kpi-label {
            font-size: .75rem;
            color: #607080;
            text-transform: uppercase;
            margin-top: .3rem;
        }
        
        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        
        .data-table th {
            background: #0d2545;
            color: white;
            padding: .8rem 1rem;
            text-align: left;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }
        
        .data-table td {
            padding: .8rem 1rem;
            border-bottom: 1px solid #f0f4fb;
        }
        
        .data-table tr:hover {
            background: #f8fafd;
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: .2rem .5rem;
            border-radius: 3px;
            font-size: .75rem;
            font-weight: 600;
        }
        
        .badge-cours { background: #e0e7ff; color: #3730a3; }
        .badge-rendu { background: #f0fdf4; color: #166534; }
        .badge-retard { background: #fef2f2; color: #991b1b; }
        
        .penalite {
            color: #c0392b;
            font-weight: 600;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 5px;
        }
        
        .empty-state .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: .6rem 1.2rem;
            background: #006233;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- Header -->
    <div class="page-header">
        <h1><?php echo htmlspecialchars($title); ?></h1>
        <p>Historique et suivi de vos emprunts.</p>
    </div>
    
    <!-- Welcome -->
    <div class="welcome">
        Bienvenue, <strong><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></strong>
    </div>
    
    <!-- Date -->
    <div class="date">
        <?php echo date('d/m/Y'); ?>
    </div>

    <?php
    // ========== CALCULS SECURISES ==========
    $enCours = array();
    $enRetard = array();
    $rendus = array();
    $totalPenalites = 0;
    
    if (!empty($emprunts) && is_array($emprunts)) {
        foreach ($emprunts as $e) {
            if (!isset($e['statut'])) continue;
            
            if ($e['statut'] === 'en_cours') {
                $enCours[] = $e;
                if (isset($e['date_retour_prev']) && strtotime($e['date_retour_prev']) < time()) {
                    $enRetard[] = $e;
                }
            } elseif ($e['statut'] === 'rendu') {
                $rendus[] = $e;
            }
            
            if (isset($e['penalite']) && $e['penalite'] > 0) {
                $totalPenalites += (float)$e['penalite'];
            }
        }
    }
    ?>

    <!-- KPIs -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-value"><?php echo count($enCours); ?></div>
            <div class="kpi-label">En cours</div>
        </div>
        <div class="kpi-card retard">
            <div class="kpi-value"><?php echo count($enRetard); ?></div>
            <div class="kpi-label">En retard</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value"><?php echo count($rendus); ?></div>
            <div class="kpi-label">Rendus</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-value"><?php echo number_format($totalPenalites, 2); ?> MAD</div>
            <div class="kpi-label">Penalites</div>
        </div>
    </div>

    <!-- Table -->
    <?php if (empty($emprunts)): ?>
        <div class="empty-state">
            <div class="icon">📚</div>
            <p>Vous n'avez aucun emprunt enregistre.</p>
            <a href="/livres" class="btn">Parcourir le catalogue</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date d'emprunt</th>
                    <th>Retour prevu</th>
                    <th>Statut</th>
                    <th>Penalite</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emprunts as $emp): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars(isset($emp['livre_titre']) ? $emp['livre_titre'] : 'Livre inconnu'); ?>
                        </td>
                        <td>
                            <?php echo (isset($emp['date_emprunt']) && $emp['date_emprunt']) ? date('d/m/Y', strtotime($emp['date_emprunt'])) : '-'; ?>
                        </td>
                        <td>
                            <?php 
                            if (isset($emp['date_retour_prev']) && $emp['date_retour_prev']) {
                                $datePrev = strtotime($emp['date_retour_prev']);
                                $isRetard = (isset($emp['statut']) && $emp['statut'] === 'en_cours' && $datePrev < time());
                                echo '<span style="color:' . ($isRetard ? '#c0392b' : 'inherit') . '">';
                                echo date('d/m/Y', $datePrev);
                                if ($isRetard) {
                                    echo ' <span class="badge badge-retard">RETARD</span>';
                                }
                                echo '</span>';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            $statut = isset($emp['statut']) ? $emp['statut'] : 'inconnu';
                            if ($statut === 'en_cours'): 
                            ?>
                                <span class="badge badge-cours">En cours</span>
                            <?php elseif ($statut === 'rendu'): ?>
                                <span class="badge badge-rendu">Rendu</span>
                            <?php elseif ($statut === 'retard'): ?>
                                <span class="badge badge-retard">Retard</span>
                            <?php else: ?>
                                <span class="badge"><?php echo htmlspecialchars($statut); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($emp['penalite'])): ?>
                                <span class="penalite"><?php echo number_format((float)$emp['penalite'], 2); ?> MAD</span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

</body>
</html>