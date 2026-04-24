<?php
// $conn üst sayfadan include ile geliyor

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Geçersiz kayıt ID");
}

$sql = "SELECT * FROM banka_hareketleri WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Sorgu hatası: " . mysqli_error($conn));
}

$hareket = mysqli_fetch_assoc($result);

if (!$hareket) {
    die("Kayıt bulunamadı");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Banka Hareket Detayı</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .kart{
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
            max-width: 900px;
        }

        .satir{
            margin-bottom: 12px;
        }

        .etiket{
            font-weight: bold;
            display: inline-block;
            width: 180px;
        }

        .butonlar a{
            display: inline-block;
            margin-right: 10px;
            margin-top: 15px;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-decoration: none;
        }

        .aciklama{
            padding: 10px;
            border: 1px solid #eee;
            background: #fafafa;
            margin-top: 8px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<h2>Banka Hareket Detayı</h2>

<div class="kart">

    <div class="satir">
        <span class="etiket">İşlem No:</span>
        <?= htmlspecialchars($hareket['islem_no']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Hareket Tarihi:</span>
        <?= htmlspecialchars($hareket['hareket_tarihi']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Referans No:</span>
        <?= htmlspecialchars($hareket['referans_no']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Tutar:</span>
        <?= number_format($hareket['tutar'], 2, ',', '.'); ?> ₺
    </div>

    <div class="satir">
        <span class="etiket">Durum:</span>
        <?= htmlspecialchars($hareket['durum']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Ödeme Tipi:</span>
        <?= htmlspecialchars($hareket['odeme_tipi']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Tespit Edilen Daireler:</span>
        <?= htmlspecialchars($hareket['tespit_edilen_daireler']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Eşleşme Güveni:</span>
        %<?= htmlspecialchars($hareket['eslesme_guveni']); ?>
    </div>

    <div class="satir">
        <span class="etiket">Açıklama:</span>
        <div class="aciklama">
            <?= nl2br(htmlspecialchars($hareket['aciklama'])); ?>
        </div>
    </div>

    <div class="butonlar">
        <a href="otomatik_eslestir.php?id=<?= $hareket['id']; ?>">Otomatik Eşleştir</a>
        <a href="manuel_eslestir.php?id=<?= $hareket['id']; ?>">Manuel Daire Seç</a>
        <a href="toplu_dagit.php?id=<?= $hareket['id']; ?>">Toplu Dağıt</a>
        <a href="fazla_odeme.php?id=<?= $hareket['id']; ?>">Fazla Ödeme</a>
    </div>

</div>

</body>
</html>