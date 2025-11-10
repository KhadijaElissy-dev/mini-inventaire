<?php
session_start();
include "db.php";

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
$user = $_SESSION['user'];
if ($user['role'] !== 'admin') die("Non autorisé");

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID invalide");

$res = $conn->query("SELECT * FROM emplacements WHERE id=$id");
if ($res->num_rows === 0) die("Emplacement introuvable");
$emplacement = $res->fetch_assoc();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    if ($nom === '') $error = "Le nom est obligatoire";
    else {
        $nom_safe = $conn->real_escape_string($nom);
        $check = $conn->query("SELECT id FROM emplacements WHERE nom='$nom_safe' AND id<>$id");
        if($check->num_rows > 0) $error = "Cet emplacement existe déjà !";
        else {
            $conn->query("UPDATE emplacements SET nom='$nom_safe' WHERE id=$id");
            header("Location: emplacements.php"); // Retour automatique
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Emplacement</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#f5f7fa;margin:0;padding:0;}
.container{max-width:600px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.08);}
h2{color:#2c3e50;margin-bottom:20px;}
input[type=text]{width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;font-size:14px;margin-bottom:15px;}
button{background:#27ae60;color:white;border:none;padding:10px 16px;border-radius:8px;font-weight:600;cursor:pointer;transition:0.2s;}
button:hover{background:#2ecc71;}
.error{background:#fff0f0;color:#c0392b;padding:10px;border-radius:8px;margin-bottom:15px;}
</style>
</head>
<body>
<div class="container">
    <h2>Modifier Emplacement</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($emplacement['nom']); ?>" required>
        <button type="submit">Enregistrer</button>
    </form>
</div>
</body>
</html>