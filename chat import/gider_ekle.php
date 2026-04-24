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
    $aciklama         = trim($_POST["aciklama"] ?? "");
    if (empty($aciklama)) {
        $aciklama = $donem . " dönemi gider kaydı";
    }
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
            durum,
            aciklama
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $ekle->bind_param(
        "iiiisdsss",
        $site_id,
        $kategori_id,
        $gider_kalemi_id,
        $firma_id,
        $donem,
        $tutar,
        $son_odeme,
        $durum,
        $aciklama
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

            <div class="col-md-4">
    <label class="form-label">Kategori</label>

    <div class="input-group">
        <select name="kategori_id"
                id="kategori_id"
                class="form-control"
                required>
            <option value="">Seçiniz</option>

            <?php
            $katSor = $conn->prepare("
                SELECT id, kategori_adi
                FROM kategoriler
                WHERE site_id IS NULL
                   OR site_id = ?
                ORDER BY kategori_adi
            ");
            $katSor->bind_param("i", $site_id);
            $katSor->execute();
            $katRes = $katSor->get_result();

            while ($k = $katRes->fetch_assoc()):
            ?>
                <option value="<?= $k["id"] ?>">
                    <?= htmlspecialchars($k["kategori_adi"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="button"
                class="btn btn-outline-primary"
                onclick="window.open('tanimlar.php?islem=kategori_ekle&site_id=<?= $site_id ?>','_blank')">
            +
        </button>
    </div>
</div>
<div class="col-md-4">
    <label class="form-label">Gider Kalemi</label>
    <div class="input-group">
        <select name="gider_kalemi_id"
                id="gider_kalemi_id"
                class="form-control"
                required>
            <option value="">Önce kategori seçiniz</option>
        </select>

        <button type="button"
                class="btn btn-outline-primary"
                onclick="window.open('tanimlar.php?islem=gider_kalemleri&site_id=<?= $site_id ?>','_blank')">
            +
        </button>
    </div>
</div>

<div class="col-md-4">
    <label class="form-label">Firma</label>
    <div class="input-group">
        <select name="firma_id"
                id="firma_id"
                class="form-control"
                required>
            <option value="">Önce kalem seçiniz</option>
        </select>

        <button type="button"
                class="btn btn-outline-primary"
                onclick="window.open('tanimlar.php?islem=firma_tanimla&site_id=<?= $site_id ?>','_blank')">
            +
        </button>
    </div>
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
                <div class="col-md-12">
    <label>Açıklama</label>
    <textarea name="aciklama"
              class="form-control"
              rows=""
              placeholder="Örn: Nisan 2026 ortak alan temizlik gideri"></textarea>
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
const kategoriSelect = document.getElementById("kategori_id");
const kalemSelect = document.getElementById("gider_kalemi_id");
const firmaSelect = document.getElementById("firma_id");

kategoriSelect.addEventListener("change", function () {
    let kategoriId = this.value;

    kalemSelect.innerHTML = '<option>Yükleniyor...</option>';
    firmaSelect.innerHTML = '<option>Önce kalem seçiniz</option>';

    fetch("sayfalar/tanimlar/ajax_gider_kalemleri.php?kategori_id="
        + kategoriId
        + "&site_id=<?= $site_id ?>")
        .then(res => res.text())
        .then(data => {
            kalemSelect.innerHTML = data;
        });
});

kalemSelect.addEventListener("change", function () {
    let kalemId = this.value;

    firmaSelect.innerHTML = '<option>Yükleniyor...</option>';

    fetch("sayfalar/tanimlar/ajax_firmalar.php?kalem_id="
        + kalemId
        + "&site_id=<?= $site_id ?>")
        .then(res => res.text())
        .then(data => {
            firmaSelect.innerHTML = data;
        })
        .catch(() => {
            firmaSelect.innerHTML = '<option>Firmalar yüklenemedi</option>';
        });
});
</script>