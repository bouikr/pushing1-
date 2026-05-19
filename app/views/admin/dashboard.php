<?php
// app/Views/admin/dashboard.php

$kpis = isset($kpis) ? $kpis : array(
    'totalLivres' => 0,
    'empruntsActifs' => 0,
    'empruntsRetard' => 0,
    'totalUsers' => 0
);
$topLivres = isset($topLivres) ? $topLivres : array();
$retards = isset($retards) ? $retards : array();
$activiteRecente = isset($activiteRecente) ? $activiteRecente : array();
$empruntsAttente = isset($empruntsAttente) ? $empruntsAttente : array();

$totalPenalites = 0;
foreach ($retards as $r) {
    $totalPenalites += (float) $r['penalite'];
}
?>

<style>
/* ... (meme CSS que precedemment) ... */

/* Compteur badge */
.badge-count {
    margin-left: auto;
    background: var(--red);
    color: white;
    font-size: .7rem;
    padding: .15rem .5rem;
    border-radius: 10px;
    font-weight: 700;
}

/* Section validations en attente */
.attente-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
}

.attente-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 1.2rem;
    border-left: 3px solid var(--uca-gold);
}

.attente-card .etudiant {
    font-weight: 600;
    color: var(--ensa-navy);
    margin-bottom: .3rem;
}

.attente-card .livre {
    color: var(--muted);
    font-size: .85rem;
    margin-bottom: .8rem;
}

.attente-card .meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .78rem;
    color: var(--muted);
    margin-bottom: 1rem;
}

.attente-actions {
    display: flex;
    gap: .5rem;
}

.btn-sm {
    padding: .4rem .8rem;
    border: none;
    border-radius: 4px;
    font-size: .78rem;
    cursor: pointer;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
}

.btn-success {
    background: var(--uca-green);
    color: white;
}

.btn-danger {
    background: var(--red);
    color: white;
}
</style>

<div class="admin-dashboard">
    
    <div class="page-header">
        <h1>Tableau de bord</h1>
        <p>Vue d'ensemble de la bibliotheque — <?php echo date('d/m/Y'); ?></p>
    </div>

    <!-- ========== KPIs ========== -->
    <div class="kpi-grid">
        <div class="kpi-card livres">
            <div class="kpi-icon">📚</div>
            <div class="kpi-value"><?php echo number_format($kpis['totalLivres']); ?></div>
            <div class="kpi-label">Total livres</div>
        </div>
        <div class="kpi-card actifs">
            <div class="kpi-icon">📖</div>
            <div class="kpi-value"><?php echo number_format($kpis['empruntsActifs']); ?></div>
            <div class="kpi-label">Emprunts actifs</div>
        </div>
        <div class="kpi-card retard">
            <div class="kpi-icon">⚠️</div>
            <div class="kpi-value"><?php echo number_format($kpis['empruntsRetard']); ?></div>
            <div class="kpi-label">En retard</div>
        </div>
        <div class="kpi-card users">
            <div class="kpi-icon">👥</div>
            <div class="kpi-value"><?php echo number_format($kpis['totalUsers']); ?></div>
            <div class="kpi-label">Utilisateurs</div>
        </div>
    </div>

    <!-- ========== Emprunts en attente (alerte) ========== -->
    <?php if (!empty($empruntsAttente)): ?>
    <div class="section" style="border-left: 3px solid var(--uca-gold);">
        <div class="section-header" style="background: linear-gradient(135deg, #1a0e00, #2a1800);">
            <span>⏳</span>
            <h3>Emprunts en attente de validation</h3>
            <span class="badge-count"><?php echo count($empruntsAttente); ?></span>
        </div>
        <div class="section-body">
            <div class="attente-grid">
                <?php foreach (array_slice($empruntsAttente, 0, 3) as $attente): ?>
                <div class="attente-card">
                    <div class="etudiant">
                        <?php echo htmlspecialchars($attente['user_prenom'] . ' ' . $attente['user_nom']); ?>
                        <small style="color: var(--muted);">(<?php echo htmlspecialchars($attente['cne']); ?>)</small>
                    </div>
                    <div class="livre">📖 <?php echo htmlspecialchars($attente['livre_titre']); ?></div>
                    <div class="meta">
                        <span>Demande du <?php echo date('d/m/Y', strtotime($attente['date_emprunt'])); ?></span>
                        <span><?php echo $attente['nb_exemplaires']; ?> ex. dispo.</span>
                    </div>
                    <div class="attente-actions">
                        <form action="/admin/emprunts/<?php echo $attente['id']; ?>/valider" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                            <button type="submit" class="btn-sm btn-success">✅ Valider</button>
                        </form>
                        <form action="/admin/emprunts/<?php echo $attente['id']; ?>/refuser" method="POST" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                            <button type="submit" class="btn-sm btn-danger">❌ Refuser</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($empruntsAttente) > 3): ?>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="/admin/validations" style="color: var(--uca-gold); font-size: .9rem; text-decoration: none;">
                    Voir les <?php echo count($empruntsAttente); ?> demandes →
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem;">
        
        <!-- Top 5 Livres -->
        <div class="section">
            <div class="section-header">
                <span>🏆</span>
                <h3>Top 5 livres empruntes</h3>
            </div>
            <div class="section-body">
                <?php if (empty($topLivres)): ?>
                    <p style="color: #607080; text-align: center; padding: 1rem;">Aucun emprunt enregistre.</p>
                <?php else: ?>
                    <?php foreach ($topLivres as $index => $livre): ?>
                        <?php 
                        $rankClass = '';
                        if ($index === 0) $rankClass = 'gold';
                        elseif ($index === 1) $rankClass = 'silver';
                        elseif ($index === 2) $rankClass = 'bronze';
                        
                        $maxEmprunts = isset($topLivres[0]['nb_emprunts']) ? $topLivres[0]['nb_emprunts'] : 1;
                        $pct = ($livre['nb_emprunts'] / $maxEmprunts) * 100;
                        ?>
                        <div class="top-item">
                            <span class="top-rank <?php echo $rankClass; ?>"><?php echo $index + 1; ?></span>
                            <span class="top-title"><?php echo htmlspecialchars($livre['titre']); ?></span>
                            <span class="top-count"><?php echo $livre['nb_emprunts']; ?> emprunt<?php echo $livre['nb_emprunts'] > 1 ? 's' : ''; ?></span>
                            <div class="bar-container">
                                <div class="bar-fill" style="width: <?php echo $pct; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Emprunts en retard -->
        <div class="section">
            <div class="section-header">
                <span>⏰</span>
                <h3>Emprunts en retard</h3>
                <span class="badge"><?php echo count($retards); ?> cas</span>
            </div>
            <div class="section-body">
                <?php if (empty($retards)): ?>
                    <p style="color: #006233; text-align: center; padding: 1rem;">✅ Aucun emprunt en retard !</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Etudiant</th>
                                <th>Livre</th>
                                <th>Retard</th>
                                <th>Penalite</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($retards as $retard): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($retard['user_prenom'] . ' ' . $retard['user_nom']); ?></strong><br>
                                        <small style="color: #607080;"><?php echo htmlspecialchars($retard['cne']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($retard['livre_titre']); ?></td>
                                    <td>
                                        <span class="badge badge-retard">
                                            <?php echo $retard['jours_retard']; ?> jour<?php echo $retard['jours_retard'] > 1 ? 's' : ''; ?>
                                        </span>
                                    </td>
                                    <td class="penalite">
                                        <?php echo number_format($retard['penalite'], 2); ?> MAD
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f0f4fb; text-align: right; font-size: .9rem;">
                        <strong>Total penalites : <span class="penalite"><?php echo number_format($totalPenalites, 2); ?> MAD</span></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Activite recente -->
    <div class="section">
        <div class="section-header">
            <span>📋</span>
            <h3>Activite recente</h3>
            <span class="badge">10 derniers</span>
        </div>
        <div class="section-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Etudiant</th>
                        <th>Livre</th>
                        <th>Statut</th>
                        <th>Penalite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activiteRecente)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #607080;">Aucune activite enregistree.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($activiteRecente as $act): ?>
                            <tr>
                                <td>
                                    <?php 
                                    $date = $act['date_retour_reel'] ? $act['date_retour_reel'] : $act['date_emprunt'];
                                    echo date('d/m/Y', strtotime($date)); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($act['user_prenom'] . ' ' . $act['user_nom']); ?></td>
                                <td><?php echo htmlspecialchars($act['livre_titre']); ?></td>
                                <td>
                                    <?php if ($act['statut'] === 'rendu'): ?>
                                        <span class="badge badge-rendu">Rendu</span>
                                    <?php elseif ($act['statut'] === 'retard'): ?>
                                        <span class="badge badge-retard">Retard</span>
                                    <?php else: ?>
                                        <span class="badge badge-cours">En cours</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($act['penalite'] > 0): ?>
                                        <span class="penalite"><?php echo number_format($act['penalite'], 2); ?> MAD</span>
                                    <?php else: ?>
                                        <span style="color: #607080;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>