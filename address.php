<!DOCTYPE html>
<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	if($admin == 'agon'){}
	else
		header("Location: index.php");
?>
<?php
	include 'funksionet.php';
    kyqu();
	$adresa  = 'saqipmisini';
	$qry_paketa = "SELECT address, username FROM rm_users WHERE username RLIKE '^saqif' and acctype='6'";
	$qry_rez  = mysql_query($qry_paketa) or die('ngecje te paketat');
	while($rez = mysql_fetch_row($qry_rez)){
		echo "$rez[0] | username= $rez[1] <br>";
		

	$query = "update rm_users set username='$adresa' WHERE username RLIKE '^saqif' and acctype='6'";
	mysql_query($query) or die("<p>Ndryshimet nuk u ruajten </p>[ <a href=edito_klient.php?user=$username>Provone perseri</a> ]");
	
	}
	
	qkyqu();
?>