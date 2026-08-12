<?php
/**
 * Point d'entrée commun à toutes les pages : démarre la session,
 * charge la configuration, la connexion PDO et les fonctions utilitaires.
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
