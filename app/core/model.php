<?php

namespace App\Core;

use PDO;

abstract class Model
{
    protected $table;
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * SELECT * FROM {table}
     */
    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * SELECT * FROM {table} WHERE id = :id
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result !== false ? $result : null;
    }

    /**
     * INSERT dynamique
     */
    public function create(array $data): int
    {
        // 1. Extraire les colonnes
        $columns = implode(', ', array_keys($data));

        // 2. Construire les placeholders :col1, :col2, ...
        $placeholders = implode(', ', array_map(
            function($col) { return ':' . $col; },
            array_keys($data)
        ));

        // 3. Préparer la requête
        $sql  = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        // 4. Binder chaque valeur
        foreach ($data as $col => $val) {
            $stmt->bindValue(':' . $col, $val);
        }

        $stmt->execute();

        // 5. Retourner l'ID inséré
        return (int) $this->db->lastInsertId();
    }

    /**
     * UPDATE dynamique
     */
    public function update(int $id, array $data): bool
    {
        // 1. Construire "col1 = :col1, col2 = :col2, ..."
        $setParts = array_map(
            function($col) { return "{$col} = :{$col}"; },
            array_keys($data)
        );
        $setClause = implode(', ', $setParts);

        // 2. Préparer la requête
        $sql  = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        // 3. Binder les valeurs des colonnes
        foreach ($data as $col => $val) {
            $stmt->bindValue(':' . $col, $val);
        }

        // 4. Binder l'ID
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * DELETE FROM {table} WHERE id = :id
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ──────────────────────────────────────────────
    // MÉTHODES UTILITAIRES — FOURNIES
    // ──────────────────────────────────────────────

    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result !== false ? $result : null;
    }

    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}