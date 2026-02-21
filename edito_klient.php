<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
    include 'funksionet.php';
    kyqu(); 
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<body>
<div class=thate>
<div class=titull>Azuriranje podataka korisnika</div>
<?php
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	
	if(isset($_POST['emri']))
		$emri    = $_POST['emri'];
	else $emri = " ";
	
	if(isset($_POST['mbiemri']))
		$mbiemri = $_POST['mbiemri'];
	else $mbiemri = " ";
	
	if(isset($_POST['kompania']))
		$kompania= $_POST['kompania'];
	else $kompania = " ";
	
	if(isset($_POST['adresa']))
		$adresa  = $_POST['adresa'];
	else $adresa = " ";
	
	if(isset($_POST['qyteti']))
		$qyteti  = $_POST['qyteti'];
	else $qyteti = " ";
	
	if(isset($_POST['shteti']))
		$shteti  = $_POST['shteti'];
	else $shteti = " ";
	
	if(isset($_POST['mobil']))
		$mobil   = $_POST['mobil'];
	else $mobil = " ";
	
	if(isset($_POST['email']))
		$email   = $_POST['email'];
	else $email = " ";
	
	if(isset($_POST['vatid']))
		$vatid   = $_POST['vatid'];
	else $vatid = " ";		
	$query = "update rm_users set firstname='$emri', lastname='$mbiemri', company='$kompania', address='$adresa', city='$qyteti',
			country='$shteti', mobile='$mobil', email='$email', taxid='$vatid' where username='$username'";
		
	mysql_query($query) or die("<p>Ndryshimet nuk u ruajten </p>[ <a href=edito_klient.php?user=$username>Provone perseri</a> ]");
	

	echo "<div align=center><p>Ndryshimet te klienti $username u ruajten me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Mbrapa</a> ]</p>";
}
else {
	// privilegji duhet me kan qetu
	$privilegj = 12;
	include('privilegj.php');
	$username = $_GET['user'];
	echo "<h3>Azuriranje podataka za $username</h3>";
	$qry_user = "select firstname, lastname, company, address, city, country, mobile, email, taxid
			from rm_users where username='$username'";
	$rez_user = mysql_query($qry_user) or die ('Ngecje te useri');
	$user = mysql_fetch_row($rez_user);
	?>

<form action=edito_klient.php?user=<?php echo $username; ?> method=post>
<table border=0>
<tr>
	<td align=right class=raport>Ime:
	<td><input type=text name=emri value='<?php echo $user[0]; ?>'>
<tr>
	<td align=right class=raport>Prezime:
	<td><input type=text name=mbiemri value='<?php echo $user[1];?>'>
<tr>
	<td align=right class=raport>Preduzece:
	<td><input type=text name=kompania value='<?php echo $user[2];?>'>
<tr>
	<td align=right class=raport>Adresa:
	<td><input type=text name=adresa value='<?php echo $user[3];?>'>
<tr>
	<td align=right class=raport>Grad:
	<td><input type=text name=qyteti value='<?php echo $user[4];?>'>
<tr>
	<td align=right class=raport>Drzava:
	<td><input type=text name=shteti value='<?php echo $user[5]; ?>'>
<tr>
	<td align=right class=raport>Broj mobilnog telefona:
	<td><input type=text name=mobil value='<?php echo $user[6]; ?>'>
<tr>
	<td align=right class=raport>Email:
	<td><input type=text name=email value='<?php echo $user[7]; ?>'>
<tr>
	<td align=right class=raport>PIB:
	<td><input type=text name=vatid value='<?php echo $user[8]; ?>'>
<tr>
	<td>
	<td><input type=submit name=submit value=Sacuvaj>
</table>
<?php
echo "<p>[ <a target=_top href=faturimi.php?user=$username>Racuni</a> ]</p>";
}
qkyqu();
?>
</div>
</body>