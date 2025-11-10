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

// Recherche par nom
$search = $_GET['search'] ?? '';
$where = $search ? "WHERE nom LIKE '%".$conn->real_escape_string($search)."%'" : "";

// Compter total emplacements
$total = $conn->query("SELECT COUNT(*) AS total FROM emplacements $where")->fetch_assoc()["total"];
$total_pages = ceil($total / $limit);

// Récupération
$sql = "SELECT * FROM emplacements $where LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des emplacements</title>
  <style>
    body { font-family: "Segoe UI", sans-serif; margin:0; background:#f5f7fa; }
    .container { max-width:1100px; margin:auto; padding:20px; }
    h2 { color:#2c3e50; margin:20px 0; }

    a.btn, button { padding:8px 14px; border-radius:6px; text-decoration:none; margin:4px; font-size:14px; display:inline-block; cursor:pointer; }
    .add { background:#27ae60; color:white; }
    .edit { background:#2980b9; color:white; }
    .delete { background:#c0392b; color:white; }

    table { width:100%; border-collapse: collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08); margin-top:15px; }
    th, td { padding:12px; border-bottom:1px solid #ecf0f1; text-align:center; font-size:14px; }
    th { background:#2c3e50; color:white; }
    tr:last-child td { border:none; }

    .pagination { margin:20px 0; text-align:center; }
    .pagination a { margin:0 4px; padding:6px 10px; border-radius:5px; background:#ecf0f1; text-decoration:none; color:#2c3e50; font-weight:600; }
    .pagination a.active { background:#2c3e50; color:white; }

    form.filters { margin-bottom:15px; }
    form.filters input { padding:6px 10px; margin-right:6px; border-radius:5px; border:1px solid #ccc; }
  </style>
</head>
<body>
<?php include "menu.php"; ?>

<div class="container">
  <h2>📍 Gestion des emplacements</h2>

  <?php if($role=='admin' || $role=='user'): ?>
    <a href="ajouter_emplacement.php" class="btn add">+ Ajouter un Emplacement</a>
  <?php endif; ?>

  <!-- Recherche -->
  <form method="GET" class="filters">
    <input type="text" name="search" placeholder="Recherche..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Rechercher</button>
  </form>

  <table>
    <tr>
      <th>Nom</th>
      <?php if($role=='admin'): ?><th>Actions</th><?php endif; ?>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($row['nom']); ?></td>
      <?php if($role=='admin'): ?>
      <td>
        <a href="modifier_emplacement.php?id=<?php echo $row['id']; ?>" class="btn edit">Modifier</a>
        <a href="supprimer_emplacement.php?id=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Supprimer cet emplacement ?');">Supprimer</a>
      </td>
      <?php endif; ?>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- Pagination -->
  <div class="pagination">
    <?php for($i=1; $i<=$total_pages; $i++): ?>
      <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php if($i==$page) echo 'active'; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>
</div>

</body>
</html>