<?php
// app/Views/admin/user-show.php

$data = isset($data) ? $data : null;

if (!$data) {
    echo '<p>Utilisateur non trouve.</p>';
    return;
}

$user = $data['user'];
$empruntsActifs = $data['emprunts_actifs'];
$historique = $data['historique'];
?>

<style>
.profile-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.profile-avatar {
    width: 80px;
    height: 80px;
    background: #e6edf7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.profile-info h1 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.5rem;
    color: #0d2545;
}

.profile-info p {
    color: #607080;
    font-size: .9rem;
}

.profile-stats {
    display: flex;
    gap: 2rem;
    margin-top: .5rem;
}

.profile-stat {
    text-align: center;
}

.profile-stat .val {
    font-size: 1.4rem;
    font-weight: 700;
    color: #006233;
}

.profile-stat .lbl {
    font-size: .75rem;
    color: #607080;
    text-transform: uppercase;
}

/* Deux colonnes */
.two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.2rem;
}

.empty-state {
    text-align: center;
    padding: 2rem;
    color: #607080;
}

.empty-state .icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}
</style>

<div class="admin-dashboard">
    
    <a href="/admin/users" style="color: #607080; text-decoration: none; font-size: .9rem; display: inline-block; margin-bottom: 1rem;">
        ← Retour aux utilisateurs
    </a>

    <div class="profile-header">
        <div class="profile-avatar">👤</div>
        <div class="profile-info">
            <h1><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h1>
            <p>
                <?php echo htmlspecialchars($user['email']); ?> · 
                CNE: <?php echo htmlspecialchars($user['cne']); ?> · 
                <span class="badge-role badge-<?php echo $user['role']; ?>"><?php echo $user['role']; ?></span>
            </p>
            <div class="profile-stats">
                <div class="profile-stat">
                    <div class="val"><?php echo $data['nb_emprunts_actifs']; ?></div>
                    <div class="lbl">Emprunts actifs</div>
                </div>
                <div class="profile-stat">
                    <div class="val"><?php echo $data['nb_emprunts_total']; ?></div>
                    <div class="lbl">Total historique</div>
                </div>
            </div>
        </div>
    </div>

    <div class="two-col">
        
        <!-- Emprunts actifs -->
        <div class="section">
            <div class="section-header">
                <span>📖</span>
                <h3>Emprunts actifs</h3>
            </div>
            <div class="section-body">
                <?php if (empty($empruntsActifs)): ?>
                    <div class="empty-state">
                        <div class="icon">📚</div>
                        <p>Aucun emprunt en cours</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Livre</th>
                                <th>Emprunte le</th>
                                <th>Retour prevu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($empruntsActifs as $emp): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($emp['livre_titre']); ?></strong><br>
                                        <small style="color: #607080;"><?php echo htmlspecialchars($emp['categorie']); ?></small>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($emp['date_emprunt'])); ?></td>
                                    <td>
                                        <?php 
                                        $dateRetour = strtotime($emp['date_retour_prev']);
                                        $aujourdhui = time();
                                        $enRetard = $aujourdhui > $dateRetour;
                                        ?>
                                        <span style="color: <?php echo $enRetard ? '#c0392b' : '#006233'; ?>">
                                            <?php echo date('d/m/Y', $dateRetour); ?>
                                            <?php if ($enRetard): ?>
                                                <span class="badge badge-retard">RETARD</span>
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Historique -->
        <div class="section">
            <div class="section-header">
                <span>📋</span>
                <h3>Historique recent</h3>
            </div>
            <div class="section-body">
                <?php if (empty($historique)): ?>
                    <div class="empty-state">
                        <div class="icon">📖</div>
                        <p>Aucun historique</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Livre</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historique as $hist): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($hist['livre_titre']); ?></td>
                                    <td>
                                        <?php if ($hist['statut'] === 'rendu'): ?>
                                            <span class="badge badge-rendu">Rendu</span>
                                        <?php elseif ($hist['statut'] === 'retard'): ?>
                                            <span class="badge badge-retard">Retard</span>
                                        <?php else: ?>
                                            <span class="badge badge-cours">En cours</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>