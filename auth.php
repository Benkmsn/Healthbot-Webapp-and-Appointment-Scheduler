<?php
$settings = require( __DIR__ . "/settings.php" );
require( __DIR__ . "/database.php" );

function get_db(): PDO {
    $db = new PDO( "mysql:host=localhost;dbname=chatapp", "root", "" );
    return $db;
}

function get_charts( $db) {
    $stmt = $db->query( "SELECT id, title FROM conversations ORDER BY id DESC" );
    return $stmt->fetchAll( PDO::FETCH_KEY_PAIR);
}