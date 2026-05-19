<?php
// app/Views/admin/validations.php

$emprunts = isset($emprunts) ? $emprunts : array();
?>

<style>
.validation-card {
    background: white;
    border: 1px solid #d8e0ea;
    border-radius: 6px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    border-left: 4px solid #C8993A;
}

.validation-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.validation-user {
    display: flex;
    align-items: center;
    gap: .75rem;
}

.validation-user .avatar {
    width: 40px;
    height: 40px;
    background: #e6edf7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.validation-user .name {
    font-weight: 600;
    color: #0c1420;
}

.validation-user .detail {
    font-size: .8rem;
    color: #607080;
}

.validation-livre {
    background: #f8fafd;
    border-radius: 5px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.validation-livre .titre {
    font-weight: 600;
    color: #0d2545;
    margin-bottom: .3rem;
}

.validation-livre .meta {
    font-size: .85rem;
    color: #607080;
}

.validation-dates {
    display: flex;
    gap: 2rem;
    margin-bottom: 1rem;
    font-size: .85rem;
}

.validation-dates .label {
    color: #607080;
    font-size: .75rem;
    text-transform: uppercase;
}

.validation-dates .value {
    font-weight: 600;
    color: #0c1420;
}

.validation-actions {
    display: flex;
    gap: .75rem;
}

.btn {
    padding: .6rem 1.2rem;
    border: none;
    border-radius: 5px;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
}

.btn-valider {
    background: #006233;
    color: white;
}

.btn-valider:hover {
    background: #004922;
}

.btn-refuser {
    background: white;
    color: #c0392b;
    border: 1px solid #fecaca;
}

.btn-refuser:hover {
    background: #fef2f2;
}
</style>

<div class="admin-dashboard">
    
    <div class="page-header">
        <h1>Validation des emprunts</h1>
        <p><?php echo count($emprunts); ?> demande<?php echo count($emprunts) > 1 ? 's' : ''; ?> en attente</p>
    </div>

    <?php if (empty($emprunts)): ?>
        <div class="section">
            <div class="section-body" style="text-align: center; padding: 3rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                <h3 style="color: #006233; margin-bottom: .5rem;">Tout est a jour !</h3>
                <p style="color: #607080;">Aucun emprunt en attente de validation.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($emprunts as $emp): ?>
        <div class="validation-card">
            <div class="validation-header">
                <div class="validation-user">
                    <div class="avatar">👤</div>
                    <div>
                        <div class="name"><?php echo htmlspecialchars($emp['user_prenom'] . ' ' . $emp['user_nom']); ?></div>
                        <div class="detail"><?php echo htmlspecialchars($emp['cne']); ?> · <?php echo htmlspecialchars($emp['user_email']); ?></div>
                    </div>
                </div>
                <span class="badge" style="background: #fef3c7; color: #92400e;">
                    En attente
                </span>
            </div>

            <div class="validation-livre">
                <div class="titre">📖 <?php echo htmlspecialchars($emp['livre_titre']); ?></div>
                <div class="meta">ISBN: <?php echo htmlspecialchars($emp['isbn']); ?> · <?php echo $emp['nb_exemplaires']; ?> exemplaire(s) disponible(s)</div>
            </div>

            <div class="validation-dates">
                <div>
                    <div class="label">Demande</div>
                    <div class="value"><?php echo date('d/m/Y', strtotime($emp['date_emprunt'])); ?></div>
                </div>
                <div>
                    <div class="label">Retour prevu</div>
                    <div class="value"><?php echo date('d/m/Y', strtotime($emp['date_retour_prev'])); ?></div>
                </div>
            </div>

            <div class="validation-actions">
                <form action="/admin/emprunts/<?php echo $emp['id']; ?>/valider" method="POST" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                    <button type="submit" class="btn btn-valider">✅ Valider l'emprunt</button>
                </form>
                <form action="/admin/emprunts/<?php echo $emp['id']; ?>/refuser" method="POST" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                    <button type="submit" class="btn btn-refuser" onclick="return confirm('Refuser cette demande ? Le stock sera remis.')">❌ Refuser</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>