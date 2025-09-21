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
	<h1 class = "h1entry" style="font-size: 90px;">Sağar Bank</h1>
	<div class="container">
    <p class="typed">%100 Güvenli ve %100 Helal Yatırım Platformu</p>
    </div>
    <div style="text-align: center;">
    	<button class = "mainbuttons" id = "girisButon" onclick="openSignInInterface()">GİRİŞ YAP</button>
    	<button class = "mainbuttons" id = "kayitButon" onclick="location.href='ciftlik-kayit.php';">KAYIT OL</button>
    </div>

    <div class = "formKayit" style="display: none;" id = "kayitForm">
    	<form method="post" action="">
    		<p>Giriş Bilgileriniz:</p>
    		<label for = "userID">TC Kimlik NO:</label> <br>
    		<input type="text" name="userID"> <br> <br>
    		<label for = "userPassword">Şifreniz:</label> <br>
    		<input type="password" name="userPassword"> <br> <br>
    		<input type="submit" name="girisSubmit" style="background-color: red; color: white; font-size: 40px; font-family: Impact;" value="GİRİŞ">
    		<br> <br>
    	</form>	
    </div>    
</body>
<?php
session_start();
$link = mysqli_connect('localhost', 'root', '');
mysqli_select_db($link, 'ciftlik-giris');

if (isset($_POST['girisSubmit']))
{
	$name = $_POST['userID'];
	$password = $_POST['userPassword'];

	$res = mysqli_query($link, "SELECT * FROM kullanici_bilgileri WHERE id = '$name' && password = '$password'");
	$res1 = mysqli_num_rows($res);

	if ($res1 == 1)
	{
		?>
        
        <?php
        $_SESSION['userid'] = $name;
        ?>
		<script>window.onload = function() {window.location = "ciftlik-pazar.php";}</script>
		<?php
	}
	else
	{
		?>
		<script>window.onload = function() {alert("Giriş Bilgileri Hatalı");}</script>
		<?php
	}
}
?>

</html>