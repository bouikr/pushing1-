<?php
/**
 * app/Views/livres/show.php
 * Fiche détaillée d'un livre
 *
 * Variables injectées :
 *   $livre      — array (id, titre, isbn, resume, disponible, categorie_nom, created_at)
 *   $auteurs    — array of string (noms des auteurs)
 *   $session    — array|null ($_SESSION['user'] : id, role)
 */

// ========== PROTECTIONS PHP 7.1 ==========
$livre = isset($livre) ? $livre : array(
    'id' => 0,
    'titre' => 'Livre inconnu',
    'isbn' => '',
    'resume' => '',
    'disponible' => 0,
    'categorie_nom' => '',
    'created_at' => ''
);
$auteurs = isset($auteurs) ? $auteurs : array();
$session = isset($session) ? $session : null;

$title = isset($livre['titre']) ? htmlspecialchars($livre['titre']) : 'Fiche livre';
$disponible = !empty($livre['disponible']);
$isConnecte = !empty($session);
$isAdmin = $isConnecte && isset($session['role']) && $session['role'] === 'admin';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@300;400;600&display=swap');

:root {
  --ink:    #1a1512;
  --cream:  #f5f0e8;
  --paper:  #faf7f2;
  --sienna: #8b3a2a;
  --gold:   #c9a84c;
  --sage:   #5a7a5e;
  --mist:   #e8e2d6;
  --shadow: rgba(26,21,18,.12);
}

.show-page * { box-sizing: border-box; margin: 0; padding: 0; }
.show-page {
  font-family: 'Crimson Pro', Georgia, serif;
  background: var(--paper);
  color: var(--ink);
  min-height: 100vh;
  padding-bottom: 4rem;
}

/* ── Fil d'Ariane ── */
.breadcrumb {
  padding: 1rem 2rem;
  font-size: .9rem;
  color: #7a7060;
}
.breadcrumb a { color: var(--sienna); text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }
.breadcrumb span { margin: 0 .4rem; }

/* ── Layout deux colonnes ── */
.show-layout {
  max-width: 900px;
  margin: 0 auto;
  padding: 0 2rem;
  display: grid;
  grid-template-columns: 200px 1fr;
  gap: 2.5rem;
  align-items: start;
}
@media (max-width: 600px) {
  .show-layout { grid-template-columns: 1fr; }
}

/* ── Couverture fictive ── */
.book-cover {
  aspect-ratio: 2/3;
  background: var(--ink);
  border-radius: 3px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 1.5rem 1rem;
  text-align: center;
  color: var(--cream);
  box-shadow: 4px 4px 0 var(--gold), 6px 6px 16px var(--shadow);
  position: sticky;
  top: 1.5rem;
}
.book-cover-icon { font-size: 2.5rem; margin-bottom: 1rem; opacity: .5; }
.book-cover-titre {
  font-family: 'Playfair Display', serif;
  font-size: .95rem;
  font-weight: 700;
  font-style: italic;
  line-height: 1.3;
}

/* ── Fiche ── */
.book-details { padding-top: .5rem; }

.book-categorie-label {
  display: inline-block;
  font-size: .78rem;
  font-weight: 600;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--sienna);
  background: #f5ece5;
  padding: .2rem .65rem;
  border-radius: 2px;
  margin-bottom: 1rem;
}

.book-titre {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.6rem, 4vw, 2.4rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -.02em;
  margin-bottom: .6rem;
}

.book-auteurs {
  font-size: 1.1rem;
  color: #5a5040;
  font-style: italic;
  margin-bottom: 1.5rem;
}

/* ── Méta ── */
.book-meta {
  display: flex;
  flex-wrap: wrap;
  gap: .75rem;
  margin-bottom: 1.75rem;
}
.meta-item {
  display: flex;
  align-items: center;
  gap: .4rem;
  font-size: .9rem;
  color: #6a6050;
  background: #f0ebe0;
  padding: .3rem .75rem;
  border-radius: 2px;
}
.meta-item strong { color: var(--ink); font-weight: 600; }

/* ── Badge dispo ── */
.badge {
  display: inline-flex;
  align-items: center;
  gap: .35rem;
  font-size: .85rem;
  font-weight: 600;
  padding: .25rem .75rem;
  border-radius: 20px;
}
.badge-dispo   { background: #e6f4e8; color: var(--sage); }
.badge-indispo { background: #fbeae8; color: #a83222; }
.badge::before {
  content: '';
  width: 8px; height: 8px;
  border-radius: 50%;
  background: currentColor;
}

/* ── Résumé ── */
.book-resume-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.2rem;
  margin: 1.75rem 0 .6rem;
  padding-bottom: .4rem;
  border-bottom: 1px solid var(--mist);
}
.book-resume {
  font-size: 1.05rem;
  line-height: 1.75;
  color: #3a3028;
  max-width: 600px;
}

/* ── Séparateur ── */
.book-divider {
  border: none;
  border-top: 1px solid var(--mist);
  margin: 2rem 0;
}

/* ── Actions ── */
.book-actions { display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; }

.btn-emprunter {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: var(--sienna);
  color: #fff;
  border: none;
  border-radius: 2px;
  padding: .7rem 1.6rem;
  font-family: 'Crimson Pro', serif;
  font-size: 1.05rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background .2s, transform .15s;
}
.btn-emprunter:hover { background: #a04432; transform: translateY(-2px); }

.btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: transparent;
  color: var(--ink);
  border: 1.5px solid var(--ink);
  border-radius: 2px;
  padding: .65rem 1.4rem;
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background .2s, color .2s;
}
.btn-secondary:hover { background: var(--ink); color: #fff; }

.login-hint {
  font-size: .9rem;
  color: #7a7060;
  font-style: italic;
}
.login-hint a { color: var(--sienna); }

/* ── Admin ── */
.admin-bar {
  background: #fff9ed;
  border: 1px dashed var(--gold);
  border-radius: 3px;
  padding: .75rem 1rem;
  margin-top: 1.5rem;
  display: flex;
  align-items: center;
  gap: .75rem;
  font-size: .9rem;
  color: #6a5010;
}
.admin-bar strong { margin-right: auto; }

.btn-edit {
  padding: .4rem 1rem;
  background: var(--gold);
  color: var(--ink);
  border: none;
  border-radius: 2px;
  font-family: 'Crimson Pro', serif;
  font-size: .9rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background .15s;
}
.btn-edit:hover { background: #d4b05a; }

.btn-delete {
  padding: .4rem 1rem;
  background: transparent;
  color: var(--sienna);
  border: 1px solid var(--sienna);
  border-radius: 2px;
  font-family: 'Crimson Pro', serif;
  font-size: .9rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background .15s, color .15s;
}
.btn-delete:hover { background: var(--sienna); color: #fff; }
</style>

<div class="show-page">

  <!-- Fil d'Ariane -->
  <nav class="breadcrumb" aria-label="Fil d'Ariane">
    <a href="/livres">Catalogue</a>
    <span>›</span>
    <?php echo htmlspecialchars($livre['titre']); ?>
  </nav>

  <div class="show-layout">

    <!-- Couverture fictive -->
    <aside>
      <div class="book-cover" aria-hidden="true">
        <div class="book-cover-icon">📖</div>
        <div class="book-cover-titre"><?php echo htmlspecialchars($livre['titre']); ?></div>
      </div>
    </aside>

    <!-- Détails -->
    <main class="book-details">

      <?php if (!empty($livre['categorie_nom'])): ?>
        <span class="book-categorie-label"><?php echo htmlspecialchars($livre['categorie_nom']); ?></span>
      <?php endif; ?>

      <h1 class="book-titre"><?php echo htmlspecialchars($livre['titre']); ?></h1>

      <p class="book-auteurs">
        <?php if (!empty($auteurs)): ?>
          par <?php echo htmlspecialchars(implode(', ', $auteurs)); ?>
        <?php else: ?>
          Auteur inconnu
        <?php endif; ?>
      </p>

      <!-- Méta -->
      <div class="book-meta">
        <?php if (!empty($livre['isbn'])): ?>
          <div class="meta-item">ISBN <strong><?php echo htmlspecialchars($livre['isbn']); ?></strong></div>
        <?php endif; ?>
        <?php if (!empty($livre['created_at'])): ?>
          <div class="meta-item">Ajouté le <strong><?php echo date('d/m/Y', strtotime($livre['created_at'])); ?></strong></div>
        <?php endif; ?>
        <div class="meta-item">
          <span class="badge <?php echo $disponible ? 'badge-dispo' : 'badge-indispo'; ?>">
            <?php echo $disponible ? 'Disponible' : 'Actuellement emprunté'; ?>
          </span>
        </div>
      </div>

      <!-- Résumé -->
      <?php if (!empty($livre['resume'])): ?>
        <h2 class="book-resume-title">Résumé</h2>
        <p class="book-resume"><?php echo nl2br(htmlspecialchars($livre['resume'])); ?></p>
      <?php endif; ?>

      <hr class="book-divider">

      <!-- Actions -->
      <div class="book-actions">
        <?php if ($disponible && $isConnecte): ?>
          <!-- Formulaire d'emprunt -->
          <form method="POST" action="/emprunts/create">
            <input type="hidden" name="livre_id" value="<?php echo (int)$livre['id']; ?>">
            <input type="hidden" name="_token" value="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
            <button type="submit" class="btn-emprunter">
              📚 Emprunter ce livre
            </button>
          </form>
        <?php elseif (!$disponible): ?>
          <button class="btn-emprunter" disabled style="opacity:.5;cursor:not-allowed;">
            📚 Non disponible
          </button>
        <?php elseif (!$isConnecte): ?>
          <p class="login-hint">
            <a href="/login">Connectez-vous</a> pour emprunter ce livre.
          </p>
        <?php endif; ?>

        <a href="/livres" class="btn-secondary">← Retour au catalogue</a>
      </div>

      <!-- Admin bar -->
      <?php if ($isAdmin): ?>
        <div class="admin-bar">
          <strong>⚙ Administration</strong>
          <a href="/livres/<?php echo (int)$livre['id']; ?>/edit" class="btn-edit">Modifier</a>
          <form method="POST" action="/livres/<?php echo (int)$livre['id']; ?>/delete"
                onsubmit="return confirm('Supprimer ce livre définitivement ?')">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="_token" value="<?php echo isset($_SESSION['csrf_token']) ? htmlspecialchars($_SESSION['csrf_token']) : ''; ?>">
            <button type="submit" class="btn-delete">Supprimer</button>
          </form>
        </div>
      <?php endif; ?>

    </main>
  </div>
</div>