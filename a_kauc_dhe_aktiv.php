<?php 
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
$admin = $_SESSION['admin'];
/*
 * Perdoret te shtimi i pajisjes se re
 * paraqet kaucionin dhe qmimin e pajisjes per
 * 1 mesec, 3 meseca, 6 meseca i 12 meseci
 */	
include 'funksionet.php';
kyqu();

$emri  = $_GET['emri'];
$muajt = 'a'.$_GET['muajt'];
$admin = $_SESSION['admin'];

$msg = "\"kaucioni\":";
$query  = "select me_kaucion, kaucioni from fat_llojipajisjev where emri='".$emri."' limit 1";
$result = mysql_query($query) or die($query);
$row    = mysql_fetch_row($result);
if ($row[0]==1) 
	$kaucioni = $row[1];
else 
	$kaucioni = 0;

$query = "select aktivizim, $muajt from fat_llojipajisjev where emri='".$emri."' limit 1";
$result = mysql_query($query);
$row = mysql_fetch_row($result);


if($row[0]==1)
	$aktivizimi = $row[1];
else
	$aktivizimi = 0;

echo json_encode(array('kaucioni'=>$kaucioni, 'aktivizimi'=>$aktivizimi));
qkyqu();
?>