<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sağar Bank Kayıt</title>
	<link rel="stylesheet" type="text/css" href="ciftlik-design3.css">
</head>
<body background="background-general.jpg">
	<h1 class = "h1standart" style="font-size: 90px;">Sağar Bank'a Kayıt Ol</h1>
	<div class = "formKayit">
	<form method="post" action="">
		<label for = "name" style="font-size: 25px">Adınız</label> <br>
		<input type="text" name="name"> <br> <br>
		<label for = "surname" style="font-size: 25px">Soyadınız</label> <br>
		<input type="text" name="surname"> <br> <br>
		<label for = "surname" style="font-size: 25px">Vatandaşlık Numaranız</label> <br>
		<input type="text" name="id"> <br> <br>
		<label for = "password" style="font-size: 25px">ŞİFRE <span style="font-size: 15px;">(maksimum 4 hane)</span></label> <br>
		<input type="password" name="password"> <br> <br>
		<label for = "kartNO" style="font-size: 25px">Kart Numarası</label> <br> 
		<input type="text" name="kartNO"> <br> <br>
		<label for = "monthSelect" style="font-size: 25px">Son Kullanım</label> <br>
		<input type="month" name="monthSelect"> <br> <br>
		<label for = "cvc" style="font-size: 25px">CVV</label> <br>
		<input type="number" name="cvc"> <br> <br>
		<label for="age" style="font-size: 12px">13 yaşımdan büyüğüm ve kullanım sözleşmesini kabul ediyorum.</label> <br>
		<input type="checkbox" name="age"> <br> <br>
		<input type="submit" name="kayit" value = "BENİ KAYDET" style="background-color: red; color: white; font-size: 40px; font-family: Impact;"> <br> <br> <br> 
	</form>  
	</div>
</body>
<?php
$link = mysqli_connect('localhost', 'root', '');
mysqli_select_db($link, 'ciftlik-giris');

if(isset($_POST['kayit']))
{
	$id = $_POST['id'];
	$password = $_POST['password'];
	$cash = 80000;
	$virtual_cash = 0;
	$assets = "00000000000000000";

	mysqli_query($link, "INSERT INTO kullanici_bilgileri VALUES('$id', '$password', '$cash', '$virtual_cash', '$assets', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0)" );

	?>
		<script>window.onload = function() {window.location = "ciftlik-basari1.php";}</script>
		<?php
}

?>
</html>