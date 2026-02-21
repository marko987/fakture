<?php
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
$admin = $_SESSION['admin'];
	
include 'funksionet.php';
kyqu();
$username=$_GET['username'];
if(strlen(trim($username))>3){
	$query = "select rm_users.username from rm_users where username ='$username' limit 2";
	$result = mysql_query($query) or die('');
	if(mysql_num_rows($result) == 0)
		echo "<img src=images/iconspng/check-64.png width=18 height=18>";
	else {
		echo "<img src=images/iconspng/delete_2.png width=18 height=18>";
	}
}
else{
	echo "<font face=verdana size=2>";
		echo "<img src=images/iconspng/delete_2.png width=18 height=18>";
}
?>