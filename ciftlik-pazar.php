<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sağar Bank Ana Sayfa</title>
	<link rel="stylesheet" type="text/css" href="ciftlik-design3.css">
	<script type="text/javascript" src = "ciftlik-script.js"></script>
</head>
<body background="background-general.jpg">
	<h1 class = "h1standart" style="font-size: 60px; margin-top: 1%;">Sağar Bank</h1>
	<div class = "divHallMain">
		<div class = "divHallHelper">
			<button class = "hallMainButtons" onclick="location.href='ciftlik-hall.php';">Genel Bakış</button>
			<button class = "hallMainButtons" style="background-color: sandybrown;" onclick="location.href='ciftlik-pazar.php';">Sağar Pazar</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-ticaret.php';">Alışveriş</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-unsurlar.php';">Unsurlarım</button>
		</div>
		<?php
		session_start();
		
$name = $_SESSION['userid'];
$link = mysqli_connect('localhost', 'root', '');
mysqli_select_db($link, 'ciftlik-giris');



        if ($_SESSION['datePrevious'] != null)
        {
        	$date1 = $_SESSION['datePrevious'];
        }
        else
        {
        	$date1 = 0;
        }
		
		$date2 = strtotime(date('d-m-y h:i:s'));
		$difference = $date2 - $date1;
		$_SESSION['datePrevious'] = $date2;

$userRow = mysqli_query($link, "SELECT cash FROM kullanici_bilgileri WHERE id = $name");
$userCash = mysqli_fetch_array($userRow)[0];

$userRow = mysqli_query($link, "SELECT credits FROM kullanici_bilgileri WHERE id = $name");
$userVirtualCash = mysqli_fetch_array($userRow)[0];

$userRow1 = mysqli_query($link, "SELECT tavuk FROM kullanici_bilgileri WHERE id = $name");
$tavukSayi = mysqli_fetch_array($userRow1)['tavuk'];

$userRow1 = mysqli_query($link, "SELECT inek FROM kullanici_bilgileri WHERE id = $name");
$inekSayi = mysqli_fetch_array($userRow1)['inek'];

$userRow1 = mysqli_query($link, "SELECT at FROM kullanici_bilgileri WHERE id = $name");
$atSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT koyun FROM kullanici_bilgileri WHERE id = $name");
$koyunSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT keci FROM kullanici_bilgileri WHERE id = $name");
$keciSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT horoz FROM kullanici_bilgileri WHERE id = $name");
$horozSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT esek FROM kullanici_bilgileri WHERE id = $name");
$esekSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT ordek FROM kullanici_bilgileri WHERE id = $name");
$ordekSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT kaz FROM kullanici_bilgileri WHERE id = $name");
$kazSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT tavsan FROM kullanici_bilgileri WHERE id = $name");
$tavsanSayi = mysqli_fetch_array($userRow1)[0];

$userRow1 = mysqli_query($link, "SELECT kuzu FROM kullanici_bilgileri WHERE id = $name");
$kuzuSayi = mysqli_fetch_array($userRow1)[0];

$toAdd = ((int)$tavukSayi * 1 * $difference) + ((int)$inekSayi * 4 * ($difference / 8)) + ((int)$atSayi * 4 * ($difference / 6)) + ((int)$koyunSayi * 3 * ($difference / 4)) + ((int)$keciSayi * 3 * ($difference / 4)) + ((int)$horozSayi * 5 * ($difference / 2)) + ((int)$esekSayi * 3 * ($difference / 7)) + ((int)$ordekSayi * 6 * ($difference / 5)) + ((int)$kazSayi * 6 * ($difference / 3)) + ((int)$tavsanSayi * 2 * ($difference / 3)) + ((int)$kuzuSayi * 4 * ($difference / 3));

$userVirtualCash += $toAdd;

mysqli_query($link, "UPDATE kullanici_bilgileri SET credits = $userVirtualCash WHERE id = $name");
$userRow = mysqli_query($link, "SELECT credits FROM kullanici_bilgileri WHERE id = $name");
$userVirtualCash = mysqli_fetch_array($userRow)[0];

$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
$userAssets = mysqli_fetch_array($userRow)[0];

$userAssetsArray = array(0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0, 7 => 0, 8 => 0, 9 => 0, 10 => 0, 11 => 0, 12 => 0, 13 => 0, 14 => 0, 15 => 0, 16 => 0);

for ($i = 0; $i < 17; $i++)
{
	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
    $userAssets = mysqli_fetch_array($userRow)[0];
    $userAssetsArray[$i] = substr($userAssets, $i, 1);
}

$pricesArray = array(0 => 40, 1 => 80000, 2 => 666333, 3 => 125712571, 4 => 5000, 5 => 1500500, 6 => 150500, 7 => 15400001, 8 => 99888777, 9 => 1, 10 => 10000, 11 => 10000000, 12 => 90000000, 13 => 600, 14 => 3000, 15 => 200, 16 => 999999999);

$creditLimit = 0;
$creditCounter = 0;

foreach ($userAssetsArray as $asset => $value) 
{
	if ($value == 1)
	{
		$creditLimit += $pricesArray[$creditCounter] * 2;
	}
	$creditCounter++;
}
?>
		<p style="font-size: 35px; margin-left: 0.5%; margin-top: -0.05%; color: gold; border-bottom: 3px solid lightgrey; text-align: center;"><span style="color: palegreen;">Nakit: <?= $userCash ?> TL &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</span> Sağar Nakit: <?= $userVirtualCash ?> TL<span style="color: black"> &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Kredi Limiti: <?= $creditLimit ?> TL</span></p>
		<div class = "divHallScroll">
        <form method="post" action="">
		<table style="width: 95%; margin-left: 2.5%; height: 70%; margin-top: -2.3%; font-size: 40px; border-spacing: 15px;">
			<tr style="padding: 15px;">
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="tavukMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="tavuk.png" class="tdHallImg" style="">
				   20
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="inekMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="inek.png" class="tdHallImg" style="">
				   25
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="atMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="at.png" class="tdHallImg" style="">
				   30
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="koyunMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="koyun.png" class="tdHallImg" style="">
				   35
				</td>
			</tr>
			<tr style="padding: 15px;">
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="keciMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="keci.png" class="tdHallImg" style="">
				   40
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="horozMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="horoz.png" class="tdHallImg" style="">
				   45
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="esekMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="esek.png" class="tdHallImg" style="">
				   50
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="ordekMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="ordek.png" class="tdHallImg" style="">
				   55
				</td>
			</tr>
			<tr style="padding: 15px;">
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="kazMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="kaz.png" class="tdHallImg" style="">
				   60
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="tavsanMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="tavsan.png" class="tdHallImg" style="">
				   65
				</td>
				<td class="tdHall" style="background-color: lightgreen;">
				   <input type="number" name="kuzuMiktar" style="width: 80px; margin-left: -21%;"> <br>
				   <img src="kuzu.png" class="tdHallImg" style="">
				   70
				</td>
				<td>
					<button name = "buy" class="purchaseAnimalButton" style="width: 100%; height: 100%">Satın Al</button>
				</td>
			</tr>
		</table>
	</form>
		</div>
	</div>
</body>
<?php


if(isset($_POST['buy']))
{
	$tavuk = $_POST['tavukMiktar'];
	$inek = $_POST['inekMiktar'];
	$at = $_POST['atMiktar'];
	$koyun = $_POST['koyunMiktar'];
	$keci = $_POST['keciMiktar'];
	$horoz = $_POST['horozMiktar'];
	$esek = $_POST['esekMiktar'];
	$ordek = $_POST['ordekMiktar'];
	$kaz = $_POST['kazMiktar'];
	$tavsan = $_POST['tavsanMiktar'];
	$kuzu = $_POST['kuzuMiktar'];
    
    $hayvanlar = array("tavuk" => (int)$_POST['tavukMiktar'], "inek" => (int)$_POST['inekMiktar'], "at" => (int)$_POST['atMiktar'], "koyun" => (int)$_POST['koyunMiktar'], "keci" => (int)$_POST['keciMiktar'], "horoz" => (int)$_POST['horozMiktar'], "esek" => (int)$_POST['esekMiktar'], "ordek" => (int)$_POST['ordekMiktar'], "kaz" => (int)$_POST['kazMiktar'], "tavsan" => (int)$_POST['tavsanMiktar'], "kuzu" => (int)$_POST['kuzuMiktar']);


	$final_price = ((int)$tavuk * 20) + ((int)$inek * 25) + ((int)$at * 30) + ((int)$koyun * 35)  + ((int)$keci * 40) + ((int)$horoz * 45) + ((int)$esek * 50) + ((int)$ordek * 55) + ((int)$kaz * 60) + ((int)$tavsan * 65) + ((int)$kuzu * 70);

	if ($userCash > $final_price)
	{
		$finalMoney = $userCash - $final_price;
		mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $finalMoney WHERE id = $name");
		foreach ($hayvanlar as $hayvan => $talep)
		{
			$suankiHayvan = mysqli_query($link, "SELECT $hayvan FROM kullanici_bilgileri WHERE id = $name");
			$sayi = mysqli_fetch_array($suankiHayvan)[0];
			$sayi += $talep;
			mysqli_query($link, "UPDATE kullanici_bilgileri SET $hayvan = $sayi WHERE id = $name");
		}
		?>
		<script>window.onload = function() {window.location = "ciftlik-pazar.php";}</script>
		<?php
	}
    else
    {
    	?>
		<script>window.onload = function() {alert("Yeterli Nakit Yok :(");}</script>
		<?php
    }
	
}

?>
</html>