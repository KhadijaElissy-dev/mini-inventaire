// ------------------ export_csv.php ------------------
<?php
session_start();
include "db.php";
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit(); }

// ==== mêmes filtres que materiels.php ====
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';
$filter_emplacement = isset($_GET['emplacement']) ? $_GET['emplacement'] : '';
$filter_etat = isset($_GET['etat']) ? $_GET['etat'] : '';

$where = [];
if ($search !== '') $where[] = "(m.reference LIKE '%".$conn->real_escape_string($search)."%' OR m.designation LIKE '%".$conn->real_escape_string($search)."%')";
if ($filter_categorie !== '') $where[] = "c.id = ".(int)$filter_categorie;
if ($filter_emplacement !== '') $where[] = "e.id = ".(int)$filter_emplacement;
if ($filter_etat !== '') $where[] = "m.etat = '".$conn->real_escape_string($filter_etat)."'";
$where_sql = count($where) ? 'WHERE '.implode(' AND ',$where) : '';

$sql = "SELECT m.reference, m.designation, c.nom AS categorie, e.nom AS emplacement, m.quantite, m.etat
        FROM materiels m
        LEFT JOIN categories c ON m.categorie_id = c.id
        LEFT JOIN emplacements e ON m.emplacement_id = e.id
        $where_sql";
$result = $conn->query($sql);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=materiels_export.csv');

$output = fopen('php://output', 'w');

// Entêtes CSV
fputcsv($output, ['Référence','Désignation','Catégorie','Emplacement','Quantité','État']);

// Boucle sur les données
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['reference'],
        $row['designation'],
        $row['categorie'],
        $row['emplacement'],
        $row['quantite'],
        $row['etat']
    ]);
}

fclose($output);
exit();