<?php
$host = "localhost";   // serveur MySQL
$user = "root";        // ton utilisateur MySQL
$pass = "";            // ton mot de passe MySQL (souvent vide en local)
$dbname = "entreprise";

$conn = new mysqli($host, $user, $pass, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}
?>
