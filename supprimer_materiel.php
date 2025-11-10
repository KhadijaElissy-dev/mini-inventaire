<?php
session_start();
include "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: materiels.php");
    exit();
}

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM materiels WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

// 🔄 
header("Location: materiels.php");
exit();
?>