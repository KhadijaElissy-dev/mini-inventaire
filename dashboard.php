<?php
session_start();
include "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

// 🔹 Stats
$total_materiels = $conn->query("SELECT COUNT(*) AS total FROM materiels")->fetch_assoc()["total"];

$par_categorie = $conn->query("
    SELECT c.nom AS categorie, COUNT(m.id) AS total
    FROM categories c
    LEFT JOIN materiels m ON m.categorie_id = c.id
    GROUP BY c.id
");

$par_etat = $conn->query("
    SELECT etat, COUNT(*) AS total
    FROM materiels
    GROUP BY etat
");
$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin:0; background:#f5f7fa; }
    h2 { color:#2c3e50; margin:20px 0; }
    .container { max-width:1000px; margin:auto; padding:20px; }

    .cards { display:grid; grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); gap:20px; margin-bottom:20px; }
    .card {
      background:white;
      padding:20px;
      border-radius:10px;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
    }
    .card h3 { margin:0 0 10px; color:#34495e; }
    .card p { font-size:22px; font-weight:bold; color:#27ae60; margin:0; }

    table { width:100%; border-collapse: collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08); margin-bottom:20px; }
    th, td { padding:10px; border-bottom:1px solid #ecf0f1; text-align:center; }
    th { background:#2c3e50; color:white; }
    tr:last-child td { border:none; }

    .bar { height:20px; background:#3498db; margin:5px 0; border-radius:5px; }
    .bar-red { background:#e74c3c; }
    .bar-blue { background:#2980b9; }
  </style>
</head>
<body>
<?php include "menu.php"; ?>

<div class="container">
  <h2>👋 Bienvenue, <?php echo htmlspecialchars($user["username"]); ?></h2>

  <div class="cards">
    <div class="card">
      <h3>Total des matériels</h3>
      <p><?php echo $total_materiels; ?></p>
    </div>
  </div>

  <div class="card">
    <h3>📦 Nombre de matériels par catégorie</h3>
    <table>
      <tr><th>Catégorie</th><th>Total</th></tr>
      <?php while ($row = $par_categorie->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row["categorie"]; ?></td>
        <td><?php echo $row["total"]; ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <div class="card">
    <h3>⚙️ Nombre de matériels par état</h3>
    <?php while ($row = $par_etat->fetch_assoc()): ?>
      <p><?php echo $row["etat"]; ?> (<?php echo $row["total"]; ?>)</p>
      <div class="bar 
           <?php if ($row['etat']=='HS') echo 'bar-red'; ?>
           <?php if ($row['etat']=='Répar') echo 'bar-blue'; ?>"
           style="width:<?php echo $row['total']*40; ?>px"></div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>