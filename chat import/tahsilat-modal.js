let gelenTutar = 0;
let aktifHareketId = 0;


/* MODAL AÇ */
function modalAc(tutar, hareketId, tarih = '', aciklama = '') {

    gelenTutar = parseFloat(tutar) || 0;
    aktifHareketId = hareketId || 0;

    const modalEl = document.getElementById('artiModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    document.getElementById('dagitimAlanlari').innerHTML = '';

    document.getElementById('gelenTutar').innerText =
        gelenTutar.toFixed(2) + ' TL';

    document.getElementById('dagitilanTutar').innerText = '0 TL';
    document.getElementById('kalanTutar').innerText =
        gelenTutar.toFixed(2) + ' TL';

    if (document.getElementById('modalTarih')) {
        document.getElementById('modalTarih').innerText = tarih;
    }

    if (document.getElementById('modalAciklama')) {
        document.getElementById('modalAciklama').innerText = aciklama;
    }
    const virmanTutarInput = document.getElementById('virmanTutar');

    if (virmanTutarInput) {
        virmanTutarInput.value = gelenTutar.toFixed(2);
    }
    uyeleriGetir();
    kasalariGetir();
    setTimeout(() => {
        const $uye = $('#uyeHizliSec');
    
        // tekrar init olmasın
        if ($uye.hasClass('select2-hidden-accessible')) {
            $uye.select2('destroy');
        }
    
        $uye.select2({
            dropdownParent: $('#artiModal'),
            width: '100%',
            placeholder: 'Üye ara...',
            allowClear: true
        });
    }, 200);
    // sadece boşsa ekle
    if (
        document.querySelectorAll('#dagitimAlanlari .dagitim-satiri').length === 0
    ) {
        satirEkle();
    }
}

/* MODAL KAPAT */
function modalKapat() {
    document.getElementById('artiModal').style.display = 'none';
}

/* YENİ SATIR EKLE */
function satirEkle() {

    let html = `
        <div class="dagitim-satiri">

            <select class="blok-select" onchange="daireleriGetir(this)">
                <option value="">Blok Seç</option>
            </select>

            <select class="daire-select" onchange="kisileriGetir(this)">
                <option value="">Daire Seç</option>
            </select>

            <select class="kisi-select" onchange="bakiyeVeBorclariGetir(this)">
                <option value="">Kişi Seç</option>
            </select>

            <input type="text"
                   class="bakiye-input"
                   disabled
                   placeholder="Toplam Borç">

            <select class="borc-select">
                <option value="">Borç Seç</option>
            </select>

            <input type="number"
                   class="tutar-input"
                   placeholder="Tutar"
                   oninput="toplamHesapla()">

            <button type="button" onclick="satirEkle()">+</button>

        </div>
    `;

    document.getElementById('dagitimAlanlari')
        .insertAdjacentHTML('beforeend', html);

    let satirlar = document.querySelectorAll('.dagitim-satiri');
    let yeniSatir = satirlar[satirlar.length - 1];

    let blokSelect = yeniSatir.querySelector('.blok-select');

    bloklariGetir(blokSelect);
    satirSelectleriniYenile(yeniSatir)
}

/* TOPLAM HESAP */
function toplamHesapla() {

    let toplam = 0;

    document.querySelectorAll('.tutar-input').forEach(input => {
        toplam += parseFloat(input.value) || 0;
    });

    let kalan = gelenTutar - toplam;

    document.getElementById('dagitilanTutar').innerText =
        toplam.toFixed(2) + ' TL';

    document.getElementById('kalanTutar').innerText =
        kalan.toFixed(2) + ' TL';
}

/* BLOKLARI GETİR */
function bloklariGetir(select) {

    let siteId = document.getElementById('siteId').value;

    fetch('/pro/admins/chat/ajax/get_bloklar.php?site_id=' + siteId)
        .then(response => response.json())
        .then(data => {

            select.innerHTML = '<option value="">Blok Seç</option>';

            data.forEach(item => {
                select.innerHTML += `
                    <option value="${item.blok}">
                        ${item.blok}
                    </option>
                `;
            });
        });
}

/* DAİRELERİ GETİR */

function daireleriGetir(select){
    let blok = select.value;
    let siteId = document.getElementById('siteId').value;

    let satir = select.closest('.dagitim-satiri');
    let daireSelect = satir.querySelector('.daire-select');

    daireSelect.innerHTML = '<option value="">Yükleniyor...</option>';

    return fetch(
        'ajax/get_daireler.php?site_id=' +
        encodeURIComponent(siteId) +
        '&blok=' +
        encodeURIComponent(blok)
    )
    .then(response => response.json())
    .then(data => {
        console.log("DAİRELER =", data);

        daireSelect.innerHTML = '<option value="">Daire Seç</option>';

        data.forEach(item => {
            daireSelect.innerHTML += `
                <option value="${item.id}">
                    ${item.daire_no}
                </option>
            `;
        });

        return data;
    })
    .catch(err => {
        console.log("DAİRE HATA =", err);
    });
}


/* KİŞİLERİ GETİR */
function kisileriGetir(select){
    let daireId = select.value;
    let satir = select.closest('.dagitim-satiri');
    let kisiSelect = satir.querySelector('.kisi-select');

    kisiSelect.innerHTML = '<option>Yükleniyor...</option>';

    return fetch('ajax/get_kisiler.php?daire_id=' + daireId)
        .then(response => response.json())
        .then(data => {
            kisiSelect.innerHTML = '<option value="">Kişi Seç</option>';

            data.forEach(item => {
                kisiSelect.innerHTML += `
                    <option value="${item.id}">
                        ${item.ad_soyad}
                    </option>
                `;
            });

            return data;
        });
}

/* BAKİYE + BORÇLAR */
function bakiyeVeBorclariGetir(select) {

let uyeId = select.value;
let satir = select.closest('.dagitim-satiri');

let bakiyeInput = satir.querySelector('.bakiye-input');
let borcSelect = satir.querySelector('.borc-select');
let tutarInput = satir.querySelector('.tutar-input');

/* TOPLAM BAKİYE */
fetch('/pro/admins/chat/ajax/get_bakiye.php?uye_id=' + uyeId)
    .then(response => response.json())
    .then(data => {
        bakiyeInput.value = (data.bakiye || 0) + ' TL';
    });

/* BORÇLAR */
fetch('/pro/admins/chat/ajax/get_borclar.php?uye_id=' + uyeId)
    .then(response => response.json())
    .then(data => {

        console.log("BORÇ JSON =", data);

        borcSelect.innerHTML = '<option value="">Borç Seç</option>';

        data.forEach(item => {
    borcSelect.innerHTML += `
        <option value="${item.id}" data-tutar="${item.borc_tutari}">
            ${item.borc_turu} - ${item.donem}
            (${item.borc_tutari} TL)
        </option>
    `;
});

        /* BORÇ SEÇİLİNCE TUTARI INPUT'A YAZ */
        borcSelect.onchange = function () {
            let secilen = this.options[this.selectedIndex];
            let tutar = secilen.getAttribute('data-tutar') || '';

            tutarInput.value = tutar;

            toplamHesapla();
        };
    })
    .catch(err => {
        console.log("BORÇ HATA =", err);

        borcSelect.innerHTML =
            '<option value="">Borç bulunamadı</option>';
    });
}
//243.satır burasi // 
function tahsilatiKaydet() {

    let satirlar = [];
    let toplam = 0;

    document.querySelectorAll('.dagitim-satiri').forEach(satir => {

        let blok = satir.querySelector('.blok-select')?.value || '';
        let daire = satir.querySelector('.daire-select')?.value || '';
        let uye = satir.querySelector('.kisi-select')?.value || '';
        let borc = satir.querySelector('.borc-select')?.value || '';
        let tutar = parseFloat(
            satir.querySelector('.tutar-input')?.value
        ) || 0;

        if (uye && tutar > 0) {
            satirlar.push({
                blok: blok,
                daire_id: daire,
                uye_id: uye,
                borc_id: borc,
                tutar: tutar
            });

            toplam += tutar;
        }
    });

    let kalan = gelenTutar - toplam;

    let postData = {
        hareket_id: aktifHareketId,
        gelen_tutar: gelenTutar,
        dagitimlar: satirlar,
        kalan_tutar: kalan
    };

    fetch('/pro/admins/chat/ajax/kaydet_tahsilat.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(postData)
    })
    .then(res => res.json())
    .then(data => {

        console.log("KAYIT =", data);

        if (data.success) {
            alert('Tahsilat başarıyla kaydedildi');
            modalKapat();
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(err => {
        console.log(err);
        alert('Kayıt sırasında hata oluştu');
    });
}
function uyeleriGetir() {
    const siteEl = document.getElementById('siteId');

    if (!siteEl) {
        console.error("siteId bulunamadı");
        return;
    }

    let siteId = siteEl.value;

    fetch('ajax/get_uyeler.php?site_id=' + siteId)
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('uyeHizliSec');

            if (!select) return;

            select.innerHTML = '<option value="">Üye Seç</option>';

            data.forEach(item => {
                select.innerHTML += `
                    <option value="${item.id}"
                            data-blok="${item.blok}"
                            data-daire="${item.daire_id}">
                        ${item.ad_soyad} - ${item.blok} / ${item.daire_no}
                    </option>
                `;
            });
        });
}
async function uyeSecildi(select) {
    let secilen = select.options[select.selectedIndex];

    let blok = secilen.getAttribute('data-blok');
    let daireId = secilen.getAttribute('data-daire');
    let uyeId = select.value;

    let satir = document.querySelector('.dagitim-satiri');

    if (!satir) {
        satirEkle();
        await new Promise(resolve => setTimeout(resolve, 200));
        satir = document.querySelector('.dagitim-satiri');
    }

    let blokSelect = satir.querySelector('.blok-select');
    let daireSelect = satir.querySelector('.daire-select');
    let kisiSelect = satir.querySelector('.kisi-select');

    // BLOK
    blokSelect.value = blok;

    // DAİRELER
    await daireleriGetir(blokSelect);

    daireSelect.value = daireId;

    // biraz bekle
    await new Promise(resolve => setTimeout(resolve, 150));

    // KİŞİLER
    await kisileriGetir(daireSelect);

    // tekrar set et
    kisiSelect.value = uyeId;

    // biraz bekle
    await new Promise(resolve => setTimeout(resolve, 150));

    // BAKİYE + BORÇ
    bakiyeVeBorclariGetir(kisiSelect);
}

function kasalariGetir() {
    let siteId = document.getElementById('siteId').value;

    fetch(
        'ajax/get_kasalar.php?site_id=' + siteId +
        '&haric_kasa_id=' + aktifKasaId
    )

        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('virmanHedefKasa');

            if (!select) return;

            select.innerHTML = '<option value="">Kasa Seç</option>';

            data.forEach(item => {
                select.innerHTML += `
                    <option value="${item.id}">
                        ${item.hesap_adi}
                    </option>
                `;
            });
        })
        .catch(err => console.log('KASA HATA', err));
}
function satirSelectleriniYenile(satir) {
    $(satir).find('.blok-select').select2({
        dropdownParent: $('#artiModal'),
        width: '100%',
        placeholder: 'Blok Seç'
    });

    $(satir).find('.daire-select').select2({
        dropdownParent: $('#artiModal'),
        width: '100%',
        placeholder: 'Daire Seç'
    });

    $(satir).find('.kisi-select').select2({
        dropdownParent: $('#artiModal'),
        width: '100%',
        placeholder: 'Kişi Seç'
    });

    $(satir).find('.borc-select').select2({
        dropdownParent: $('#artiModal'),
        width: '100%',
        placeholder: 'Borç Seç'
    });
}