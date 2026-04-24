<?php
include("../db.php");

$site_id = (int)($_GET['site_id'] ?? 0);
$blok = $_GET['blok'] ?? '';

$sql = "
    SELECT id, daire_no
    FROM daireler
    WHERE site_id = $site_id
      AND blok = '$blok'
    ORDER BY CAST(daire_no AS UNSIGNED) ASC
";

$result = mysqli_query($conn, $sql);

$liste = [];

while ($row = mysqli_fetch_assoc($result)) {
    $liste[] = $row;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($liste, JSON_UNESCAPED_UNICODE);
exit;
?>