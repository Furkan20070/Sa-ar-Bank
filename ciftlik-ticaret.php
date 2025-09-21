<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sağar Bank</title>
	<link rel="stylesheet" type="text/css" href="ciftlik-design3.css">
	<script type="text/javascript" src = "ciftlik-script.js"></script>
</head>
<body background="background-general.jpg">
	<h1 class = "h1standart" style="font-size: 60px; margin-top: 1%;">Sağar Bank</h1>
	<div class = "divHallMain">
		<div class = "divHallHelper">
			<button class = "hallMainButtons" onclick="location.href='ciftlik-hall.php';">Genel Bakış</button>
			<button class = "hallMainButtons" onclick="location.href='ciftlik-pazar.php';">Sağar Pazar</button>
			<button class = "hallMainButtons" style="background-color: sandybrown;" onclick="location.href='ciftlik-ticaret.php';">Alışveriş</button>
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

$assetsDisplayArray = array(0 => "table-row", 1 => "table-row", 2 => "table-row", 3 => "table-row", 4 => "table-row", 5 => "table-row", 6 => "table-row", 7 => "table-row", 8 => "table-row", 9 => "table-row", 10 => "table-row", 11 => "table-row", 12 => "table-row", 13 => "table-row", 14 => "table-row", 15 => "table-row", 16 => "table-row");

for ($i = 0; $i < 17; $i++)
{
	if (substr($userAssets, $i, 1) == "1")
	{
		$assetsDisplayArray[$i] = "none";
	}
}

for ($i = 0; $i < 17; $i++)
{
	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
    $userAssets = mysqli_fetch_array($userRow)[0];
    $userAssetsArray[$i] = substr($userAssets, $i, 1);
}

$pricesArray = array(0 => 40, 1 => 80000, 2 => 666333, 3 => 125712571, 4 => 5000, 5 => 1500500500, 6 => 150500, 7 => 15400001, 8 => 99888777, 9 => 1, 10 => 10000, 11 => 10000000, 12 => 90000000, 13 => 600, 14 => 3000, 15 => 200, 16 => 999999999);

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
		<div class="divHallScroll">
			<form method="post" action="">
			<table style="width: 90%; margin-left: 5%; border: 5px solid goldenrod;">
				<tr>
					<td class = "tdShop" style="background-color: whitesmoke; color: goldenrod;">
						Tip:
					</td>
					<td class = "tdShop" style="background-color: whitesmoke; color: goldenrod;">
						Resim:
					</td>
					<td class = "tdShop" style="background-color: whitesmoke; color: goldenrod;">
						Ad:
					</td>
					<td class = "tdShop" style="background-color: whitesmoke; color: goldenrod;">
						Fiyat:
					</td>
					<td class = "tdShop" style="background-color: whitesmoke; color: goldenrod;">
						Satın Alım
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[0] ?>;">
					<td class = "tdShop">
						Gayrimenkul
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="karton.png">
					</td>
					<td class = "tdShop">
						Karton Kutu
					</td>
					<td class = "tdShop">
						40 TL
					</td>
					<td class = "tdShop">
						<button name = "button1" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr style="display: <?= $assetsDisplayArray[1] ?>;">
					<td class = "tdShop">
						Gayrimenkul
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="daire.png">
					</td>
					<td class = "tdShop">
						Stüdyo Daire
					</td>
					<td class = "tdShop">
						80.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button2" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[2] ?>;">
					<td class = "tdShop">
						Gayrimenkul
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="villa.png">
					</td>
					<td class = "tdShop">
						Lanetli Villa
					</td>
					<td class = "tdShop">
						666.333 TL
					</td>
					<td class = "tdShop">
						<button name = "button3" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[3] ?>;">
					<td class = "tdShop">
						Gayrimenkul
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="sato.png">
					</td>
					<td class = "tdShop">
						Şato
					</td>
					<td class = "tdShop">
						125.712.571 TL
					</td>
					<td class = "tdShop">
						<button name = "button4" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[4] ?>;">
					<td class = "tdShop">
						Araç
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="esek.png">
					</td>
					<td class = "tdShop">
						Eşek
					</td>
					<td class = "tdShop">
						5.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button5" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[5] ?>;">
					<td class = "tdShop">
						Araç
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="auzi.png">
					</td>
					<td class = "tdShop">
						Auzi
					</td>
					<td class = "tdShop">
						1.500.500 TL
					</td>
					<td class = "tdShop">
						<button name = "button6" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[6] ?>;">
					<td class = "tdShop">
						Araç
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="sahin.png">
					</td>
					<td class = "tdShop">
						Şahin
					</td>
					<td class = "tdShop">
						150.500 TL
					</td>
					<td class = "tdShop">
						<button name = "button7" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[7] ?>;">
					<td class = "tdShop">
						Araç
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="f16.png">
					</td>
					<td class = "tdShop">
						Özel Jet
					</td>
					<td class = "tdShop">
						15.400.001 TL
					</td>
					<td class = "tdShop">
						<button name = "button8" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[8] ?>;">
					<td class = "tdShop">
						Araç
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="yat.png">
					</td>
					<td class = "tdShop">
						Yat
					</td>
					<td class = "tdShop">
						99.888.777 TL
					</td>
					<td class = "tdShop">
						<button name = "button9" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[9] ?>;">
					<td class = "tdShop">
						Evcil Hayvan
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="yilan.png">
					</td>
					<td class = "tdShop">
						Yılan
					</td>
					<td class = "tdShop">
						1 TL
					</td>
					<td class = "tdShop">
						<button name = "button10" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[10] ?>;">
					<td class = "tdShop">
						Evcil Hayvan
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="irankedi.png">
					</td>
					<td class = "tdShop">
						İran Kedisi
					</td>
					<td class = "tdShop">
						10.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button11" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[11] ?>;">
					<td class = "tdShop">
						Evcil Hayvan
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="unicorn.png">
					</td>
					<td class = "tdShop">
						Unicorn
					</td>
					<td class = "tdShop">
						10.000.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button12" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[12] ?>;">
					<td class = "tdShop">
						Evcil Hayvan
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="karabas.png">
					</td>
					<td class = "tdShop">
						Karabaş
					</td>
					<td class = "tdShop">
						90.000.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button13" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[13] ?>;">
					<td class = "tdShop">
						Aksesuar
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="altinsaat.png">
					</td>
					<td class = "tdShop">
						<span style="font-size: 20px"> %100 Gerçek Saf Altın Saat <br> (%100 gerçek 100 ayar)</span>
					</td>
					<td class = "tdShop">
						600 TL
					</td>
					<td class = "tdShop">
						<button name = "button14" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[14] ?>;">
					<td class = "tdShop">
					    Aksesuar
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="gozluk.png">
					</td>
					<td class = "tdShop">
						Güneş Gözlüğü
					</td>
					<td class = "tdShop">
						3.000 TL
					</td>
					<td class = "tdShop">
						<button name = "button15" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[15] ?>;">
					<td class = "tdShop">
					    Aksesuar
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="sakal.png">
					</td>
					<td class = "tdShop">
						Sakal
					</td>
					<td class = "tdShop">
						200 TL
					</td>
					<td class = "tdShop">
						<button name = "button16" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
				<tr  style="display: <?= $assetsDisplayArray[16] ?>;">
					<td class = "tdShop">
						Aksesuar
					</td>
					<td class = "tdShop">
						<img class="shopImg" src="holy.png">
					</td>
					<td class = "tdShop">
						Kutsal El Bombası
					</td>
					<td class = "tdShop">
						999.999.999 TL
					</td>
					<td class = "tdShop">
						<button name = "button17" class="purchaseAnimalButton">AL!</button>
					</td>
				</tr>
			</table>
		</form>
		</div>
	</div>
</body>

<?php
if(array_key_exists('button1', $_POST)) 
{
	$buttonID = 1;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }
}

if(array_key_exists('button2', $_POST)) 
{
	$buttonID = 2;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }
}

if(array_key_exists('button3', $_POST)) 
{
	$buttonID = 3;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}

if(array_key_exists('button4', $_POST)) 
{
	$buttonID = 4;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button5', $_POST)) 
{
	$buttonID = 5;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button6', $_POST)) 
{
	$buttonID = 6;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button7', $_POST) && $userAssetsArray[$buttonID - 1] != 1) 
{
	$buttonID = 7;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1])
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button8', $_POST)) 
{
	$buttonID = 8;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button9', $_POST)) 
{
	$buttonID = 9;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button10', $_POST)) 
{
	$buttonID = 10;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button11', $_POST)) 
{
	$buttonID = 11;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }    
}

if(array_key_exists('button12', $_POST)) 
{
	$buttonID = 12;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    } 
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    }   
}

if(array_key_exists('button13', $_POST)) 
{
	$buttonID = 13;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }   
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}

if(array_key_exists('button14', $_POST)) 
{
	$buttonID = 14;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }   
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}

if(array_key_exists('button15', $_POST)) 
{
	$buttonID = 15;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }   
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}

if(array_key_exists('button16', $_POST)) 
{
	$buttonID = 16;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }   
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}

if(array_key_exists('button17', $_POST)) 
{
	$buttonID = 17;
    if ($userCash + $creditLimit > $pricesArray[$buttonID - 1] && $userAssetsArray[$buttonID - 1] != 1)
    {
    	$userCash -= $pricesArray[$buttonID - 1];
    	mysqli_query($link, "UPDATE kullanici_bilgileri SET cash = $userCash WHERE id = $name" );
    	$userRow = mysqli_query($link, "SELECT assets FROM kullanici_bilgileri WHERE id = $name");
        $userAssets = mysqli_fetch_array($userRow)[0];
        $newAssets = substr_replace($userAssets, '1', $buttonID - 1, 1);
        mysqli_query($link, "UPDATE kullanici_bilgileri SET assets = $newAssets WHERE id = $name");
    }   
    else
    {
    	?>
    	<script>window.onload = function() {alert("Unsura sahipsiniz veya paranız yok.");}</script>
    	<?php
    } 
}


?>
</html>