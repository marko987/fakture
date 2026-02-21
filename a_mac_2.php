<link rel="stylesheet" type="text/css" href="stili.css">
<?php
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
$admin = $_SESSION['admin'];
/*
 * Perdoret te regjistrimi i klienteve/userav
 * e kontrollon macadresen e userit a ekziston a jo 	
 */
include 'funksionet.php';

kyqu(); 
	
$mac=strtolower($_GET['mac']);
if(strlen(trim($mac))==17){
	$query = "select rm_users.maccm, username from rm_users where maccm =lower('$mac') limit 10";
	$result = mysql_query($query) or die('');
	$return = mysql_fetch_row($result);
	if(mysql_num_rows($result) == 0)
		echo "<img src=images/iconspng/check-64.png width=18 height=18>";
	else {
		echo "<b>Radius </b>$return[1]";
	}
}
else{
	echo "<font face=verdana size=2>";
	echo "<img src=images/iconspng/delete_2.png width=18 height=18>";
}
	
	mysql_connect('172.27.0.100', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server');
    mysql_select_db('stalker_db') or die ('probleme me databaze');
if(strlen(trim($mac))==17){
	$query = "select users.mac, login from users where mac =lower('$mac') limit 10";
	$result = mysql_query($query) or die('');
	$return = mysql_fetch_row($result);
	if(mysql_num_rows($result) == 0)
		echo "<img src=images/iconspng/check-64.png width=18 height=18>";
	else {
		echo "  |   <b>Stalker :</b> $return[1]</td>";
	}
}
else{
	echo "<font face=verdana size=2>";
	echo "<img src=images/iconspng/delete_2.png width=18 height=18>";
}
qkyqu();
?>