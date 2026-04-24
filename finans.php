<?php
include("header.php");

$islem = $_GET["islem"] ?? "uyelistesi";

if (($_SESSION["rol"] ?? "") !== "admin") {
    exit("Yetkisiz erişim");
}
switch ($islem) {

    case "toplu_borclandirma":
        include("sayfalar/finans/toplu_borclandirma.php");
        break;
        case "toplu_borc_detay":
            include("sayfalar/finans/toplu_borc_detay.php");
            break;
            case "dogalgaz_excel_import":
                include("sayfalar/finans/dogalgaz_excel_import.php");
                break;
                case "banka_import":
                    include("sayfalar/import/banka_import.php");
                    break;
                    case "banka_import_listesi":
                        include("sayfalar/import/banka_import_listesi.php");
                        break;
                        case "banka_detay":
                            include("sayfalar/import/banka_detay.php");
                            break;
                case "firma_listesi":
                    include("sayfalar/finans/firma_listesi.php");
                    break;
                    case "firma_ekstre":
                        include("sayfalar/finans/firma_ekstre.php");
                        break;
                        case "firma_guncelle":
                            include("sayfalar/finans/firma_guncelle.php");
                            break;
                case "gider_ekle":
                    include("sayfalar/finans/gider_ekle.php");
                    break;          
        case "ekle":
            include("sayfalar/kullanicilar/kullanici_ekle.php");
            break;
     
    default:
        echo '<div class="alert alert-danger">Sayfa bulunamadı.</div>';
        break;
}

include("footer.php");
?>