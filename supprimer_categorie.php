<?php
// ===== Connexion à la base =====
$pdo = new PDO("mysql:host=localhost;dbname=mini_inventaire;charset=utf8", "root", "");

// ===== Vérifier si un ID a été envoyé =====
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // تأمين

    // ✅ 1) Vérifier s'il existe des matériels liés à cette catégorie
    $check = $pdo->prepare("SELECT COUNT(*) FROM materiels WHERE categorie_id = ?");
    $check->execute([$id]);
    $nbMateriels = $check->fetchColumn();

    if ($nbMateriels > 0) {
        // ⚠️ 2) Il y a des matériels → bloquer la suppression
        echo "<h3 style='color:red;'>⚠️ Suppression impossible</h3>";
        echo "<p>Cette catégorie contient encore <b>$nbMateriels</b> matériels.<br>
              Veuillez d'abord les supprimer ou les déplacer vers une autre catégorie.</p>";
        echo "<p><a href='categories.php'>⬅ Retour à la liste</a></p>";
        exit(); 
    }

    // ✅ 3) Aucun matériel → on peut supprimer la catégorie
    $del = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $del->execute([$id]);

    // Redirection vers la liste
    header("Location: categories.php");
    exit();

} else {
    // Aucun ID → retour direct
    header("Location: categories.php");
    exit();
}
?>