<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sağar Bank</title>
	<link rel="stylesheet" type="text/css" href="ciftlik-design3.css">
</head>
<body background="background-end.jpg">
	
	<form method="post" action="">
	<div style="width: 100%; height: 500px; margin-top: 10%; background: black; text-align: center;">
		<p style="opacity: 100%; color: red; font-family: Impact; font-size: 100px">SAĞILDIN!</p>
		<p style="opacity: 100%; color: white; font-family: Impact; font-size: 50px; margin-top: -5%"> Sağar Bank battı ve bütün borçları kullanıcılara kaldı! <br> Olayın erken saatlerinde ülkeyi terk eden Sağar Bank CEO'su Furkan Ali Turan Bahamalar'da kokteyilini yudumlarken görüntülendi! </p>
		<button onclick="location.href='ciftlik-giris.php'" name = "nooo" style="width: 200px; height: 120px; background-color: darkred; margin-top: -2%; color: white; font-family: Impact; font-size: 40px">Olamaz!!!</button>
	</div>
	</form>

<?php
session_start();

if (isset($_POST['nooo']))
{
	$_SESSION['endIncrement'] = 0;
	?>
		<script>window.onload = function() {window.location = "ciftlik-giris.php";}</script>
		<?php
}
?>

</body>
</html>