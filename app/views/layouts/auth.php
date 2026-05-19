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
            --uca-gold: #C8993A;
            --ensa-navy: #0d2545;
            --ink: #0c1420;
            --paper: #f7f6f2;
            --muted: #607080;
            --border: #d8e0ea;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', system-ui, sans-serif;
            background: var(--ensa-navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .auth-brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            font-size: 2.5rem;
            margin-bottom: .5rem;
        }

        .auth-brand h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.6rem;
            color: white;
        }

        .auth-brand h1 span {
            color: var(--uca-gold);
            font-style: italic;
        }

        .auth-brand p {
            color: rgba(255,255,255,.5);
            font-size: .8rem;
        }

        .auth-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            border-top: 4px solid var(--uca-gold);
        }

        .tricolor {
            height: 3px;
            background: linear-gradient(90deg, var(--uca-green), var(--uca-gold), var(--ensa-navy));
            margin: -2rem -2rem 1.5rem;
            border-radius: 8px 8px 0 0;
        }

        h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--ensa-navy);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .alert {
            padding: .8rem 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: .85rem;
        }

        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: .3rem;
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink);
            text-transform: uppercase;
        }
        .form-group input {
            width: 100%;
            padding: .7rem;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: .95rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--uca-green);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .hint {
            font-size: .75rem;
            color: var(--muted);
            margin-top: .2rem;
        }

        .btn {
            width: 100%;
            padding: .8rem;
            background: var(--uca-green);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: .5rem;
        }
        .btn:hover { background: var(--uca-green-d); }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            font-size: .9rem;
            color: var(--muted);
        }
        .auth-footer a {
            color: var(--uca-green);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-brand">
        <div class="logo-icon">📚</div>
        <h1>Libr<span>UCA</span></h1>
        <p>Université Cadi Ayyad · ENSA Marrakech</p>
    </div>

    <!-- CONTENU INJECTÉ ICI -->
    <?php
    if (isset($content)) {
        echo $content;
    } else {
        echo '<div class="auth-card"><p style="color:#c0392b;text-align:center;">Erreur : contenu non chargé.<br>Vérifiez le Controller.</p></div>';
    }
    ?>
</div>

</body>
</html>