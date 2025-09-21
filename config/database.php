<?php
$host = 'localhost';     // or your DB host
$dbname = 'bd_eglise';    // your DB name
$username = 'root';  // your DB user
$password = '';  // your DB password
$charset = 'utf8mb4';    // recommended charset

// Connexion
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur connexion BDD: " . $e->getMessage());
}
?>
