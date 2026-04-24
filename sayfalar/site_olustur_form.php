<div class="card shadow-sm">
    <div class="card-header">
        <b>Yeni Site Oluştur</b>
    </div>

    <div class="card-body">
        <form method="post">

            <div class="mb-3">
                <label>Site Adı</label>
                <input type="text"
                       name="site_adi"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Adres</label>
                <textarea name="adres"
                          class="form-control"
                          rows="3"></textarea>
            </div>

            <button type="submit"
                    name="kaydet"
                    class="btn btn-success">
                Kaydet
            </button>

        </form>
    </div>
</div>