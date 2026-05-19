<?php
// app/Views/admin/users.php

$users = isset($users) ? $users : array();
$filtreActif = isset($filtreActif) ? $filtreActif : null;
?>

<style>
.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.users-header h1 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.6rem;
    color: #0d2545;
}

.filter-tabs {
    display: flex;
    gap: .5rem;
}

.filter-tab {
    padding: .4rem 1rem;
    border: 1px solid #d8e0ea;
    border-radius: 4px;
    text-decoration: none;
    color: #607080;
    font-size: .85rem;
    background: white;
}

.filter-tab.active {
    background: #006233;
    color: white;
    border-color: #006233;
}

/* Table users */
.user-avatar {
    width: 36px;
    height: 36px;
    background: #e6edf7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.user-info {
    display: flex;
    align-items: center;
    gap: .75rem;
}

.user-name {
    font-weight: 600;
    color: #0c1420;
}

.user-email {
    font-size: .78rem;
    color: #607080;
}

.badge-role {
    display: inline-block;
    padding: .2rem .5rem;
    border-radius: 3px;
    font-size: .7rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-admin {
    background: #fef3c7;
    color: #92400e;
}

.badge-etudiant {
    background: #e0e7ff;
    color: #3730a3;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.status-actif {
    background: #22c55e;
}

.status-inactif {
    background: #ef4444;
}

.btn-action {
    padding: .3rem .6rem;
    border: 1px solid #d8e0ea;
    border-radius: 3px;
    background: white;
    cursor: pointer;
    font-size: .8rem;
    text-decoration: none;
    color: #0c1420;
}

.btn-action:hover {
    background: #f2f5fb;
}

.btn-toggle-on {
    color: #22c55e;
    border-color: #bbf7d0;
}

.btn-toggle-off {
    color: #ef4444;
    border-color: #fecaca;
}
</style>

<div class="admin-dashboard">
    
    <div class="users-header">
        <h1>Gestion des utilisateurs</h1>
        
        <div class="filter-tabs">
            <a href="/admin/users" class="filter-tab <?php echo !$filtreActif ? 'active' : ''; ?>">Tous</a>
            <a href="/admin/users?role=etudiant" class="filter-tab <?php echo $filtreActif === 'etudiant' ? 'active' : ''; ?>">Etudiants</a>
            <a href="/admin/users?role=admin" class="filter-tab <?php echo $filtreActif === 'admin' ? 'active' : ''; ?>">Admins</a>
        </div>
    </div>

    <div class="section">
        <div class="section-body" style="padding: 0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>CNE</th>
                        <th>Role</th>
                        <th>Statut</th>
                        <th>Inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #607080; padding: 2rem;">
                                Aucun utilisateur trouve.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">👤</div>
                                        <div>
                                            <div class="user-name">
                                                <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>
                                            </div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($user['cne']); ?></td>
                                <td>
                                    <span class="badge-role badge-<?php echo $user['role']; ?>">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-dot status-<?php echo ($user['actif'] ?? 1) ? 'actif' : 'inactif'; ?>"></span>
                                    <?php echo ($user['actif'] ?? 1) ? 'Actif' : 'Inactif'; ?>
                                </td>
                                <td><?php echo isset($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '-'; ?></td>
                                <td>
                                    <a href="/admin/users/<?php echo $user['id']; ?>" class="btn-action">👁 Voir</a>
                                    
                                    <form action="/admin/users/<?php echo $user['id']; ?>/toggle" method="POST" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                                        <?php if ($user['actif'] ?? 1): ?>
                                            <button type="submit" class="btn-action btn-toggle-off" onclick="return confirm('Desactiver ce compte ?')">🔒 Desactiver</button>
                                        <?php else: ?>
                                            <button type="submit" class="btn-action btn-toggle-on">🔓 Activer</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>