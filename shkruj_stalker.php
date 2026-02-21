<?php 
	//session_start();
	//$login = $_SESSION['login'];
	//f($login != "po") {
	//	header("Location: ../index.php");
	//}
	
	$username = $_POST['username'];
	$shifra1  = $_POST['shifra1'];
	$maccm = $_POST['maccm'];
	$emri    = $_POST['emri']; //firstname
	$mbiemri = $_POST['mbiemri']; //lastname
	
	
	mysql_connect('172.27.0.100', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server <b>Stalker</b>');
    mysql_select_db('stalker_db') or die ('probleme me databaze');
	

	$qry1 = "insert into users(login, password, fname, mac, status)
		values('$username', md5('$shifra1'), '$emri $mbiemri', '$maccm', '0')";
	mysql_query($qry1) or die("<p>Klienti nuk u regjistrua ne stalker</a>.");
	echo "<p>Klienti u regjistrua ne stalker <b>Stalker</b></p><br>";
	
	//$qry1 = "insert into rm_users(username, firstname, lastname, acctype, groupid, maccm, password, ipmodecm, mac, company, address, city, country, enableuser, mobile, email, taxid, srvid, comment, expiration, createdby, createdon)
	//	values('$username', '$emri', '$mbiemri', '$lloji', '$grupi', '$maccm', md5('$shifra1'), '$ipmodecm', '$macaddr', '$kompania', '$adresa', '$qyteti', '$shteti', 1, '$mobil', '$email', '$vatid', '$paketa', '$koment', date_add(now(), INTERVAL 2 day), '$admin', date(now()))";
	//mysql_query($qry1) or die("<p>Klienti nuk u regjistrua ne serverin 2</a>.");
	//echo "<p>Klienti u regjistrua ne serverin <b>Stalker</b></p><br>";
	return;

?>