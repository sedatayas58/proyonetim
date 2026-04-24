<? include ("db.php");
$id=$_GET['fisid'];
$topluyazdir=$_POST['topluyazdir'];
if ($topluyazdir!='') {
foreach ($_POST['topluyazdir'] as $id){
$yazdirid=$_POST['topluyazdir'];
    $sorgu = $conn->query("SELECT * FROM muhasebe_cari  WHERE id='$id]'");
echo "$id";
}
}else{

$sorgu = $conn->query("SELECT * FROM muhasebe_cari where id='$id'");
}
while ($cikti = $sorgu->fetch_array()) {
$id="" . $cikti["id"] . "";
$cariadi="" . $cikti["cariadi"] . "";
  $tutar="" . $cikti["tutar"] . "";
    $yili="" . $cikti["bakiye"] . "";
   $giderturu="" . $cikti["giderturu"] . ""; 
      $tur="" . $cikti["tur"] . ""; 
	        $tip="" . $cikti["tip"] . ""; 
				        $kasa="" . $cikti["kasa"] . ""; 
   $giderayi="" . $cikti["giderayi"] . "";  
$aciklama="" . $cikti["aciklama"] . "";  
$saciklama = substr("$sk", 0, 50);
  $odemetarihi="" . $cikti["odemetarihi"] . "";  
    $odemedurumu="" . $cikti["odemedurumu"] . "";  
$evrakid="" . $cikti["evrakid"] . "";  
?>
<script type="text/javascript">
window.print();
window.onfocus=function(){ window.close();}
</script>

<html xmlns:v="urn:schemas-microsoft-com:vml"
xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:x="urn:schemas-microsoft-com:office:excel"
xmlns="http://www.w3.org/TR/REC-html40">

<head>
<meta http-equiv=Content-Type content="text/html; charset=Windows-1254">
<meta name=ProgId content=Excel.Sheet>
<meta name=Generator content="Microsoft Excel 15">
<link rel=File-List href="tahsilatcikti_filelist.xml">
<!--[if !mso]>
<style>
v\:* {behavior:url(#default#VML);}
o\:* {behavior:url(#default#VML);}
x\:* {behavior:url(#default#VML);}
.shape {behavior:url(#default#VML);}
</style>
<![endif]-->
<style id="Apartman Gelir Gider Makbuzu_29945_Styles">
<!--table
	{mso-displayed-decimal-separator:"\,";
	mso-displayed-thousand-separator:"\.";}
.font529945
	{color:black;
	font-size:8.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Tahoma, sans-serif;
	mso-font-charset:162;}
.font629945
	{color:black;
	font-size:8.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Tahoma, sans-serif;
	mso-font-charset:162;}
.xl1529945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6529945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:11.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6629945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6729945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6829945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl6929945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7029945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7129945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:"Short Date";
	text-align:general;
	vertical-align:bottom;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7229945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	border-top:.5pt dotted windowtext;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7329945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7429945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:left;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7529945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:.5pt solid windowtext;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7629945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7729945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7829945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt dotted windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl7929945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8029945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8129945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:.5pt dotted windowtext;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8229945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:left;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8329945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8429945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:right;
	vertical-align:middle;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8529945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8629945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:general;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:none;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8729945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:.5pt solid windowtext;
	border-bottom:none;
	border-left:.5pt solid windowtext;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8829945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl8929945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:400;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl9029945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:.5pt dotted windowtext;
	border-right:none;
	border-bottom:.5pt dotted windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl9129945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:center;
	vertical-align:middle;
	border-top:none;
	border-right:none;
	border-bottom:.5pt solid windowtext;
	border-left:none;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
.xl9229945
	{padding:0px;
	mso-ignore:padding;
	color:black;
	font-size:9.0pt;
	font-weight:700;
	font-style:normal;
	text-decoration:none;
	font-family:Calibri, sans-serif;
	mso-font-charset:162;
	mso-number-format:General;
	text-align:left;
	vertical-align:bottom;
	mso-background-source:auto;
	mso-pattern:auto;
	white-space:nowrap;}
-->
</style>
</head>

<body>
<!--[if !excel]>&nbsp;&nbsp;<![endif]-->
<!--Aşağıdaki bilgiler Microsoft Excel'in Web Sayfası Olarak Yayımlama
sihirbazı tarafından oluşturuldu.-->
<!--Aynı öğe Excel'den yeniden yayımlanırsa, DIV etiketleri arasındaki
bilgilerin tümü değiştirilecek.-->
<!----------------------------->
<!--EXCEL WEB SAYFASI OLARAK YAYIMLA SİHİRBAZI ÇIKTI BAŞLANGICI-->
<!----------------------------->

<div id="Apartman Gelir Gider Makbuzu_29945" align=center
x:publishsource="Excel">

<table border=0 cellpadding=0 cellspacing=0 width=768 style='border-collapse:
 collapse;table-layout:fixed;width:577pt'>
 <col width=111 style='mso-width-source:userset;mso-width-alt:4059;width:83pt'>
 <col width=69 style='mso-width-source:userset;mso-width-alt:2523;width:52pt'>
 <col width=20 style='mso-width-source:userset;mso-width-alt:731;width:15pt'>
 <col width=77 style='mso-width-source:userset;mso-width-alt:2816;width:58pt'>
 <col width=70 style='mso-width-source:userset;mso-width-alt:2560;width:53pt'>
 <col width=115 style='mso-width-source:userset;mso-width-alt:4205;width:86pt'>
 <col width=49 style='mso-width-source:userset;mso-width-alt:1792;width:37pt'>
 <col width=161 style='mso-width-source:userset;mso-width-alt:5888;width:121pt'>
 <col width=96 style='mso-width-source:userset;mso-width-alt:3510;width:72pt'>
 <tr class=xl6729945 height=31 style='mso-height-source:userset;height:23.25pt'>
  <td colspan=8 height=31 class=xl6629945 width=672 style='height:23.25pt;
  width:505pt'>APARTMAN / SİTE<span style='mso-spacerun:yes'>  </span>GELİR -
  GİDER MAKBUZU</td>
  <td class=xl6729945 width=96 style='width:72pt'></td>
 </tr>
 <tr class=xl6729945 height=16 style='mso-height-source:userset;height:12.0pt'>
  <td height=16 class=xl6629945 style='height:12.0pt'></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6629945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=30 style='mso-height-source:userset;height:22.5pt'>
  <td height=30 class=xl6729945 style='height:22.5pt'></td>
  <td class=xl6929945></td>
  <td class=xl6929945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl6729945>Tarih :</td>
  <td class=xl7129945 align=center><? echo $odemetarihi;?></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=30 style='mso-height-source:userset;height:22.5pt'>
  <td height=30 class=xl6729945 style='height:22.5pt'>Ait Olduğu Ay/Yıl :</td>
  <td class=xl6829945 align=center><? echo "$giderayi / $yili";?></td>
  <td class=xl6929945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl6729945>Sıra No :</td>
  <td class=xl7229945 align=center style='border-top:none'><? echo $evrakid;?></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=10 style='mso-height-source:userset;height:7.5pt'>
  <td height=10 class=xl6729945 style='height:7.5pt'></td>
  <td class=xl6929945></td>
  <td class=xl6929945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl7329945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=30 style='mso-height-source:userset;height:22.5pt'>
  <td colspan=8 height=30 class=xl7429945 style='height:22.5pt'>Yapılan işin
  mahyeti:<? echo $aciklama;?><span style='mso-spacerun:yes'> </span></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=16 style='height:12.0pt'>
  <td height=16 class=xl7029945 style='height:12.0pt'></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl7529945 style='height:15.95pt'>CİNSİ</td>
  <td class=xl7629945>TUTARI</td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl7729945 style='height:15.95pt'>YAKIT</td>
  <td class=xl7829945>&nbsp;</td>
  <td class=xl7029945></td>
  <td class=xl6729945>Tutar</td>
  <td class=xl7929945><? echo "#$tutar#";?> TL</td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>BAKIM/ONARIM</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td class=xl8229945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>SU</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td class=xl8329945 colspan=2>Yukarıda yazılı yalnız</td>
  <td colspan=3 class=xl9029945><? include ("cevir.php");?></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>ELEKTRİK</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl8429945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>TEMİZLİK</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td colspan=4 class=xl8929945>Sayın, <? echo $cariadi;?></td>
  <td class=xl8529945>den alınmıştır.</td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>ASANSÖR</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl7029945></td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8029945 style='height:15.95pt;border-top:none'>KAPICI+VERGİ</td>
  <td class=xl8129945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td colspan=2 class=xl9129945>ÖDEMEYİ VEREN</td>
  <td class=xl7029945></td>
  <td colspan=2 class=xl9129945>ÖDEMEYİ ALAN</td>
  <td class=xl6729945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl8629945 style='height:15.95pt;border-top:none'>YÖNETİM
  GİDERİ</td>
  <td class=xl8729945 style='border-top:none'>&nbsp;</td>
  <td class=xl7029945></td>
  <td colspan=2 class=xl8829945><? echo $cariadi;?></td>
  <td class=xl8829945></td>
  <td colspan=2 class=xl8829945></td>
  <td class=xl8829945></td>
 </tr>
 <tr class=xl6729945 height=21 style='mso-height-source:userset;height:15.95pt'>
  <td height=21 class=xl7529945 style='height:15.95pt'>TOPLAM</td>
  <td class=xl7629945><? echo $tutar;?></td>
  <td class=xl7029945></td>
  <td colspan=2 class=xl7429945>TC:</td>
  <td rowspan=2 class=xl8829945></td>
  <td colspan=2 class=xl7429945>TC:</td>
  <td rowspan=2 class=xl8829945></td>
 </tr>

 <![endif]>
</table>

</div>


<!----------------------------->
<!--EXCEL WEB SAYFASI OLARAK YAYIMLA SİHİRBAZI ÇIKTI SONU-->
<!----------------------------->
</body>

</html>
<? }?>
