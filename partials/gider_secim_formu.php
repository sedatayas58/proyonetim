<div class="row g-3">

    <div class="col-md-4">
        <label>Kategori</label>
        <select
            name="kategori_id"
            id="kategori_id"
            class="form-select"
            onchange="giderGetir(this.value)"
            required>
            <option value="">Seçiniz</option>
        </select>
    </div>

    <div class="col-md-4">
        <label>Gider Tanımı</label>
        <select
            name="gider_tanim_id"
            id="gider_id"
            class="form-select"
            onchange="firmaGetir(this.value)"
            required>
            <option value="">Önce kategori seçiniz</option>
        </select>
    </div>

    <div class="col-md-4">
        <label>Firma</label>
        <select
            name="firma_id"
            id="firma_id"
            class="form-select"
            required>
            <option value="">Önce gider seçiniz</option>
        </select>
    </div>

</div>