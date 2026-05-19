<?php
/**
 * app/Views/livres/edit.php
 * Formulaire de modification d'un livre (admin)
 *
 * Variables injectées :
 *   $livre         — array (id, titre, isbn, resume, disponible, categorie_id)
 *   $categories    — array of (id, nom)
 *   $auteurs       — array of (id, prenom, nom)         — tous les auteurs dispo
 *   $auteurIds     — array of int                       — auteurs liés à ce livre
 *   $errors        — array associatif de messages d'erreur (optionnel)
 */
$title = 'Modifier : ' . htmlspecialchars($livre['titre'] ?? '');
$errors    = $errors    ?? [];
$auteurIds = array_map('strval', $auteurIds ?? []);

function fval(string $key, array $livre): string {
    return htmlspecialchars($livre[$key] ?? '');
}
function hasErr(string $key): bool {
    global $errors;
    return !empty($errors[$key]);
}
function errMsg(string $key): string {
    global $errors;
    return htmlspecialchars($errors[$key] ?? '');
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Crimson+Pro:wght@300;400;600&display=swap');

:root {
  --ink:    #1a1512;
  --cream:  #f5f0e8;
  --paper:  #faf7f2;
  --sienna: #8b3a2a;
  --gold:   #c9a84c;
  --sage:   #5a7a5e;
  --mist:   #e8e2d6;
  --error:  #a83222;
  --shadow: rgba(26,21,18,.1);
}

.form-page * { box-sizing: border-box; margin: 0; padding: 0; }
.form-page {
  font-family: 'Crimson Pro', Georgia, serif;
  background: var(--paper);
  color: var(--ink);
  min-height: 100vh;
  padding-bottom: 4rem;
}

/* ── En-tête ── */
.form-header {
  background: #2a1f1a;
  color: var(--cream);
  padding: 2.5rem 2rem;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
}
.form-header h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.4rem, 4vw, 2.2rem);
  font-weight: 700;
  line-height: 1.2;
}
.form-header p { margin-top: .3rem; opacity: .6; font-size: .95rem; }
.header-badge {
  background: var(--gold);
  color: var(--ink);
  font-size: .78rem;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  padding: .3rem .8rem;
  border-radius: 2px;
  white-space: nowrap;
  align-self: center;
}

/* ── Breadcrumb ── */
.breadcrumb {
  padding: .85rem 2rem;
  font-size: .88rem;
  color: #7a7060;
  background: var(--mist);
  border-bottom: 1px solid #d9d2c4;
}
.breadcrumb a { color: var(--sienna); text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }
.breadcrumb span { margin: 0 .4rem; }

/* ── Conteneur ── */
.form-wrap {
  max-width: 720px;
  margin: 2.5rem auto;
  padding: 0 1.5rem;
}

/* ── Section ── */
.form-section {
  background: #fff;
  border: 1px solid #ddd5c5;
  border-radius: 3px;
  padding: 1.75rem 2rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 8px var(--shadow);
}
.form-section-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.15rem;
  margin-bottom: 1.25rem;
  padding-bottom: .5rem;
  border-bottom: 1px solid var(--mist);
  display: flex;
  align-items: center;
  gap: .5rem;
}

/* ── Groupes ── */
.form-group { margin-bottom: 1.2rem; }
.form-group:last-child { margin-bottom: 0; }
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}
@media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }

label {
  display: block;
  font-size: .9rem;
  font-weight: 600;
  margin-bottom: .35rem;
  color: #3a3028;
}
label .required { color: var(--error); margin-left: 2px; }

.form-control {
  width: 100%;
  padding: .65rem .9rem;
  border: 1.5px solid #c8bfae;
  border-radius: 2px;
  background: var(--paper);
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  color: var(--ink);
  transition: border-color .2s, box-shadow .2s;
}
.form-control:focus {
  outline: none;
  border-color: var(--sienna);
  box-shadow: 0 0 0 3px rgba(139,58,42,.12);
}
.form-control.is-invalid { border-color: var(--error); }
textarea.form-control { resize: vertical; min-height: 120px; line-height: 1.6; }

.form-error {
  display: block;
  font-size: .85rem;
  color: var(--error);
  margin-top: .3rem;
}

/* ── Checkbox ── */
.checkbox-wrap {
  display: flex;
  align-items: center;
  gap: .6rem;
  cursor: pointer;
}
.checkbox-wrap input[type=checkbox] {
  width: 18px; height: 18px;
  accent-color: var(--sienna);
}
.checkbox-wrap span { font-size: 1rem; color: #3a3028; }

/* ── Multi-select auteurs ── */
.auteurs-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: .4rem;
  max-height: 230px;
  overflow-y: auto;
  border: 1.5px solid #c8bfae;
  border-radius: 2px;
  padding: .6rem;
  background: var(--paper);
}
.auteur-option {
  display: flex;
  align-items: center;
  gap: .5rem;
  padding: .35rem .5rem;
  border-radius: 2px;
  cursor: pointer;
  transition: background .15s;
}
.auteur-option:hover { background: var(--mist); }
.auteur-option.is-checked { background: #f0ebe0; }
.auteur-option input[type=checkbox] {
  width: 15px; height: 15px;
  accent-color: var(--sienna);
  flex-shrink: 0;
}
.auteur-option label {
  margin: 0;
  font-size: .95rem;
  font-weight: 400;
  cursor: pointer;
  color: #3a3028;
}
.auteurs-count {
  font-size: .85rem;
  color: #7a7060;
  margin-top: .4rem;
  font-style: italic;
}

/* ── Danger zone ── */
.danger-zone {
  border: 1px solid #e0b0aa;
  background: #fdf6f5;
  border-radius: 3px;
  padding: 1.25rem 1.5rem;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: .75rem;
}
.danger-zone-info h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1rem;
  color: var(--error);
  margin-bottom: .2rem;
}
.danger-zone-info p { font-size: .88rem; color: #7a5050; }
.btn-delete {
  padding: .55rem 1.25rem;
  background: transparent;
  color: var(--error);
  border: 1.5px solid var(--error);
  border-radius: 2px;
  font-family: 'Crimson Pro', serif;
  font-size: .95rem;
  font-weight: 600;
  cursor: pointer;
  transition: background .15s, color .15s;
  white-space: nowrap;
}
.btn-delete:hover { background: var(--error); color: #fff; }

/* ── Actions ── */
.form-actions {
  display: flex;
  gap: .75rem;
  align-items: center;
  flex-wrap: wrap;
}
.btn-submit {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: var(--sage);
  color: #fff;
  border: none;
  border-radius: 2px;
  padding: .75rem 2rem;
  font-family: 'Crimson Pro', serif;
  font-size: 1.05rem;
  font-weight: 600;
  cursor: pointer;
  transition: background .2s, transform .15s;
}
.btn-submit:hover { background: #4d6b51; transform: translateY(-1px); }

.btn-cancel {
  display: inline-flex;
  align-items: center;
  background: transparent;
  color: #6a6050;
  border: 1.5px solid #c8bfae;
  border-radius: 2px;
  padding: .7rem 1.4rem;
  font-family: 'Crimson Pro', serif;
  font-size: 1rem;
  text-decoration: none;
  transition: border-color .2s, color .2s;
}
.btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

/* ── Alerte erreurs ── */
.alert-errors {
  background: #fbeae8;
  border: 1px solid #e0b0aa;
  border-radius: 3px;
  padding: 1rem 1.25rem;
  margin-bottom: 1.5rem;
  font-size: .95rem;
  color: var(--error);
}
.alert-errors ul { margin-top: .4rem; padding-left: 1.2rem; }
</style>

<div class="form-page">

  <!-- En-tête -->
  <header class="form-header">
    <div>
      <h1>Modifier le livre</h1>
      <p><?= htmlspecialchars($livre['titre'] ?? '') ?></p>
    </div>
    <span class="header-badge">✏ Édition admin</span>
  </header>

  <!-- Fil d'Ariane -->
  <nav class="breadcrumb">
    <a href="/livres">Catalogue</a>
    <span>›</span>
   
    <span>›</span>
    Modifier
  </nav>

  <div class="form-wrap">

    <!-- Erreurs globales -->
    <?php if (!empty($errors)): ?>
      <div class="alert-errors" role="alert">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Méthode PUT simulée -->
    <form method="POST" action="/livres/<?= (int)$livre['id'] ?>" novalidate>
      <input type="hidden" name="_method" value="PUT">
      <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

      <!-- Section 1 : Bibliographie -->
      <div class="form-section">
        <h2 class="form-section-title">📖 Informations bibliographiques</h2>

        <!-- Titre -->
        <div class="form-group">
          <label for="titre">Titre <span class="required">*</span></label>
          <input
            type="text"
            id="titre"
            name="titre"
            class="form-control <?= hasErr('titre') ? 'is-invalid' : '' ?>"
            value="<?= fval('titre', $livre) ?>"
            required
          >
          <?php if (hasErr('titre')): ?><span class="form-error"><?= errMsg('titre') ?></span><?php endif; ?>
        </div>

        <!-- ISBN + Catégorie -->
        <div class="form-row">
          <div class="form-group">
            <label for="isbn">ISBN</label>
            <input
              type="text"
              id="isbn"
              name="isbn"
              class="form-control <?= hasErr('isbn') ? 'is-invalid' : '' ?>"
              value="<?= fval('isbn', $livre) ?>"
              maxlength="17"
            >
            <?php if (hasErr('isbn')): ?><span class="form-error"><?= errMsg('isbn') ?></span><?php endif; ?>
          </div>

          <div class="form-group">
            <label for="categorie_id">Catégorie</label>
            <select id="categorie_id" name="categorie_id"
                    class="form-control <?= hasErr('categorie_id') ? 'is-invalid' : '' ?>">
              <option value="">— Sans catégorie —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"
                  <?= (string)($livre['categorie_id'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Résumé -->
        <div class="form-group">
          <label for="resume">Résumé</label>
          <textarea id="resume" name="resume" class="form-control"><?= fval('resume', $livre) ?></textarea>
        </div>

        <!-- Disponibilité -->
        <div class="form-group">
          <label class="checkbox-wrap">
            <input
              type="checkbox"
              name="disponible"
              value="1"
              <?= !empty($livre['disponible']) ? 'checked' : '' ?>
            >
            <span>Disponible à l'emprunt</span>
          </label>
        </div>
      </div>

      <!-- Section 2 : Auteurs -->
      <div class="form-section">
        <h2 class="form-section-title">✍ Auteurs</h2>

        <?php if (empty($auteurs)): ?>
          <p style="color:#7a7060;font-style:italic;">Aucun auteur disponible.</p>
        <?php else: ?>
          <div class="auteurs-list" role="group" aria-label="Sélection des auteurs">
            <?php foreach ($auteurs as $auteur):
              $checked = in_array((string)$auteur['id'], $auteurIds, true);
            ?>
              <div class="auteur-option <?= $checked ? 'is-checked' : '' ?>">
                <input
                  type="checkbox"
                  id="auteur_<?= (int)$auteur['id'] ?>"
                  name="auteur_ids[]"
                  value="<?= (int)$auteur['id'] ?>"
                  <?= $checked ? 'checked' : '' ?>
                  onchange="this.closest('.auteur-option').classList.toggle('is-checked', this.checked)"
                >
                <label for="auteur_<?= (int)$auteur['id'] ?>">
                  <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
          <p class="auteurs-count"><?= count($auteurIds) ?> auteur(s) actuellement associé(s).</p>
        <?php endif; ?>

        <?php if (hasErr('auteur_ids')): ?>
          <span class="form-error"><?= errMsg('auteur_ids') ?></span>
        <?php endif; ?>
      </div>

      <!-- Actions -->
      <div class="form-actions" style="margin-bottom:2rem;">
        <button type="submit" class="btn-submit">✓ Enregistrer les modifications</button>
        <a href="/livres/<?= (int)$livre['id'] ?>" class="btn-cancel">Annuler</a>
      </div>

    </form>

    <!-- Zone dangereuse : suppression -->
    <div class="danger-zone">
      <div class="danger-zone-info">
        <h3>Supprimer ce livre</h3>
        <p>Cette action est irréversible. Tous les emprunts liés seront également supprimés.</p>
      </div>
      <form method="POST" action="/livres/<?= (int)$livre['id'] ?>/delete"
            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer « <?= addslashes(htmlspecialchars($livre['titre'])) ?> » ? Cette action est irréversible.')">
        <input type="hidden" name="_method" value="DELETE">
        <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <button type="submit" class="btn-delete">🗑 Supprimer définitivement</button>
      </form>
    </div>

  </div><!-- /.form-wrap -->
</div>