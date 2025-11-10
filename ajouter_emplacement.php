<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = trim($_POST['nom'] ?? '');
    if($nom !== ''){
        $stmt = $conn->prepare("INSERT INTO emplacements(nom) VALUES(?)");
        $stmt->bind_param("s", $nom);
        $stmt->execute();
        header('Location: emplacements.php'); // ترجع مباشرة للواجهة ديال emplacements
        exit();
    } else {
        $error = "Le nom est obligatoire";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Emplacement</title>
<style>
body{font-family:sans-serif;background:#f5f7fa;padding:30px;}
.container{max-width:400px;margin:auto;background:white;padding:25px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
input,button{width:100%;padding:10px;margin-bottom:15px;border-radius:6px;border:1px solid #ccc;}
button{background:#27ae60;color:white;border:none;font-weight:600;cursor:pointer;}
.error{color:red;margin-bottom:12px;}
a.retour{
    display:inline-block;
    margin-bottom:15px;
    font-size:12px;
    color:#2980b9;
    text-decoration:none;
}
a.retour:hover{ text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
<h2>Ajouter Emplacement</h2>
<a href="emplacements.php" class="retour">← Retour aux emplacements</a>
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
<input type="text" name="nom" placeholder="Nom de l'emplacement" required>
<button type="submit">Enregistrer</button>
</form>
</div>
</body>
</html>