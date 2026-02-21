<?php 
	//session_start();
	//$login = $_SESSION['login'];
	//f($login != "po") {
	//	header("Location: ../index.php");
	//}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	
	$username = $_POST['username'];
 	$lloji = '6';
	$paketa = '1';
	$shifra1  = $_POST['shifra1'];
	$grupi    = $_POST['grupi'];
	$maccm = $_POST['maccm'];
	$ipmodecm = $_POST['ipmodecm'];
//  $usemacauth = $_POST['usemacauth'];
//	$ipmodecpe = $_POST['ipmodecpe'];
	$emri    = $_POST['emri']; //firstname
	$mbiemri = $_POST['mbiemri']; //lastname
	$kompania= $_POST['kompania'];
	$adresa  = $_POST['adresa'];
	$qyteti  = $_POST['qyteti'];
	$mobil   = $_POST['mobil'];
	$koment  = $_POST['koment'];
	$poolidcm = '38';
	
	
	mysql_connect('10.2.2.200', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server <b>radius_iptv</b>');
    mysql_select_db('radius') or die ('probleme me databaze <b>radius_iptv</b>');
	
		if($ipmodecm == 1){
		$sql1 .= ",poolidcm ";
		$sql2 .= ",$poolidcm ";
		
		include 'gjej_ip_tv.php';
		$staticipcm = elire2($poolidcm);
		$sql1 .= ",staticipcm ";
		$sql2 .= ",'$staticipcm' ";	
	}
	
	

$qry1 = "insert into rm_users(username, firstname, lastname, acctype, groupid, maccm, password, ipmodecm, mac, company, address, city, enableuser, mobile, email, taxid, srvid, comment, expiration, createdby, createdon, staticipcm, poolidcm)
			values('$username', '$emri', '$mbiemri', '$lloji', '$grupi', '$maccm', md5('$shifra1'), '$ipmodecm', '$macaddr', '$kompania', '$adresa', '$qyteti', 1, '$mobil', '$email', '$vatid', '$paketa', '$koment', date_add(now(), INTERVAL 2 day), '$admin', date(now()), '$staticipcm', 38)";
	mysql_query($qry1) or die("<p>Klienti nuk u regjistrua ne serverin 2</a>.");
	echo "<p>Klienti u regjistrua ne serverin <b>radius_iptv</b></p><br>";
	return;

?>
