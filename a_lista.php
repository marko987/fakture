<?php
session_start();
$login = $_SESSION['login'];
if($login != "po") {
	header("Location: index.php"); 
}
//$manager = $_SESSION['emri'];
	
include 'funksionet.php';
kyqu();
$username=$_GET['username'];
$username = pastro($username);
if(strlen(trim($username))>3){
	$query = "select rm_users.username, enableuser, datediff(date(expiration), date(now())) from rm_users where username like '". $username . "%' limit 50";
	$result = mysql_query($query) or die($query);
	while($row = mysql_fetch_row($result)){
		if($row[1]==0)
			echo "<font face=verdana size=2><b><a style='color:red' href=faturimi.php?user=$row[0]>$row[0]</a></b></font><br>";
		if($row[1]==1 && $row[2] < 0)
			echo "<font face=verdana size=2><b><a style='color:orange' href=faturimi.php?user=$row[0]>$row[0]</a></b></font><br>";
		if($row[1]==1 && $row[2] >= 0)
			echo "<a href=faturimi.php?user=$row[0]>$row[0]</a><br>";	
		
	}
}
else{
	echo "<font face=verdana size=2>";
		echo "";
}
?>