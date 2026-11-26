<?php
$host = "VOTRE_HOST_MYSQL";
$dbname = "VOTRE_NOM_BDD";
$username = "VOTRE_USER_MYSQL";
$password = "VOTRE_MOT_DE_PASSE";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
define('admin', 'VOTRE_MOT_DE_PASSE_ADMIN');
?>