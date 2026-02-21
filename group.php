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
	$grupi  = '8';
	$qry_paketa = "SELECT groupid, username FROM rm_users WHERE address='Slivove'";
	$qry_rez  = mysql_query($qry_paketa) or die('ngecje te paketat');
	while($rez = mysql_fetch_row($qry_rez)){
		echo "$rez[0] | username= $rez[1] <br>";
		

	$query = "update rm_users set groupid='$grupi' WHERE address='Slivove'";
	mysql_query($query) or die("<p>Ndryshimet nuk u ruajten </p>[ <a href=edito_klient.php?user=$username>Provone perseri</a> ]");
	
	}
	
	qkyqu();
?>
