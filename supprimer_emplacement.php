<?php
session_start();
include "db.php";

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "admin") {
    die("⛔ Accès refusé !");
}

$id = (int)$_GET["id"];

// Vérifier si emplacement existe
$stmt = $conn->prepare("SELECT * FROM emplacements WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

if (!$emp) {
    die("⚠ Emplacement introuvable !");
}

// Supprimer
$delete = $conn->prepare("DELETE FROM emplacements WHERE id=?");
$delete->bind_param("i", $id);
if ($delete->execute()) {
    // ✅ Retour automatique
    header("Location: emplacements.php");
    exit();
} else {
    echo "⚠ Erreur lors de la suppression.";
}
?>