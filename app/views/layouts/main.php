<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'LibrUCA'; ?> — ENSA Marrakech</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --uca-green: #006233;
            --uca-green-d: #004922;
            --uca-green-l: #e4f0ea;
            --uca-gold: #C8993A;
            --ensa-navy: #0d2545;
            --ensa-navy-m: #1a3a6b;
            --red: #c0392b;
            --ink: #0c1420;
            --paper: #f7f6f2;
            --muted: #607080;
            --border: #d8e0ea;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', system-ui, sans-serif;
            background: var(--paper);
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
        }

        /* ========== TOP BAR ========== */
        .topbar {
            background: var(--ensa-navy);
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: white;
            text-decoration: none;
        }

        .topbar-brand .logo {
            width: 32px;
            height: 32px;
            background: rgba(200,153,58,.15);
            border: 1px solid rgba(200,153,58,.3);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .topbar-brand span {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .topbar-brand span em {
            color: var(--uca-gold);
            font-style: italic;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: rgba(255,255,255,.7);
            font-size: .85rem;
        }

        .topbar-user a {
            color: var(--uca-gold);
            text-decoration: none;
            font-size: .78rem;
        }

        /* ========== LAYOUT ========== */
        .layout {
            display: flex;
            min-height: 100vh;
            padding-top: 56px;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 240px;
            background: white;
            border-right: 1px solid var(--border);
            position: fixed;
            top: 56px;
            bottom: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-section {
            padding: 0 1rem;
            margin-bottom: .5rem;
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            font-weight: 600;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem 1.25rem;
            color: var(--ink);
            text-decoration: none;
            font-size: .88rem;
            transition: all .15s;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            background: var(--ensa-navy-m);
            color: white;
        }

        .sidebar-link.active {
            background: var(--uca-green-l);
            color: var(--uca-green);
            border-left-color: var(--uca-green);
            font-weight: 600;
        }

        .sidebar-link .icon {
            font-size: 1rem;
            width: 1.5rem;
            text-align: center;
        }

        /* ========== MAIN CONTENT ========== */
        .main {
            flex: 1;
            margin-left: 240px;
            padding: 1.5rem;
        }

        /* Flash messages */
        .flash {
            padding: 1rem 1.2rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .flash-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .flash-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Top Bar -->
    <div class="topbar">
        <a href="/" class="topbar-brand">
            <div class="logo">📚</div>
            <span>Libr<em>UCA</em></span>
        </a>
        <div class="topbar-user">
            <?php if (isset($_SESSION['user'])): ?>
                <span><?php echo htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']); ?></span>
                <span style="color: var(--uca-gold); font-size: .7rem; text-transform: uppercase;">
                    <?php echo $_SESSION['user']['role']; ?>
                </span>
                <a href="/logout">Deconnexion</a>
            <?php else: ?>
                <a href="/login">Connexion</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Layout -->
    <div class="layout">
        
        <!-- Sidebar (visible uniquement pour admin) -->
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <aside class="sidebar">
            <nav class="sidebar-nav">
                
                <div class="sidebar-section">Principal</div>
                <a href="/admin" class="sidebar-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin') === 0 && $_SERVER['REQUEST_URI'] === '/admin' ? 'active' : ''; ?>">
                    <span class="icon">📊</span>
                    Tableau de bord
                </a>
                
                <div class="sidebar-section">Catalogue</div>
                <a href="/livres" class="sidebar-link">
                    <span class="icon">📚</span>
                    Livres
                </a>
                <a href="/admin/validations" class="sidebar-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/validations') === 0 ? 'active' : ''; ?>">
                    <span class="icon">✅</span>
                    Validations
                    <?php 
                    // Compteur d'emprunts en attente (simplifie)
                    $countAttente = 0; // Tu peux passer cette variable depuis le controller
                    if ($countAttente > 0): 
                    ?>
                    <span style="margin-left: auto; background: var(--red); color: white; font-size: .65rem; padding: .1rem .4rem; border-radius: 10px;"><?php echo $countAttente; ?></span>
                    <?php endif; ?>
                </a>
                
                <div class="sidebar-section">Utilisateurs</div>
                <a href="/admin/users" class="sidebar-link <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/users') === 0 ? 'active' : ''; ?>">
                    <span class="icon">👥</span>
                    Tous les utilisateurs
                </a>
                
            </nav>
        </aside>
        <?php endif; ?>

        <!-- Main Content -->
        <main class="main">
            
            <!-- Flash messages -->
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="flash flash-<?php echo $_SESSION['flash']['type']; ?>">
                    <?php echo htmlspecialchars($_SESSION['flash']['message']); ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <!-- Page content -->
            <?php echo $content; ?>
            
        </main>
    </div>

</body>
</html>