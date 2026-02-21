<?php
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
	
include 'funksionet.php';
kyqu();
$prej = $_GET['prej'];
$deri = $_GET['deri'];
$id = $_GET['id'];
$shto = $_GET['shto'];

$qry_shto = "update fat_faturat set eshte='$shto' where id='$id'";
$rez_shto = mysql_query($qry_shto) or die('<p>ngecje<p>');

$qry_totali = "select sum(vlera) from fat_faturat where date(data_pag) between '$prej' and '$deri' and eshte=1";
$rez_totali = mysql_query($qry_totali) or die('Ngecje');
$totali = mysql_fetch_row($rez_totali);
echo $totali[0];
qkyqu();
?>