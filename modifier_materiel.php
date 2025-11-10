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

$id = (int)$_GET["id"];
$message = "";

// Charger l'ancien matériel
$stmt = $conn->prepare("SELECT * FROM materiels WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$materiel = $stmt->get_result()->fetch_assoc();

if (!$materiel) {
    header("Location: materiels.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reference = trim($_POST["reference"]);
    $designation = trim($_POST["designation"]);
    $categorie_id = $_POST["categorie_id"];
    $emplacement_id = $_POST["emplacement_id"];
    $quantite = (int)$_POST["quantite"];
    $etat = $_POST["etat"];

    if ($quantite < 0) {
        $message = "⚠ La quantité doit être >= 0.";
    } elseif (!in_array($etat, ["OK","HS","Répar"])) {
        $message = "⚠ L'état doit être OK, HS ou Répar.";
    } else {
        // Vérification si la référence existe déjà chez un autre matériel
        $check = $conn->prepare("SELECT id FROM materiels WHERE reference=? AND id<>?");
        $check->bind_param("si", $reference, $id);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $message = "⚠ La référence '$reference' est déjà utilisée.";
        } else {
            $stmt = $conn->prepare("UPDATE materiels SET reference=?, designation=?, categorie_id=?, emplacement_id=?, quantite=?, etat=? WHERE id=?");
            $stmt->bind_param("ssiiisi", $reference, $designation, $categorie_id, $emplacement_id, $quantite, $etat, $id);
            if ($stmt->execute()) {
                header("Location: materiels.php");
                exit();
            } else {
                $message = "Erreur: " . $stmt->error;
            }
        }
    }
}

$categories = $conn->query("SELECT * FROM categories");
$emplacements = $conn->query("SELECT * FROM emplacements");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Matériel</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin:0; background:#f5f7fa; }
    .container { max-width:600px; margin:40px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    h2 { margin-top:0; color:#2c3e50; }
    label { display:block; margin-top:15px; margin-bottom:5px; font-weight:600; }
    input, select { width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; }
    button { margin-top:20px; padding:10px 16px; background:#2980b9; border:none; color:white; border-radius:6px; cursor:pointer; font-weight:bold; }
    .error { margin-top:15px; padding:10px; background:#fff0f0; border:1px solid #f5c2c2; color:#a94442; border-radius:6px; }
  </style>
</head>
<body>
<?php include "menu.php"; ?>
<div class="container">
  <h2>✏️ Modifier Matériel</h2>
  <?php if ($message): ?><div class="error"><?php echo $message; ?></div><?php endif; ?>

  <form method="POST">
    <label>Référence</label>
    <input type="text" name="reference" value="<?php echo htmlspecialchars($materiel['reference']); ?>" required>

    <label>Désignation</label>
    <input type="text" name="designation" value="<?php echo htmlspecialchars($materiel['designation']); ?>" required>

    <label>Catégorie</label>
    <select name="categorie_id" required>
      <?php while($cat = $categories->fetch_assoc()): ?>
        <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id']==$materiel['categorie_id']) echo 'selected'; ?>>
          <?php echo $cat['nom']; ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Emplacement</label>
    <select name="emplacement_id" required>
      <?php while($emp = $emplacements->fetch_assoc()): ?>
        <option value="<?php echo $emp['id']; ?>" <?php if ($emp['id']==$materiel['emplacement_id']) echo 'selected'; ?>>
          <?php echo $emp['nom']; ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Quantité</label>
    <input type="number" name="quantite" value="<?php echo $materiel['quantite']; ?>" required min="0">

    <label>État</label>
    <select name="etat" required>
      <option value="OK" <?php if ($materiel['etat']=='OK') echo 'selected'; ?>>OK</option>
      <option value="HS" <?php if ($materiel['etat']=='HS') echo 'selected'; ?>>HS</option>
      <option value="Répar" <?php if ($materiel['etat']=='Répar') echo 'selected'; ?>>Répar</option>
    </select>

    <button type="submit">Mettre à jour</button>
  </form>
</div>
</body>
</html>