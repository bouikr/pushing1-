<?php
// public/index.php

session_start();

// CORRECTION : remonter d'un dossier pour atteindre vendor/
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use App\Core\Router;

$router = new Router();
$router->dispatch();