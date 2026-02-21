<?php 
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
$admin = $_SESSION['admin'];
	
include 'funksionet.php';
kyqu();

$paketa  =$_GET['paketa'];
$periudha=$_GET['periudha'];
$query = "select fat_qmimet.qmimi from fat_qmimet where id=$paketa and periudha=$periudha";
$result = mysql_query($query) or die($query);
while($row = mysql_fetch_row($result)){
	echo number_format($row[0], 2);
}
?>