<?php
include("../db.php");

$daire_id = (int)($_GET['daire_id'] ?? 0);

$sql = "
    SELECT id, ad_soyad
    FROM uyeler
    WHERE daire_id = $daire_id
";

$result = mysqli_query($conn, $sql);

$liste = [];

while($row = mysqli_fetch_assoc($result)){
    $liste[] = $row;
}

header('Content-Type: application/json');
echo json_encode($liste);
?>