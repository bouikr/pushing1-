<?php

namespace App\Models;

use App\Core\Model;
use PDO;

/**
 * LibrUCA — Livre.php
 * ====================
 * Modèle métier pour la table `livres`.
 * Hérite des méthodes CRUD génériques de Core\Model.
 */
class Livre extends Model
{
    protected $table = 'livres';

    // ──────────────────────────────────────────────
    // MÉTHODES SPÉCIFIQUES
    // ──────────────────────────────────────────────

    /**
     * Retourne tous les livres avec leur catégorie
     * et la liste concaténée de leurs auteurs.
     *
     * JOIN categories + agrégation auteurs via livre_auteur
     */
    public function findAllWithDetails(): array
    {
        $sql = "SELECT l.*, c.nom AS categorie,
                GROUP_CONCAT(a.nom SEPARATOR ', ') AS auteurs
                FROM livres l
                LEFT JOIN categories c ON l.categorie_id = c.id
                LEFT JOIN livre_auteur la ON l.id = la.livre_id
                LEFT JOIN auteurs a ON la.auteur_id = a.id
                GROUP BY l.id
                ORDER BY l.titre ASC";

        return $this->query($sql);
    }

    /**
     * Retourne un livre avec tous ses auteurs associés.
     *
     * @param  int        $id
     * @return array|null  null si non trouvé
     */
    public function findWithAuteurs(int $id)
    {
        // 1. Récupérer le livre avec sa catégorie
        $sql = "SELECT l.*, c.nom AS categorie
                FROM livres l
                LEFT JOIN categories c ON l.categorie_id = c.id
                WHERE l.id = :id";

        $livre = $this->queryOne($sql, [':id' => $id]);

        if ($livre === null) {
            return null;
        }

        // 2. Récupérer tous les auteurs du livre
        $sqlAuteurs = "SELECT a.*
                       FROM auteurs a
                       INNER JOIN livre_auteur la ON a.id = la.auteur_id
                       WHERE la.livre_id = :id";

        $livre['auteurs'] = $this->query($sqlAuteurs, [':id' => $id]);

        return $livre;
    }

    /**
     * Recherche LIKE sur titre, nom d'auteur ou catégorie.
     *
     * @param  string $q  Terme de recherche
     * @return array
     */
    public function search(string $q): array
    {
        $terme = '%' . $q . '%';

        $sql = "SELECT l.*, c.nom AS categorie,
                GROUP_CONCAT(a.nom SEPARATOR ', ') AS auteurs
                FROM livres l
                LEFT JOIN categories c ON l.categorie_id = c.id
                LEFT JOIN livre_auteur la ON l.id = la.livre_id
                LEFT JOIN auteurs a ON la.auteur_id = a.id
                WHERE l.titre LIKE :terme
                   OR a.nom   LIKE :terme2
                   OR c.nom   LIKE :terme3
                GROUP BY l.id
                ORDER BY l.titre ASC";

        return $this->query($sql, [
            ':terme'  => $terme,
            ':terme2' => $terme,
            ':terme3' => $terme,
        ]);
    }

    /**
     * Associe un auteur à un livre dans la table pivot livre_auteur.
     * Ignore si la relation existe déjà (INSERT IGNORE).
     *
     * @param int $livreId
     * @param int $auteurId
     */
    public function attachAuteur(int $livreId, int $auteurId): void
    {
        $sql = "INSERT IGNORE INTO livre_auteur (livre_id, auteur_id)
                VALUES (:livre_id, :auteur_id)";

        $this->execute($sql, [
            ':livre_id'  => $livreId,
            ':auteur_id' => $auteurId,
        ]);
    }

    /**
     * Décrémente le stock d'exemplaires disponibles.
     * Ne descend pas en dessous de 0.
     *
     * @param int $id
     * @return bool
     */
    public function decrementExemplaires(int $id): bool
    {
        $sql = "UPDATE livres
                SET exemplaires_disponibles = exemplaires_disponibles - 1
                WHERE id = :id
                AND exemplaires_disponibles > 0";

        $lignesAffectees = $this->execute($sql, [':id' => $id]);

        // Retourne true si une ligne a bien été modifiée
        return $lignesAffectees > 0;
    }

    /**
     * Incrémente le stock d'exemplaires disponibles.
     * (Retour d'un emprunt)
     *
     * @param int $id
     * @return bool
     */
    public function incrementExemplaires(int $id): bool
    {
        $sql = "UPDATE livres
                SET exemplaires_disponibles = exemplaires_disponibles + 1
                WHERE id = :id";

        $lignesAffectees = $this->execute($sql, [':id' => $id]);

        return $lignesAffectees > 0;
    }
}