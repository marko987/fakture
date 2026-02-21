<?php 

mysql_connect('127.0.0.1', 'radius', 'radius123') or die ('probleme me server');
mysql_select_db('radius') or die ('probleme me databaze');
	
$qry_user = "select acctype, expiration, srvid from rm_users where username='$username'";
$rez_user = mysql_query($qry_user) or die("<p>Ngecje te selektimi i userit per IPTV</p> ".mysql_error());
$user = mysql_fetch_row($rez_user);

	
$IPTV="IPTV";
$userIPTV="$IPTV$username";

$qry1 = "update rm_users set expiration='$user[1]' where username='$userIPTV'";
			mysql_query($qry1) or die("<p>Nuk iu vazhdua data ne IPTV!. lajmro: agon.dr@comnet-ks.com</a>.".mysql_error());
echo "<br><br><div align=center><h3>Klientit <u><a target=_top href=faturimi.php?user=$userIPTV>[ $userIPTV ]</a></u></u> iu vazhdua data ne IPTV</h3></div><br>";

include 'x_log/reb_functions.php';


//me lexu mac e reseverit
$qry_user = "select acctype, expiration, srvid, maccm from rm_users where username='$userIPTV'";
$rez_user = mysql_query($qry_user) or die("<p>Ngecje te selektimi i userit per IPTV</p> ".mysql_error());
$mac = mysql_fetch_row($rez_user);



mysql_connect('172.27.0.100', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server te Portalit kontakto agon.dr@comnet-ks.com');
mysql_select_db('stalker_db') or die ('probleme me databaze te Portalit');

$qry1 = "update users set status='0' where mac='$mac[3]'";
	mysql_query($qry1) or die("<p>Nuk iu vazhdua data ne Portal!. lajmro: agon.dr@comnet-ks.com</a>.".mysql_error());
	echo "<br><br><div align=center><h3>U aktivizua ne Portal</h3></div><br>";


return;

?>