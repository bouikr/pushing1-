<?php
// app/Core/Database.php

class Database
{
    private static $instance = null; // PHP 7.1 : pas de typed properties

    // TODO 1 : Constructeur privé — empêche l'instanciation externe
    private function __construct() {}

    // Bloquer le clonage et la désérialisation (bonnes pratiques Singleton)
    private function __clone() {}
    private function __wakeup() {}

    public static function getInstance(): PDO
    {
        // TODO 2 : Créer la connexion PDO uniquement si elle n'existe pas encore
        if (self::$instance === null) {

            // DSN construit depuis les constantes définies dans config/database.php
            $dsn = DB_DRIVER . ':host=' . DB_HOST . ';port=' . DB_PORT
                 . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            self::$instance = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                [
                    // Lève une exception sur toute erreur SQL
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

                    // fetch() retourne un tableau associatif par défaut
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                    // Utilise les vraies requêtes préparées (sécurité + perfs)
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }

        // TODO 3 : Retourner l'instance unique
        return self::$instance;
    }
}