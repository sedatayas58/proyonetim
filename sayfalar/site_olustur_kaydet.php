<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["kaydet"])) {

    $site_adi = trim($_POST["site_adi"]);
    $adres    = trim($_POST["adres"]);

    if ($site_adi != "") {

        $stmt = $conn->prepare("
            INSERT INTO siteler
            (
                site_adi,
                adres,
                aktif
            )
            VALUES
            (
                ?, ?, 1
            )
        ");

        $stmt->bind_param("ss", $site_adi, $adres);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>
                    Site başarıyla oluşturuldu.
                  </div>";
        } else {
            echo "<div class='alert alert-danger'>
                    Hata: ".$conn->error."
                  </div>";
        }
    }
}
?>