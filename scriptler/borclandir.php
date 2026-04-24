<script>
console.log("BORCLANDIR JS YÜKLENDİ");
</script>

<script>
window.addEventListener("load", function(){
    kategoriYukle();
});

function kategoriYukle(){

    fetch("/pro/admins/ajax/kategori_getir.php?siteid=<?= $istekcari ?>")
        .then(response => response.text())
        .then(html => {
            document.getElementById("kategori_id").innerHTML = html;
        });
}

function giderGetir(kategoriId){

console.log("Kategori seçildi:", kategoriId);

const giderSelect = document.getElementById("gider_id");
const firmaSelect = document.getElementById("firma_id");

giderSelect.innerHTML =
    '<option value="">Yükleniyor...</option>';

firmaSelect.innerHTML =
    '<option value="">Önce gider seçiniz</option>';

fetch("/pro/admins/ajax/gider_tanim_getir.php?kategori_id=" + kategoriId + "&siteid=<?= $istekcari ?>")
    .then(response => response.text())
    .then(html => {
        console.log("Gider ajax cevabı:", html);
        giderSelect.innerHTML = html;
    })
    .catch(error => {
        console.log("Gider yükleme hatası:", error);
    });
}

function firmaGetir(giderId){

    const firmaSelect = document.getElementById("firma_id");

    firmaSelect.innerHTML =
        '<option value="">Yükleniyor...</option>';

    fetch("/pro/admins/ajax/gider_firma_getir.php?gider_id=" + giderId + "&siteid=<?= $istekcari ?>")
        .then(response => response.text())
        .then(html => {
            firmaSelect.innerHTML = html;
        });
}
</script>