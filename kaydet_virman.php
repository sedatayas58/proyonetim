<?php
$site_id = (int)($_GET["site_id"] ?? $_SESSION["site_id"] ?? 0);

if ($site_id <= 0) {
    echo '<div class="alert alert-danger">Lütfen önce site seçiniz.</div>';
    return;
}

/*
|--------------------------------------------------------------------------
| KAYDET
|--------------------------------------------------------------------------
*/
if (isset($_POST["gider_kaydet"])) {

    $kategori_id      = (int)$_POST["kategori_id"];
    $gider_kalemi_id  = (int)$_POST["gider_kalemi_id"];
    $firma_id         = (int)$_POST["firma_id"];
    $donem            = $_POST["donem"];
    $tutar            = str_replace(",", ".", $_POST["tutar"]);
    $son_odeme        = $_POST["son_odeme_tarihi"];
    $durum            = $_POST["durum"];

    $ekle = $conn->prepare("
        INSERT INTO giderler
        (
            site_id,
            kategori_id,
            gider_kalemi_id,
            firma_id,
            donem,
            tutar,
            son_odeme_tarihi,
            durum
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $ekle->bind_param(
        "iiiisdss",
        $site_id,
        $kategori_id,
        $gider_kalemi_id,
        $firma_id,
        $donem,
        $tutar,
        $son_odeme,
        $durum
    );

    $ekle->execute();

    echo '<div class="alert alert-success">Gider kaydı oluşturuldu.</div>';
}
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-semibold">
        Firma Alacaklandırma / Gider Girişi
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-3">
                    <label>Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <option value="">Seçiniz</option>
                        <?php
                        $kat = $conn->prepare("
                            SELECT *
                            FROM kategoriler
                            WHERE site_id IS NULL OR site_id = ?
                            ORDER BY kategori_adi
                        ");
                        $kat->bind_param("i", $site_id);
                        $kat->execute();
                        $katRes = $kat->get_result();

                        while($k = $katRes->fetch_assoc()):
                        ?>
                            <option value="<?= $k["id"] ?>">
                                <?= htmlspecialchars($k["kategori_adi"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Gider Kalemi</label>
                    <select name="gider_kalemi_id" id="gider_kalemi_id" class="form-control" required>
                        <option value="">Önce kategori seçiniz</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Firma</label>
                    <select name="firma_id" id="firma_id" class="form-control" required>
                        <option value="">Önce kalem seçiniz</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Dönem</label>
                    <input type="month" name="donem" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Tutar</label>
                    <input type="text" name="tutar" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Son Ödeme Tarihi</label>
                    <input type="date" name="son_odeme_tarihi" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Durum</label>
                    <select name="durum" class="form-control">
                        <option value="odenecek">Ödenecek</option>
                        <option value="odendi">Ödendi</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-success w-100" name="gider_kaydet">
                        Kaydet
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

<script>
document.getElementById("kategori_id").addEventListener("change", function () {
    let kategoriId = this.value;

    fetch("sayfalar/tanimlar/ajax_gider_kalemleri.php?kategori_id=" 
        + kategoriId + "&site_id=<?= $site_id ?>")
        .then(res => res.text())
        .then(data => {
            document.getElementById("gider_kalemi_id").innerHTML = data;
        });
});

document.getElementById("gider_kalemi_id").addEventListener("change", function () {
    let kalemId = this.value;

    fetch("sayfalar/tanimlar/ajax_firmalar.php?kalem_id=" 
        + kalemId + "&site_id=<?= $site_id ?>")
        .then(res => res.text())
        .then(data => {
            document.getElementById("firma_id").innerHTML = data;
        });
});
</script>