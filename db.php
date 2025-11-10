<?php
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "mini_inventaire";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}
?>