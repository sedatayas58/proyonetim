<?php
session_start();
include("db.php");

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $sifre = trim($_POST["sifre"]);

    if (!empty($kullanici_adi) && !empty($sifre)) {

        $kullanici_adi = mysqli_real_escape_string($conn, $kullanici_adi);

        $sorgu = $conn->query("
            SELECT *
            FROM kullanicilar
            WHERE kullanici_adi = '$kullanici_adi'
            AND aktif = 1
            LIMIT 1
        ");

        if ($sorgu && $sorgu->num_rows > 0) {

            $kullanici = $sorgu->fetch_assoc();

            if (password_verify($sifre, $kullanici["sifre"])) {

                $_SESSION["admin_id"]  = $kullanici["id"];
                $_SESSION["admin_adi"] = $kullanici["ad_soyad"];
                $_SESSION["kullanici_adi"] = $kullanici["kullanici_adi"];
                
                $_SESSION["giris"] = true;

                header("Location: home.php");
                exit;
            } else {
                $hata = "Şifre hatalı.";
            }
        } else {
            $hata = "Kullanıcı bulunamadı.";
        }
    } else {
        $hata = "Lütfen tüm alanları doldurun.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRO Yönetim | Giriş</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background: linear-gradient(135deg, #f5f7fa, #e9eef5);
            display:flex;
            align-items:center;
            justify-content:center;
            font-family: Arial, sans-serif;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:#fff;
            border:none;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
            padding:40px;
        }

        .logo-box{
            text-align:center;
            margin-bottom:30px;
        }

        .logo-box h1{
            font-size:28px;
            font-weight:700;
            margin:0;
        }

        .logo-box span{
            color:#f39c12;
        }

        .sub-title{
            font-size:14px;
            color:#6c757d;
            margin-top:8px;
        }

        .form-control{
            height:48px;
            border-radius:12px;
            font-size:14px;
        }

        .btn-login{
            height:48px;
            border-radius:12px;
            font-weight:600;
            font-size:15px;
        }

        .footer-text{
            text-align:center;
            margin-top:20px;
            font-size:12px;
            color:#999;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="logo-box">
        <h1>PRO <span>Yönetim</span></h1>
        <div class="sub-title">Yönetim Paneli Giriş Ekranı</div>
    </div>

    <?php if(!empty($hata)){ ?>
        <div class="alert alert-danger">
            <?php echo $hata; ?>
        </div>
    <?php } ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Kullanıcı Adı</label>
            <input type="text"
                   name="kullanici_adi"
                   class="form-control"
                   placeholder="Kullanıcı adınızı giriniz"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input type="password"
                   name="sifre"
                   class="form-control"
                   placeholder="Şifrenizi giriniz"
                   required>
        </div>

        <button type="submit" class="btn btn-warning w-100 btn-login">
            Giriş Yap
        </button>
    </form>

    <div class="footer-text">
        © <?php echo date("Y"); ?> PRO Yönetim Sistemleri
    </div>
</div>

</body>
</html>