<?php
/**
 * app/Models/Emprunt.php
 * Logique métier complète des emprunts de livres.
 *
 * Constantes attendues (config/database.php) :
 *   DB_DRIVER, DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_CHARSET
 *
 * Schéma supposé :
 *   emprunts  (id, user_id, livre_id, date_emprunt, date_retour_prevue,
 *              date_retour_reel NULL, statut ENUM('en_cours','rendu','retard'), penalite DECIMAL)
 *   livres    (id, titre, nb_exemplaires, disponible, …)
 *
 * Tarif de pénalité : 2 MAD par jour de retard.
 */

require_once __DIR__ . '/../Core/Database.php';

class Emprunt
{
    // ── Configuration ────────────────────────────────────────────────────────
    const DUREE_EMPRUNT_JOURS  = 14;   // délai par défaut entre emprunt et retour prévu
    const PENALITE_PAR_JOUR    = 2.00; // MAD / jour de retard
    const STATUT_EN_COURS      = 'en_cours';
    const STATUT_RENDU         = 'rendu';
    const STATUT_RETARD        = 'retard';

    /** @var PDO */
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    // =========================================================================
    // 1. EMPRUNTER
    // =========================================================================

    /**
     * Crée un emprunt pour un utilisateur sur un livre donné.
     * Toute l'opération est atomique (transaction PDO).
     *
     * @param  int   $userId
     * @param  int   $livreId
     * @return int   ID de l'emprunt créé
     * @throws RuntimeException  Si le livre est indisponible ou déjà emprunté
     *                           par cet utilisateur.
     */
    public function emprunter(int $userId, int $livreId): int
    {
        $pdo = $this->pdo;

        try {
            $pdo->beginTransaction();

            // ── TODO 1 : Vérifier nb_exemplaires > 0 ──────────────────────────
            // On pose un verrou pessimiste (FOR UPDATE) pour éviter la race
            // condition si deux utilisateurs empruntent simultanément.
            $stmtCheck = $pdo->prepare(
                'SELECT nb_exemplaires, disponible
                   FROM livres
                  WHERE id = :livre_id
                    FOR UPDATE'
            );
            $stmtCheck->execute([':livre_id' => $livreId]);
            $livre = $stmtCheck->fetch();

            if (!$livre) {
                throw new RuntimeException("Livre introuvable (id={$livreId}).");
            }

            if ((int)$livre['nb_exemplaires'] <= 0 || !(bool)$livre['disponible']) {
                throw new RuntimeException(
                    "Ce livre n'est pas disponible à l'emprunt (aucun exemplaire libre)."
                );
            }

            // Vérifier que cet utilisateur n'a pas déjà un emprunt en cours
            // pour ce même livre.
            $stmtDup = $pdo->prepare(
                "SELECT id FROM emprunts
                  WHERE user_id  = :user_id
                    AND livre_id = :livre_id
                    AND statut   = :statut
                  LIMIT 1"
            );
            $stmtDup->execute([
                ':user_id'  => $userId,
                ':livre_id' => $livreId,
                ':statut'   => self::STATUT_EN_COURS,
            ]);

            if ($stmtDup->fetch()) {
                throw new RuntimeException(
                    "Vous empruntez déjà un exemplaire de ce livre."
                );
            }

            // ── TODO 2 : INSERT dans emprunts ─────────────────────────────────
            $dateEmprunt       = date('Y-m-d');
            $dateRetourPrevue  = date('Y-m-d', strtotime("+{self::DUREE_EMPRUNT_JOURS} days"));
            // PHP 7.1 : on ne peut pas interpoler les constantes de classe,
            // on passe par une variable.
            $dateRetourPrevue  = date('Y-m-d', strtotime('+' . self::DUREE_EMPRUNT_JOURS . ' days'));

            $stmtInsert = $pdo->prepare(
                'INSERT INTO emprunts
                    (user_id, livre_id, date_emprunt, date_retour_prevue,
                     date_retour_reel, statut, penalite)
                 VALUES
                    (:user_id, :livre_id, :date_emprunt, :date_retour_prevue,
                     NULL, :statut, 0.00)'
            );
            $stmtInsert->execute([
                ':user_id'           => $userId,
                ':livre_id'          => $livreId,
                ':date_emprunt'      => $dateEmprunt,
                ':date_retour_prevue'=> $dateRetourPrevue,
                ':statut'            => self::STATUT_EN_COURS,
            ]);

            $empruntId = (int)$pdo->lastInsertId();

            // ── TODO 3 : UPDATE livres SET nb_exemplaires = nb_exemplaires - 1 ─
            $stmtDecr = $pdo->prepare(
                'UPDATE livres
                    SET nb_exemplaires = nb_exemplaires - 1
                  WHERE id = :livre_id'
            );
            $stmtDecr->execute([':livre_id' => $livreId]);

            // ── TODO 4 : Si nb_exemplaires = 0, SET disponible = 0 ────────────
            $stmtDispo = $pdo->prepare(
                'UPDATE livres
                    SET disponible = CASE WHEN nb_exemplaires = 0 THEN 0 ELSE 1 END
                  WHERE id = :livre_id'
            );
            $stmtDispo->execute([':livre_id' => $livreId]);

            $pdo->commit();

            return $empruntId;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e; // remonter au contrôleur
        }
    }

    // =========================================================================
    // 2. RETOURNER
    // =========================================================================

    /**
     * Enregistre le retour d'un emprunt.
     * Calcule la pénalité si le retour est tardif, remet l'exemplaire en stock.
     *
     * @param  int    $empruntId
     * @return array  ['penalite' => float, 'jours_retard' => int]
     * @throws RuntimeException
     */
    public function retourner(int $empruntId): array
    {
        $pdo = $this->pdo;

        try {
            $pdo->beginTransaction();

            // Récupérer l'emprunt en cours (verrou)
            $stmt = $pdo->prepare(
                "SELECT e.*, l.nb_exemplaires
                   FROM emprunts e
                   JOIN livres l ON l.id = e.livre_id
                  WHERE e.id = :id
                    AND e.statut IN (:s1, :s2)
                    FOR UPDATE"
            );
            $stmt->execute([
                ':id' => $empruntId,
                ':s1' => self::STATUT_EN_COURS,
                ':s2' => self::STATUT_RETARD,
            ]);
            $emprunt = $stmt->fetch();

            if (!$emprunt) {
                throw new RuntimeException(
                    "Emprunt introuvable ou déjà clôturé (id={$empruntId})."
                );
            }

            // ── Calculer la pénalité ──────────────────────────────────────────
            $penalite    = $this->calculerPenalite($emprunt['date_retour_prevue']);
            $joursRetard = $this->joursRetard($emprunt['date_retour_prevue']);
            $dateRetourReel = date('Y-m-d');

            // ── Mettre à jour le statut et la date de retour réel ─────────────
            $nouveauStatut = $joursRetard > 0
                ? self::STATUT_RETARD
                : self::STATUT_RENDU;

            $stmtUpdate = $pdo->prepare(
                'UPDATE emprunts
                    SET date_retour_reel = :date_retour_reel,
                        statut           = :statut,
                        penalite         = :penalite
                  WHERE id = :id'
            );
            $stmtUpdate->execute([
                ':date_retour_reel' => $dateRetourReel,
                ':statut'           => $nouveauStatut,
                ':penalite'         => $penalite,
                ':id'               => $empruntId,
            ]);

            // ── Remettre l'exemplaire en stock ────────────────────────────────
            $stmtStock = $pdo->prepare(
                'UPDATE livres
                    SET nb_exemplaires = nb_exemplaires + 1,
                        disponible     = 1
                  WHERE id = :livre_id'
            );
            $stmtStock->execute([':livre_id' => $emprunt['livre_id']]);

            $pdo->commit();

            return [
                'penalite'     => $penalite,
                'jours_retard' => $joursRetard,
                'statut'       => $nouveauStatut,
            ];

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // =========================================================================
    // 3. CALCULER PÉNALITÉ
    // =========================================================================

    /**
     * Calcule la pénalité financière d'un retard.
     * Retourne 0.00 si le retour est dans les temps.
     *
     * @param  string $dateRetourPrevue  Format 'Y-m-d'
     * @return float  Montant en MAD
     */
    public function calculerPenalite(string $dateRetourPrevue): float
    {
        $jours = $this->joursRetard($dateRetourPrevue);
        return $jours > 0
            ? round($jours * self::PENALITE_PAR_JOUR, 2)
            : 0.00;
    }

    // =========================================================================
    // 4. MES EMPRUNTS (historique utilisateur)
    // =========================================================================

    /**
     * Retourne l'historique complet des emprunts d'un utilisateur,
     * avec les informations du livre et la pénalité calculée à la volée
     * pour les emprunts encore en cours.
     *
     * @param  int    $userId
     * @return array  Tableau de lignes enrichies
     */
    public function getMesEmprunts(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                e.id                  AS emprunt_id,
                e.date_emprunt,
                e.date_retour_prevue,
                e.date_retour_reel,
                e.statut,
                e.penalite            AS penalite_enregistree,
                l.id                  AS livre_id,
                l.titre,
                l.isbn,
                c.nom                 AS categorie,
                GROUP_CONCAT(
                    CONCAT(a.prenom, ' ', a.nom)
                    ORDER BY a.nom
                    SEPARATOR ', '
                )                     AS auteurs
             FROM emprunts e
             JOIN livres   l  ON l.id = e.livre_id
             LEFT JOIN categories c  ON c.id = l.categorie_id
             LEFT JOIN livres_auteurs la ON la.livre_id = l.id
             LEFT JOIN auteurs a         ON a.id = la.auteur_id
            WHERE e.user_id = :user_id
            GROUP BY e.id, l.id, c.id
            ORDER BY e.date_emprunt DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        $rows = $stmt->fetchAll();

        // Enrichir chaque ligne avec la pénalité courante pour les en-cours
        foreach ($rows as &$row) {
            if ($row['statut'] === self::STATUT_EN_COURS) {
                $row['penalite_courante'] = $this->calculerPenalite(
                    $row['date_retour_prevue']
                );
                $row['jours_retard'] = max(0, $this->joursRetard($row['date_retour_prevue']));
                $row['en_retard']    = $row['jours_retard'] > 0;
            } else {
                $row['penalite_courante'] = (float)$row['penalite_enregistree'];
                $row['jours_retard']      = 0;
                $row['en_retard']         = false;
            }
        }
        unset($row);

        return $rows;
    }

    // =========================================================================
    // 5. EMPRUNTS EN RETARD (admin)
    // =========================================================================

    /**
     * Retourne tous les emprunts dont la date de retour prévue est dépassée
     * et qui ne sont pas encore rendus.
     * Réservé à l'administration.
     *
     * @return array
     */
    public function getEnRetard(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                e.id                  AS emprunt_id,
                e.date_emprunt,
                e.date_retour_prevue,
                DATEDIFF(CURDATE(), e.date_retour_prevue) AS jours_retard,
                DATEDIFF(CURDATE(), e.date_retour_prevue)
                    * :penalite_jour  AS penalite_courante,
                e.statut,
                u.id                  AS user_id,
                u.nom                 AS user_nom,
                u.prenom              AS user_prenom,
                u.email               AS user_email,
                l.id                  AS livre_id,
                l.titre,
                l.isbn
             FROM emprunts e
             JOIN users  u  ON u.id  = e.user_id
             JOIN livres l  ON l.id  = e.livre_id
            WHERE e.date_retour_prevue < CURDATE()
              AND e.statut IN ('en_cours', 'retard')
              AND e.date_retour_reel IS NULL
            ORDER BY jours_retard DESC"
        );
        $stmt->execute([':penalite_jour' => self::PENALITE_PAR_JOUR]);

        return $stmt->fetchAll();
    }

    // =========================================================================
    // 6. MÉTHODES UTILITAIRES PRIVÉES
    // =========================================================================

    /**
     * Nombre de jours de retard par rapport à aujourd'hui.
     * Retourne un entier négatif (ou 0) si on est dans les temps.
     *
     * @param  string $dateRetourPrevue  Format 'Y-m-d'
     * @return int
     */
    private function joursRetard(string $dateRetourPrevue): int
    {
        $prevue     = new DateTime($dateRetourPrevue);
        $aujourdhui = new DateTime(date('Y-m-d'));
        $diff       = (int)$aujourdhui->diff($prevue)->days;

        // diff() donne toujours une valeur positive ; on regarde le signe
        return $aujourdhui > $prevue ? $diff : -$diff;
    }

    // =========================================================================
    // 7. MÉTHODES COMPLÉMENTAIRES
    // =========================================================================

    /**
     * Récupère un emprunt par son ID (avec infos livre + utilisateur).
     *
     * @param  int        $empruntId
     * @return array|null
     */
    public function findById(int $empruntId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.*, l.titre, l.isbn, u.nom AS user_nom, u.prenom AS user_prenom
               FROM emprunts e
               JOIN livres l ON l.id = e.livre_id
               JOIN users  u ON u.id = e.user_id
              WHERE e.id = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $empruntId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Met à jour automatiquement le statut des emprunts dépassés en 'retard'.
     * À appeler via un cron ou au bootstrap de l'application.
     *
     * @return int  Nombre de lignes mises à jour
     */
    public function syncStatutsRetard(): int
    {
        $stmt = $this->pdo->prepare(
            "UPDATE emprunts
                SET statut = :retard
              WHERE date_retour_prevue < CURDATE()
                AND statut = :en_cours
                AND date_retour_reel IS NULL"
        );
        $stmt->execute([
            ':retard'   => self::STATUT_RETARD,
            ':en_cours' => self::STATUT_EN_COURS,
        ]);

        return $stmt->rowCount();
    }
   
    public function findEnAttente()
    {
        $pdo = Database::getInstance();
        $sql = "SELECT 
                    e.id,
                    e.date_emprunt,
                    e.date_retour_prev,
                    e.statut,
                    u.id as user_id,
                    u.nom as user_nom,
                    u.prenom as user_prenom,
                    u.email as user_email,
                    u.cne,
                    l.id as livre_id,
                    l.titre as livre_titre,
                    l.isbn,
                    l.nb_exemplaires
                FROM emprunts e
                JOIN users u ON e.user_id = u.id
                JOIN livres l ON e.livre_id = l.id
                WHERE e.statut = 'attente'
                ORDER BY e.date_emprunt ASC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Valide un emprunt (passe de 'attente' a 'en_cours')
     */
    public function valider($empruntId)
    {
        $pdo = Database::getInstance();
        
        $stmt = $pdo->prepare("
            UPDATE {$this->table} 
            SET statut = 'en_cours' 
            WHERE id = :id AND statut = 'attente'
        ");
        $stmt->bindValue(':id', $empruntId, \PDO::PARAM_INT);
        
        return $stmt->execute() && $stmt->rowCount() > 0;
    }

    /**
     * Refuse un emprunt (supprime l'enregistrement ou marque 'refuse')
     */
    public function refuser($empruntId)
    {
        $pdo = Database::getInstance();
        
        // On supprime l'emprunt en attente et on remet le stock
        try {
            $pdo->beginTransaction();
            
            // Recupere les infos
            $stmt = $pdo->prepare("SELECT livre_id FROM {$this->table} WHERE id = :id AND statut = 'attente'");
            $stmt->bindValue(':id', $empruntId, \PDO::PARAM_INT);
            $stmt->execute();
            $emprunt = $stmt->fetch();
            
            if (!$emprunt) {
                $pdo->rollBack();
                return false;
            }
            
            // Supprime l'emprunt
            $stmt = $pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $stmt->bindValue(':id', $empruntId, \PDO::PARAM_INT);
            $stmt->execute();
            
            // Remet le stock
            $stmt = $pdo->prepare("UPDATE livres SET nb_exemplaires = nb_exemplaires + 1, disponible = 1 WHERE id = :id");
            $stmt->bindValue(':id', $emprunt['livre_id'], \PDO::PARAM_INT);
            $stmt->execute();
            
            $pdo->commit();
            return true;
            
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}