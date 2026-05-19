<?php
/**
 * app/Views/livres/index.php
 * Grille de livres — recherche, filtre catégorie, badge disponibilité
 *
 * Variables injectées par le contrôleur :
 *   $livres      — array of livre rows (id, titre, isbn, disponible, categorie_nom, auteurs)
 *   $categories  — array of categorie rows (id, nom)
 *   $search      — string (valeur de recherche active, '' si vide)
 *   $categorie   — int|null (id catégorie filtrée)
 */
$title = 'Catalogue des livres';
?>

<style>
/* ── Imports ── */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Crimson+Pro:wght@300;400;600&display=swap');

/* ── Variables ── */
:root {
  --ink:     #1a1512;
  --cream:   #f5f0e8;
  --paper:   #faf7f2;
  --sienna:  #8b3a2a;
  --gold:    #c9a84c;
  --sage:    #5a7a5e;
  --mist:    #e8e2d6;
  --shadow:  rgba(26,21,18,.12);
}

/* ── Reset local ── */
.lib-page * { box-sizing: border-box; margin: 0; padding: 0; }

/* ── Conteneur principal ── */
.lib-page {
  font-family: 'Crimson Pro', Georgia, serif;
  background: var(--paper);
  color: var(--ink);
  min-height: 100vh;
  padding: 0 0 4rem;
}

/* ── En-tête de section ── */
.lib-header {
  background: var(--ink);
  color: var(--cream);
  padding: 3rem 2rem 2.5rem;
  position: relative;
  overflow: hidden;
}
.lib-header::before {
  content: '📚';
  font-size: 9rem;
  position: absolute;
  right: 2rem;
  top: 50%;
  transform: translateY(-50%);
  opacity: .06;
  pointer-events: none;
}
.lib-header h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 5vw, 3.2rem);
  font-weight: 700;
  letter-spacing: -.02em;
  line-height: 1.1;
}
.lib-header p {
  margin-top: .5rem;
  font-size: 1.1rem;
  font-weight: 300;
  opacity: .7;
}
.lib-header-actions {
  margin-top: 1.5rem;
}
.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: var(--gold);
  color: var(--ink);
  border: none;
  border-radius: 2px;
  padding: .6rem 1.4rem;
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background .2s, transform .15s;
}
.btn-primary:hover { background: #d4b05a; transform: translateY(-1px); }

/* ── Barre de filtres ── */
.lib-filters {
  background: var(--mist);
  border-bottom: 1px solid #d9d2c4;
  padding: 1.25rem 2rem;
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  align-items: center;
}
.lib-filters form {
  display: flex;
  flex-wrap: wrap;
  gap: .75rem;
  align-items: center;
  width: 100%;
}
.search-wrap {
  position: relative;
  flex: 1;
  min-width: 200px;
  max-width: 420px;
}
.search-wrap svg {
  position: absolute;
  left: .85rem;
  top: 50%;
  transform: translateY(-50%);
  color: #9a9080;
  pointer-events: none;
  width: 16px; height: 16px;
}
.search-input {
  width: 100%;
  padding: .6rem 1rem .6rem 2.4rem;
  border: 1.5px solid #c8bfae;
  border-radius: 2px;
  background: var(--paper);
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  color: var(--ink);
  transition: border-color .2s;
}
.search-input:focus { outline: none; border-color: var(--sienna); }

.filter-select {
  padding: .6rem 1rem;
  border: 1.5px solid #c8bfae;
  border-radius: 2px;
  background: var(--paper);
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  color: var(--ink);
  cursor: pointer;
  transition: border-color .2s;
}
.filter-select:focus { outline: none; border-color: var(--sienna); }

.btn-filter {
  padding: .6rem 1.2rem;
  border: 1.5px solid var(--ink);
  border-radius: 2px;
  background: transparent;
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  font-weight: 600;
  color: var(--ink);
  cursor: pointer;
  transition: background .2s, color .2s;
}
.btn-filter:hover { background: var(--ink); color: var(--cream); }

.btn-reset {
  padding: .6rem 1rem;
  border: none;
  background: none;
  font-family: 'Crimson Pro', serif;
  font-size: .9rem;
  color: #7a7060;
  cursor: pointer;
  text-decoration: underline;
  text-underline-offset: 3px;
}

/* ── Résultat count ── */
.lib-count {
  padding: 1rem 2rem .25rem;
  font-size: .95rem;
  color: #7a7060;
  font-style: italic;
}

/* ── Grille ── */
.lib-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 1.5rem;
  padding: 1.25rem 2rem 0;
}

/* ── Carte livre ── */
.livre-card {
  background: #fff;
  border: 1px solid #ddd5c5;
  border-radius: 3px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 2px 8px var(--shadow);
  transition: transform .2s, box-shadow .2s;
  animation: fadeUp .4s ease both;
}
.livre-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(26,21,18,.16);
}
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* Spine colorée selon catégorie */
.livre-card-spine {
  height: 5px;
  background: var(--sienna);
}
.livre-card-spine.cat-0 { background: #8b3a2a; }
.livre-card-spine.cat-1 { background: #2a5a8b; }
.livre-card-spine.cat-2 { background: #5a7a5e; }
.livre-card-spine.cat-3 { background: #7a5a2a; }
.livre-card-spine.cat-4 { background: #5a2a7a; }

.livre-card-body {
  padding: 1.25rem 1rem 1rem;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: .5rem;
}
.livre-titre {
  font-family: 'Playfair Display', serif;
  font-size: 1.1rem;
  font-weight: 700;
  line-height: 1.25;
  color: var(--ink);
  text-decoration: none;
}
.livre-titre:hover { color: var(--sienna); }

.livre-auteurs {
  font-size: .9rem;
  color: #6a6050;
  font-style: italic;
}
.livre-categorie {
  display: inline-block;
  font-size: .78rem;
  font-weight: 600;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--sienna);
  background: #f5ece5;
  padding: .15rem .5rem;
  border-radius: 2px;
  margin-top: auto;
}

.livre-footer {
  padding: .75rem 1rem;
  border-top: 1px solid #ede7db;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: .5rem;
}
.badge {
  display: inline-flex;
  align-items: center;
  gap: .3rem;
  font-size: .8rem;
  font-weight: 600;
  padding: .2rem .6rem;
  border-radius: 20px;
}
.badge-dispo {
  background: #e6f4e8;
  color: var(--sage);
}
.badge-indispo {
  background: #fbeae8;
  color: #a83222;
}
.badge::before {
  content: '';
  width: 7px; height: 7px;
  border-radius: 50%;
  background: currentColor;
}

.btn-voir {
  font-size: .85rem;
  font-family: 'Crimson Pro', serif;
  font-weight: 600;
  color: var(--ink);
  text-decoration: none;
  padding: .25rem .6rem;
  border: 1px solid currentColor;
  border-radius: 2px;
  transition: background .15s, color .15s;
}
.btn-voir:hover { background: var(--ink); color: #fff; }

/* ── Message vide ── */
.lib-empty {
  text-align: center;
  padding: 5rem 2rem;
  color: #9a9080;
}
.lib-empty-icon { font-size: 3.5rem; margin-bottom: 1rem; }
.lib-empty h2 { font-family: 'Playfair Display', serif; font-size: 1.6rem; margin-bottom: .5rem; }
</style>

<div class="lib-page">

  <!-- En-tête -->
  <header class="lib-header">
    <h1>Catalogue des livres</h1>
    <p>Explorez notre collection, empruntez, découvrez.</p>
    <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <div class="lib-header-actions">
      <a href="/livres/create" class="btn-primary">
        <span>+</span> Ajouter un livre
      </a>
    </div>
    <?php endif; ?>
  </header>

  <!-- Filtres -->
  <div class="lib-filters">
    <form method="GET" action="/livres">
      <!-- Recherche -->
      <div class="search-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input
          type="search"
          name="q"
          class="search-input"
          placeholder="Titre, auteur, ISBN…"
          value="<?= htmlspecialchars($search ?? '') ?>"
        >
      </div>

      <!-- Catégorie -->
      <select name="categorie" class="filter-select">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>"
            <?= isset($categorie) && (int)$categorie === (int)$cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['nom']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="btn-filter">Filtrer</button>

      <?php if (!empty($search) || !empty($categorie)): ?>
        <a href="/livres" class="btn-reset">Réinitialiser</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Compteur -->
  <p class="lib-count">
  <?php
// En haut de ta vue — sécurité
$livres = isset($livres) ? $livres : array();
?>

<!-- Affichage sécurisé -->
<p>
    <?php echo count($livres); ?> livre<?php echo count($livres) > 1 ? 's' : ''; ?> trouvé<?php echo count($livres) > 1 ? 's' : ''; ?>
</p>
    <?php if (!empty($search)): ?>
      pour « <?= htmlspecialchars($search) ?> »
    <?php endif; ?>
  </p>

  <!-- Grille -->
  <?php if (empty($livres)): ?>
    <div class="lib-empty">
      <div class="lib-empty-icon">📭</div>
      <h2>Aucun livre trouvé</h2>
      <p>Essayez d'autres mots-clés ou réinitialisez les filtres.</p>
    </div>
  <?php else: ?>
    <div class="lib-grid">
      <?php foreach ($livres as $i => $livre): ?>
        <?php
          $auteurs   = is_array($livre['auteurs']) ? implode(', ', $livre['auteurs']) : ($livre['auteurs'] ?? '—');
          $disponible = (bool)($livre['disponible'] ?? false);
          $spineClass = 'cat-' . ($i % 5);
        ?>
        <article class="livre-card" style="animation-delay: <?= $i * 0.04 ?>s">
          <div class="livre-card-spine <?= $spineClass ?>"></div>
          <div class="livre-card-body">
            <a href="/livres/<?= (int)$livre['id'] ?>" class="livre-titre">
              <?= htmlspecialchars($livre['titre']) ?>
            </a>
            <div class="livre-auteurs"><?= htmlspecialchars($auteurs) ?></div>
            <?php if (!empty($livre['categorie_nom'])): ?>
              <span class="livre-categorie"><?= htmlspecialchars($livre['categorie_nom']) ?></span>
            <?php endif; ?>
          </div>
          <div class="livre-footer">
            <span class="badge <?= $disponible ? 'badge-dispo' : 'badge-indispo' ?>">
              <?= $disponible ? 'Disponible' : 'Emprunté' ?>
            </span>
            <a href="/livres/<?= (int)$livre['id'] ?>" class="btn-voir">Voir</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>