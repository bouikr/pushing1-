<?php
/**
 * app/Views/livres/create.php
 * Formulaire de création d'un livre (admin)
 *
 * Variables injectées :
 *   $categories — array of (id, nom)
 *   $auteurs    — array of (id, prenom, nom)
 *   $errors     — array associatif de messages d'erreur (optionnel)
 *   $old        — array des anciennes valeurs (optionnel, pour re-remplir après erreur)
 */
$title = 'Ajouter un livre';
$errors = $errors ?? [];
$old    = $old    ?? [];

function old(string $key, $default = ''): string {
    global $old;
    return htmlspecialchars($old[$key] ?? $default);
}
function hasError(string $key): bool {
    global $errors;
    return !empty($errors[$key]);
}
function err(string $key): string {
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
  background: var(--ink);
  color: var(--cream);
  padding: 2.5rem 2rem;
}
.form-header h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.6rem, 4vw, 2.4rem);
  font-weight: 700;
}
.form-header p { margin-top: .4rem; opacity: .65; font-size: 1rem; }

/* ── Conteneur formulaire ── */
.form-wrap {
  max-width: 720px;
  margin: 2.5rem auto;
  padding: 0 1.5rem;
}

/* ── Carte de section ── */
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
  font-size: 1.2rem;
  margin-bottom: 1.25rem;
  padding-bottom: .6rem;
  border-bottom: 1px solid var(--mist);
  color: var(--ink);
}

/* ── Groupes ── */
.form-group { margin-bottom: 1.25rem; }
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

/* ── Checkbox disponible ── */
.checkbox-wrap {
  display: flex;
  align-items: center;
  gap: .6rem;
  cursor: pointer;
}
.checkbox-wrap input[type=checkbox] {
  width: 18px; height: 18px;
  accent-color: var(--sienna);
  cursor: pointer;
}
.checkbox-wrap span { font-size: 1rem; color: #3a3028; }

/* ── Liste d'auteurs (multi-select) ── */
.auteurs-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: .5rem;
  max-height: 220px;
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
.auteurs-hint { font-size: .85rem; color: #7a7060; margin-top: .4rem; font-style: italic; }

/* ── Boutons ── */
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
  background: var(--sienna);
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
.btn-submit:hover { background: #a04432; transform: translateY(-1px); }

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
  cursor: pointer;
  transition: border-color .2s, color .2s;
}
.btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

/* ── Alerte erreurs globales ── */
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

  <header class="form-header">
    <h1>Ajouter un livre</h1>
    <p>Remplissez les informations ci-dessous pour référencer une nouvelle œuvre.</p>
  </header>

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

    <form method="POST" action="/livres" novalidate>
      <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

      <!-- Section 1 : Informations bibliographiques -->
      <div class="form-section">
        <h2 class="form-section-title">Informations bibliographiques</h2>

        <!-- Titre -->
        <div class="form-group">
          <label for="titre">Titre <span class="required">*</span></label>
          <input
            type="text"
            id="titre"
            name="titre"
            class="form-control <?= hasError('titre') ? 'is-invalid' : '' ?>"
            value="<?= old('titre') ?>"
            placeholder="ex. : Le Petit Prince"
            required
          >
          <?php if (hasError('titre')): ?><span class="form-error"><?= err('titre') ?></span><?php endif; ?>
        </div>

        <!-- ISBN + Catégorie -->
        <div class="form-row">
          <div class="form-group">
            <label for="isbn">ISBN</label>
            <input
              type="text"
              id="isbn"
              name="isbn"
              class="form-control <?= hasError('isbn') ? 'is-invalid' : '' ?>"
              value="<?= old('isbn') ?>"
              placeholder="978-3-16-148410-0"
              maxlength="17"
            >
            <?php if (hasError('isbn')): ?><span class="form-error"><?= err('isbn') ?></span><?php endif; ?>
          </div>

          <div class="form-group">
            <label for="categorie_id">Catégorie</label>
            <select
              id="categorie_id"
              name="categorie_id"
              class="form-control <?= hasError('categorie_id') ? 'is-invalid' : '' ?>"
            >
              <option value="">— Sans catégorie —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"
                  <?= (string)($old['categorie_id'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (hasError('categorie_id')): ?><span class="form-error"><?= err('categorie_id') ?></span><?php endif; ?>
          </div>
        </div>

        <!-- Résumé -->
        <div class="form-group">
          <label for="resume">Résumé</label>
          <textarea
            id="resume"
            name="resume"
            class="form-control"
            placeholder="Présentez brièvement le contenu du livre…"
          ><?= old('resume') ?></textarea>
        </div>

        <!-- Disponibilité -->
        <div class="form-group">
          <label class="checkbox-wrap">
            <input
              type="checkbox"
              name="disponible"
              value="1"
              <?= !empty($old['disponible']) ? 'checked' : 'checked' /* disponible par défaut */ ?>
            >
            <span>Disponible à l'emprunt</span>
          </label>
        </div>
      </div>

      <!-- Section 2 : Auteurs -->
      <div class="form-section">
        <h2 class="form-section-title">Auteurs <span class="required">*</span></h2>

        <?php if (empty($auteurs)): ?>
          <p style="color:#7a7060;font-style:italic;">
            Aucun auteur enregistré.
            <a href="/auteurs/create" style="color:var(--sienna);">Ajouter un auteur</a>
          </p>
        <?php else: ?>
          <div class="auteurs-list" role="group" aria-label="Sélection des auteurs">
            <?php foreach ($auteurs as $auteur):
              $checked = in_array((string)$auteur['id'], (array)($old['auteur_ids'] ?? []));
            ?>
              <div class="auteur-option">
                <input
                  type="checkbox"
                  id="auteur_<?= (int)$auteur['id'] ?>"
                  name="auteur_ids[]"
                  value="<?= (int)$auteur['id'] ?>"
                  <?= $checked ? 'checked' : '' ?>
                >
                <label for="auteur_<?= (int)$auteur['id'] ?>">
                  <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
          <p class="auteurs-hint">Cochez un ou plusieurs auteurs.</p>
        <?php endif; ?>

        <?php if (hasError('auteur_ids')): ?>
          <span class="form-error"><?= err('auteur_ids') ?></span>
        <?php endif; ?>
      </div>

      <!-- Actions -->
      <div class="form-actions">
        <button type="submit" class="btn-submit">✓ Enregistrer le livre</button>
        <a href="/livres" class="btn-cancel">Annuler</a>
      </div>

    </form>
  </div>
</div>