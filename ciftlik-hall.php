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
			<button class = "hallMainButtons" style="background-color: sandybrown;"  onclick="location.href='ciftlik-hall.php';">Genel Bakış</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-pazar.php';">Sağar Pazar</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-ticaret.php';">Alışveriş</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-unsurlar.php';">Unsurlarım</button>
		</div>
		<?php
		session_start();
		
$name = $_SESSION['userid'];

$link = mysqli_connect('localhost', 'root', '');
mysqli_select_db($link, 'ciftlik-giris');

if ($_SESSION['endIncrement'] != null)
{
   $endCounter = $_SESSION['endIncrement'];
}
else
{
   $endCounter = 0;
}
$_SESSION['endIncrement'] = $endCounter;


if ($endCounter > 4)
{
	?>
		<script>window.onload = function() {window.location = "ciftlik-end.php";}</script>
		<?php
}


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
				<td class="tdHall">
				   <img src="tavuk.png" class="tdHallImg"> Tavuk: <?= $tavukSayi ?> <br>
				   <div class="divTd">
				   	<div class = "divFill" style="animation-duration: 1s;"></div>
				   </div>
				</td>
				<td class="tdHall">
					<img src="inek.png" class="tdHallImg"> İnek: <?= $inekSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 8s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="at.png" class="tdHallImg"> At: <?= $atSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 6s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="koyun.png" class="tdHallImg"> Koyun: <?= $koyunSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 4s;"></div>
				   	
				   </div>
				</td>
			</tr>
			<tr style="padding: 15px;">
				<td class="tdHall">
					<img src="keci.png" class="tdHallImg"> Keçi: <?= $keciSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 4s;"></div>
				   	    
				   </div>
				</td>
				<td class="tdHall">
					<img src="horoz.png" class="tdHallImg"> Horoz: <?= $horozSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 1.5s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="esek.png" class="tdHallImg"> Eşek: <?= $esekSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 7s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="ordek.png" class="tdHallImg"> Ördek: <?= $ordekSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 5s;"></div>
				   	
				   </div>
				</td>
			</tr>
			<tr style="padding: 15px;">
				<td class="tdHall">
					<img src="kaz.png" class="tdHallImg"> Kaz: <?= $kazSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 3.5s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="tavsan.png" class="tdHallImg"> Tavşan: <?= $tavsanSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 3s;"></div>
				   	
				   </div>
				</td>
				<td class="tdHall">
					<img src="kuzu.png" class="tdHallImg"> Kuzu: <?= $kuzuSayi ?> <br>
					<div class="divTd">
						<div class = "divFill" style="animation-duration: 3.5s;"></div>
				   </div>
				</td>
				<td>
					<button name = "withdraw" class="purchaseAnimalButton" style="width: 100%; height: 100%">Para Çek</button>
				</td>
			</tr>
		</table>
		</form>
	</div>
	</div>
</body>

<?php

if (isset($_POST['withdraw']))
{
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
		$toAdd = ((int)$tavukSayi * 1 * $difference) + ((int)$inekSayi * 4 * ($difference / 8)) + ((int)$atSayi * 4 * ($difference / 6)) + ((int)$koyunSayi * 3 * ($difference / 4)) + ((int)$keciSayi * 3 * ($difference / 4)) + ((int)$horozSayi * 5 * ($difference / 2)) + ((int)$esekSayi * 3 * ($difference / 7)) + ((int)$ordekSayi * 6 * ($difference / 5)) + ((int)$kazSayi * 6 * ($difference / 3)) + ((int)$tavsanSayi * 2 * ($difference / 3)) + ((int)$kuzuSayi * 4 * ($difference / 3));

$userVirtualCash += $toAdd;

$userCash += $userVirtualCash;

$endCounter++;
$_SESSION['endIncrement'] = $endCounter;

mysqli_query($link, "UPDATE kullanici_bilgileri SET credits = 0 WHERE id = $name");
mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name");
?>
		<script>window.onload = function() {window.location = "ciftlik-hall.php";}</script>
		<?php

}

?>

</html>