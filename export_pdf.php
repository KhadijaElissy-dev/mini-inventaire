<?php
include "db.php";

$sql = "SELECT m.reference, m.designation, c.nom AS categorie, e.nom AS emplacement, m.quantite, m.etat
        FROM materiels m
        LEFT JOIN categories c ON m.categorie_id = c.id
        LEFT JOIN emplacements e ON m.emplacement_id = e.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Export PDF</title>
  <style>
    body { font-family: Arial, sans-serif; margin:20px; }
    table { width:100%; border-collapse: collapse; margin-top:20px; }
    th, td { border:1px solid #333; padding:8px; text-align:center; }
    th { background:#2c3e50; color:white; }
  </style>
  <script>
    window.onload = function() {
      window.print(); 
      setTimeout(function() {
        window.location.href = "materiels.php"
      }, 1000); 
    }
  </script>
</head>
<body>

<h2>📄 Liste des matériels</h2>

<table>
  <tr>
    <th>Référence</th>
    <th>Désignation</th>
    <th>Catégorie</th>
    <th>Emplacement</th>
    <th>Quantité</th>
    <th>État</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['reference']; ?></td>
    <td><?php echo $row['designation']; ?></td>
    <td><?php echo $row['categorie']; ?></td>
    <td><?php echo $row['emplacement']; ?></td>
    <td><?php echo $row['quantite']; ?></td>
    <td><?php echo $row['etat']; ?></td>
  </tr>
  <?php endwhile; ?>
</table>

</body>
</html>