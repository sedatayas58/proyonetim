<?php
include ("header.php"); 
$liste = $conn->prepare("
    SELECT 
        l.*,
        k.ad_soyad
    FROM sistem_loglari l
    LEFT JOIN kullanicilar k 
        ON k.id = l.kullanici_id
    ORDER BY l.created_at DESC
    LIMIT 200
");

$liste->execute();
$res = $liste->get_result();
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-semibold">
        Sistem Logları
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover table-sm align-middle">
            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>Kullanıcı</th>
                    <th>İşlem No</th>
                    <th>Tablo</th>
                    <th>Kayıt ID</th>
                    <th>İşlem</th>
                    <th>Açıklama</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row["created_at"]) ?></td>
                    <td><?= htmlspecialchars($row["ad_soyad"] ?? "-") ?></td>
                    <td><?= htmlspecialchars($row["islem_no"]) ?></td>
                    <td><?= htmlspecialchars($row["tablo_adi"]) ?></td>
                    <td><?= htmlspecialchars($row["kayit_id"] ?? "-") ?></td>
                    <td>
                        <?php
                        $badge = "secondary";

                        if ($row["islem_tipi"] == "EKLE") $badge = "success";
                        if ($row["islem_tipi"] == "GUNCELLE") $badge = "warning";
                        if ($row["islem_tipi"] == "SIL") $badge = "danger";
                        ?>
                        <span class="badge bg-<?= $badge ?>">
                            <?= htmlspecialchars($row["islem_tipi"]) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row["aciklama"]) ?></td>
                    <td><?= htmlspecialchars($row["ip_adresi"]) ?></td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>

    </div>
</div>
<?php include("footer.php");