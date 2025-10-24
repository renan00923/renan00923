<?php

use Dotenv\Dotenv;

require_once __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

if($_ENV['DB_NAME']) {
    echo "Conexão feita!";
}; 

?>