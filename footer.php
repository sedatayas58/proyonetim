</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="ekler/js/telefon_format.js"></script>
<script src="ekler/js/tc_kimlik_format.js"></script>
<script src="ekler/js/uye_hizli_ekle.js"></script>
<script>
function toggleMenu(menuId) {
    document.getElementById(menuId).classList.toggle("show");
}
</script>
<script>
document.getElementById("kategori_id").addEventListener("change", function () {
    let kategoriId = this.value;
    let kalemSelect = document.getElementById("gider_kalemi_id");

    kalemSelect.innerHTML = '<option>Yükleniyor...</option>';

    fetch("sayfalar/tanimlar/ajax_gider_kalemleri.php?kategori_id=" 
        + kategoriId 
        + "&site_id=<?= $site_id ?>")
        .then(response => response.text())
        .then(data => {
            kalemSelect.innerHTML = data;
        })
        .catch(() => {
            kalemSelect.innerHTML = '<option>Kalemler yüklenemedi</option>';
        });
});
</script>

</body>
</html>
