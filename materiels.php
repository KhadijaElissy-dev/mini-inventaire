<?php
session_start();
include "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["user"];
$role = $user['role'];

// Pagination
$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Récupérer catégories et emplacements pour les filtres
$categories = $conn->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);
$emplacements = $conn->query("SELECT * FROM emplacements")->fetch_all(MYSQLI_ASSOC);

// Filtres et recherche
$search = $_GET['search'] ?? '';
$cat_filter = $_GET['categorie'] ?? '';
$emplacement_filter = $_GET['emplacement'] ?? '';
$etat_filter = $_GET['etat'] ?? '';

$where = [];

if($search) $where[] = "(m.reference LIKE '%".$conn->real_escape_string($search)."%' OR m.designation LIKE '%".$conn->real_escape_string($search)."%')";
if($cat_filter) $where[] = "m.categorie_id = ".(int)$cat_filter;
if($emplacement_filter) $where[] = "m.emplacement_id = ".(int)$emplacement_filter;
if($etat_filter) $where[] = "m.etat = '".$conn->real_escape_string($etat_filter)."'";

$where_sql = $where ? "WHERE ".implode(" AND ", $where) : "";

// Compter total matériels
$total = $conn->query("SELECT COUNT(*) AS total FROM materiels m LEFT JOIN categories c ON m.categorie_id=c.id LEFT JOIN emplacements e ON m.emplacement_id=e.id $where_sql")->fetch_assoc()["total"];
$total_pages = ceil($total / $limit);

// Récupération
$sql = "SELECT m.*, c.nom AS categorie, e.nom AS emplacement
        FROM materiels m
        LEFT JOIN categories c ON m.categorie_id=c.id
        LEFT JOIN emplacements e ON m.emplacement_id=e.id
        $where_sql
        LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des matériels</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin:0; background:#f5f7fa; }
    .container { max-width:1100px; margin:auto; padding:20px; }
    h2 { color:#2c3e50; margin:20px 0; }

    a.btn, button { padding:8px 14px; border-radius:6px; text-decoration:none; margin:4px; font-size:14px; display:inline-block; cursor:pointer; }
    .add { background:#27ae60; color:white; }
    .edit { background:#2980b9; color:white; }
    .delete { background:#c0392b; color:white; }
    .export { background:#8e44ad; color:white; }

    table { width:100%; border-collapse: collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08); margin-top:15px; }
    th, td { padding:12px; border-bottom:1px solid #ecf0f1; text-align:center; font-size:14px; }
    th { background:#2c3e50; color:white; }
    tr:last-child td { border:none; }

    .pagination { margin:20px 0; text-align:center; }
    .pagination a { margin:0 4px; padding:6px 10px; border-radius:5px; background:#ecf0f1; text-decoration:none; color:#2c3e50; font-weight:600; }
    .pagination a.active { background:#2c3e50; color:white; }

    form.filters { margin-bottom:15px; }
    form.filters select, form.filters input { padding:6px 10px; margin-right:6px; border-radius:5px; border:1px solid #ccc; }
  </style>
</head>
<body>
<?php include "menu.php"; ?>

<div class="container">
  <h2>📦 Gestion des matériels</h2>

  <a href="ajouter_materiel.php" class="btn add">+ Ajouter un Matériel</a>
  <a href="export_csv.php" class="btn export">📤 Export CSV</a>
  <a href="export_pdf.php" class="btn export">📄 Export PDF</a>

  <!-- Filtres -->
  <form method="GET" class="filters">
    <input type="text" name="search" placeholder="Recherche..." value="<?php echo htmlspecialchars($search); ?>">
    <select name="categorie">
      <option value="">Toutes catégories</option>
      <?php foreach($categories as $c): ?>
        <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$cat_filter) echo 'selected'; ?>><?php echo htmlspecialchars($c['nom']); ?></option>
      <?php endforeach; ?>
    </select>
    <select name="emplacement">
      <option value="">Tous emplacements</option>
      <?php foreach($emplacements as $e): ?>
        <option value="<?php echo $e['id']; ?>" <?php if($e['id']==$emplacement_filter) echo 'selected'; ?>><?php echo htmlspecialchars($e['nom']); ?></option>
      <?php endforeach; ?>
    </select>
    <select name="etat">
      <option value="">Tous états</option>
      <option value="OK" <?php if($etat_filter=='OK') echo 'selected'; ?>>OK</option>
      <option value="HS" <?php if($etat_filter=='HS') echo 'selected'; ?>>HS</option>
      <option value="Répar" <?php if($etat_filter=='Répar') echo 'selected'; ?>>Répar</option>
    </select>
    <button type="submit">Filtrer</button>
  </form>

  <table>
    <tr>
      <th>Référence</th>
      <th>Désignation</th>
      <th>Catégorie</th>
      <th>Emplacement</th>
      <th>Quantité</th>
      <th>État</th>
      <?php if($role=='admin'): ?><th>Actions</th><?php endif; ?>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row["reference"]); ?></td>
      <td><?php echo htmlspecialchars($row["designation"]); ?></td>
      <td><?php echo htmlspecialchars($row["categorie"]); ?></td>
      <td><?php echo htmlspecialchars($row["emplacement"]); ?></td>
      <td><?php echo htmlspecialchars($row["quantite"]); ?></td>
      <td><?php echo htmlspecialchars($row["etat"]); ?></td>
      <?php if($role=='admin'): ?>
      <td>
        <a href="modifier_materiel.php?id=<?php echo $row['id']; ?>" class="btn edit">Modifier</a>
        <a href="supprimer_materiel.php?id=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Supprimer ce matériel ?');">Supprimer</a>
      </td>
      <?php endif; ?>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- PAGINATION -->
  <div class="pagination">
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
      <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&categorie=<?php echo $cat_filter; ?>&emplacement=<?php echo $emplacement_filter; ?>&etat=<?php echo $etat_filter; ?>" class="<?php if ($i == $page) echo 'active'; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>
</div>

</body>
</html>