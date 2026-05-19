<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Livre;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Emprunt;

/**
 * LibrUCA — LivreController.php
 * ==============================
 * Gestion du catalogue de livres (CRUD complet).
 */
class LivreController extends Controller
{
    private $livreModel;

    public function __construct()
    {
        $this->livreModel = new Livre();
    }

    // ──────────────────────────────────────────────
    // PUBLIC — Accès sans authentification
    // ──────────────────────────────────────────────

    /**
     * Liste paginée du catalogue.
     * Supporte filtres : ?q=recherche&categorie=id
     */
    public function index(): void
    {
        // 1. Récupérer les filtres GET
        $q          = isset($_GET['q'])          ? trim($_GET['q'])          : '';
        $categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie']  : 0;

        // 2. Recherche ou liste complète
        if ($q !== '') {
            $livres = $this->livreModel->search($q);
        } else {
            $livres = $this->livreModel->findAllWithDetails();
        }

        // Filtrer par catégorie si demandé
        if ($categorieId > 0) {
            $livres = array_filter($livres, function($livre) use ($categorieId) {
                return (int) $livre['categorie_id'] === $categorieId;
            });
            $livres = array_values($livres);
        }

        // 3. Récupérer les catégories pour le filtre
        $categorieModel = new Categorie();
        $categories     = $categorieModel->findAll();

        // 4. Rendre la vue
        $this->render('livres/index', [
            'title'       => 'Catalogue — LibrUCA',
            'livres'      => $livres,
            'categories'  => $categories,
            'q'           => $q,
            'categorieId' => $categorieId,
        ]);
    }

    /**
     * Fiche détaillée d'un livre.
     */
    public function show(int $id): void
    {
        // 1. Récupérer le livre avec ses auteurs
        $livre = $this->livreModel->findWithAuteurs($id);

        // 2. Livre introuvable → redirect avec flash
        if ($livre === null) {
            $this->flash('error', 'Livre introuvable.');
            $this->redirect('/livres');
            return;
        }

        // 3. Vérifier si l'utilisateur a déjà un emprunt actif sur ce livre
        $dejEmprunte = false;
        if (isset($_SESSION['user'])) {
            $empruntModel = new Emprunt();
            $dejEmprunte  = $empruntModel->hasEmpruntActif(
                $_SESSION['user']['id'],
                $id
            );
        }

        $this->render('livres/show', [
            'title'       => $livre['titre'] . ' — LibrUCA',
            'livre'       => $livre,
            'dejEmprunte' => $dejEmprunte,
        ]);
    }

    // ──────────────────────────────────────────────
    // ADMIN — Accès restreint (role admin)
    // ──────────────────────────────────────────────

    /**
     * Formulaire de création.
     */
    public function create(): void
    {
        Middleware::requireAdmin();

        // Récupérer auteurs et catégories pour les selects
        $auteurModel    = new Auteur();
        $categorieModel = new Categorie();

        $this->render('livres/create', [
            'title'      => 'Ajouter un livre — Admin',
            'auteurs'    => $auteurModel->findAll(),
            'categories' => $categorieModel->findAll(),
        ]);
    }

    /**
     * Traitement du formulaire de création (POST).
     */
    public function store(): void
    {
        Middleware::requireAdmin();

        // 2. Valider les données POST
        $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
        $note  = isset($_POST['note'])  ? (float) $_POST['note'] : null;

        if ($titre === '') {
            $this->flash('error', 'Le titre est obligatoire.');
            $this->redirect('/livres/create');
            return;
        }

        if ($note !== null && ($note < 0 || $note > 20)) {
            $this->flash('error', 'La note doit être comprise entre 0 et 20.');
            $this->redirect('/livres/create');
            return;
        }

        // 3. Insérer le livre
        $data = [
            'titre'                   => $titre,
            'isbn'                    => isset($_POST['isbn'])         ? trim($_POST['isbn'])         : null,
            'annee_publication'       => isset($_POST['annee'])        ? (int) $_POST['annee']        : null,
            'categorie_id'            => isset($_POST['categorie_id']) ? (int) $_POST['categorie_id'] : null,
            'note'                    => $note,
            'exemplaires_disponibles' => isset($_POST['exemplaires'])  ? (int) $_POST['exemplaires']  : 1,
            'description'             => isset($_POST['description'])  ? trim($_POST['description'])  : null,
        ];

        $livreId = $this->livreModel->create($data);

        // 4. Attacher les auteurs sélectionnés
        if (!empty($_POST['auteurs']) && is_array($_POST['auteurs'])) {
            foreach ($_POST['auteurs'] as $auteurId) {
                $this->livreModel->attachAuteur($livreId, (int) $auteurId);
            }
        }

        // 5. Flash succès + redirect
        $this->flash('success', 'Livre ajouté avec succès.');
        $this->redirect('/livres');
    }

    /**
     * Formulaire de modification pré-rempli.
     */
    public function edit(int $id): void
    {
        Middleware::requireAdmin();

        $livre = $this->livreModel->findWithAuteurs($id);

        if ($livre === null) {
            $this->flash('error', 'Livre introuvable.');
            $this->redirect('/livres');
            return;
        }

        $auteurModel    = new Auteur();
        $categorieModel = new Categorie();

        // Extraire les IDs des auteurs déjà associés
        $auteursAssocies = array_map(function($a) {
            return $a['id'];
        }, $livre['auteurs']);

        $this->render('livres/edit', [
            'title'           => 'Modifier — ' . $livre['titre'],
            'livre'           => $livre,
            'auteurs'         => $auteurModel->findAll(),
            'categories'      => $categorieModel->findAll(),
            'auteursAssocies' => $auteursAssocies,
        ]);
    }

    /**
     * Traitement de la modification (POST).
     */
    public function update(int $id): void
    {
        Middleware::requireAdmin();

        $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
        $note  = isset($_POST['note'])  ? (float) $_POST['note'] : null;

        if ($titre === '') {
            $this->flash('error', 'Le titre est obligatoire.');
            $this->redirect('/livres/' . $id . '/edit');
            return;
        }

        if ($note !== null && ($note < 0 || $note > 20)) {
            $this->flash('error', 'La note doit être comprise entre 0 et 20.');
            $this->redirect('/livres/' . $id . '/edit');
            return;
        }

        $data = [
            'titre'                   => $titre,
            'isbn'                    => isset($_POST['isbn'])         ? trim($_POST['isbn'])         : null,
            'annee_publication'       => isset($_POST['annee'])        ? (int) $_POST['annee']        : null,
            'categorie_id'            => isset($_POST['categorie_id']) ? (int) $_POST['categorie_id'] : null,
            'note'                    => $note,
            'exemplaires_disponibles' => isset($_POST['exemplaires'])  ? (int) $_POST['exemplaires']  : 1,
            'description'             => isset($_POST['description'])  ? trim($_POST['description'])  : null,
        ];

        $this->livreModel->update($id, $data);

        $this->flash('success', 'Livre modifié avec succès.');
        $this->redirect('/livres/' . $id);
    }

    /**
     * Suppression d'un livre.
     */
    public function destroy(int $id): void
    {
        Middleware::requireAdmin();

        // 1. Vérifier qu'aucun emprunt actif n'existe
        $empruntModel = new Emprunt();
        if ($empruntModel->hasEmpruntActifLivre($id)) {
            $this->flash('error', 'Impossible de supprimer : des emprunts sont en cours pour ce livre.');
            $this->redirect('/livres/' . $id);
            return;
        }

        // 2. Supprimer + flash + redirect
        $this->livreModel->delete($id);
        $this->flash('success', 'Livre supprimé avec succès.');
        $this->redirect('/livres');
    }
}