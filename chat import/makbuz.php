<?php
session_start();
require_once("../../db.php");

$site_id = (int)($_GET["site_id"] ?? 0);
$kategori_id = (int)($_GET["kategori_id"] ?? 0);

$kalemSor = $conn->prepare("
    SELECT id, kalem_adi
    FROM gider_kalemleri
    WHERE kategori_id = ?
      AND (site_id IS NULL OR site_id = ?)
      AND aktif = 1
    ORDER BY kalem_adi ASC
");

$kalemSor->bind_param("ii", $kategori_id, $site_id);
$kalemSor->execute();
$res = $kalemSor->get_result();

echo '<option value="">Gider kalemi seçiniz</option>';

while ($row = $res->fetch_assoc()) {
    echo '<option value="'.$row["id"].'">'
        . htmlspecialchars($row["kalem_adi"])
        . '</option>';
}
exit;