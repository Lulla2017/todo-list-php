<?php
/**
 * Paramètres de connexion à la base de données todo_list_php.
 * Les valeurs par défaut conviennent à un environnement local
 * (Wamp/Mamp/Xampp/Lamp) ; elles peuvent être surchargées par
 * des variables d'environnement pour un déploiement distant.
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'todo_list_php');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');
