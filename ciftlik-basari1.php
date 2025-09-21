<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sağar Bank</title>
	<link rel="stylesheet" type="text/css" href="ciftlik-design3.css">
</head>
<body background="background-general.jpg">
	
	<h1 class = "h1standart" style="font-size: 90px;">Sağar Bank</h1>
	<form method="post" action="">
	<div class = "divBasari">
	<p class = "pKayitBasarili" style="font-size: 25px; margin-top: 0%;">TEBRİKLER.</p>
	<p class = "pKayitBasarili" style="font-size: 25px; margin-top: -4%;">KAYDINIZ BAŞARIYLA TAMAMLANDI.</p>
	<p class = "pKayitBasarili" style="font-size: 25px; margin-top: -4%;">HEMEN GİRİŞ YAPIN VE SAĞAR BANK AİLESİ İLE</p>
	<p class = "pKayitBasarili" style="font-size: 35px; margin-top: 0%;">KAZANMAYA</p>
	<p class = "pKayitBasarili" style="font-size: 85px; margin-top: -2%;">ŞİMDİ</p>
	<p class = "pKayitBasarili" style="font-size: 110px; margin-top: -10%;">BAŞLAYIN!</p>
	<button name = "go" style="background-color: darkgreen; border: 10px solid green; color: white; font-size: 40px; margin-top: -100%; font-style: bold; font-family: Impact; width: 60%; height: 80px;" onclick="location.href='ciftlik-giris.php'";>$$$!</button>
	<br> <br> <br>
	</div>
	</form>

<?php
session_start();
$link = mysqli_connect('localhost', 'root', '');
mysqli_select_db($link, 'ciftlik-giris');

if (isset($_POST['go']))
{
	?>
		<script>window.onload = function() {window.location = "ciftlik-giris.php";}</script>
		<?php
}
?>

</body>
</html>