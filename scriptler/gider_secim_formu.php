<script>
document.addEventListener("DOMContentLoaded", function(){
    console.log("Gider seçim formu yüklendi");
    kategoriYukle();
});

function kategoriYukle(){
    fetch("/pro/admins/ajax/kategori_getir.php?siteid=<?= $istekcari ?>")
        .then(r => r.text())
        .then(html => {
            console.log("Kategoriler:", html);
            document.getElementById("kategori_id").innerHTML = html;
        });
}

function giderGetir(kategoriId){

    console.log("Kategori seçildi:", kategoriId);

    fetch("/pro/admins/ajax/gider_tanim_getir.php?kategori_id=" + kategoriId + "&siteid=<?= $istekcari ?>")
        .then(r => r.text())
        .then(html => {
            console.log("Giderler:", html);
            document.getElementById("gider_id").innerHTML = html;

            document.getElementById("firma_id").innerHTML =
                '<option value="">Önce gider seçiniz</option>';
        });
}

function firmaGetir(giderId){

    console.log("Gider seçildi:", giderId);

    fetch("/pro/admins/ajax/gider_firma_getir.php?gider_id=" + giderId + "&siteid=<?= $istekcari ?>")
        .then(r => r.text())
        .then(html => {
            console.log("Firmalar:", html);
            document.getElementById("firma_id").innerHTML = html;
        });
}
</script>