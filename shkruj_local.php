<?php
/**
Skripta qe ben rexhistrimin e userit ne rast kur ka IPTV

*/
 	$lloji = '6';

	$username = $_POST['username'];
	$maccm = $_POST['maccm'];


	$emri    = $_POST['emri'];
	$mbiemri = $_POST['mbiemri'];
	$kompania= $_POST['kompania'];
	$adresa  = $_POST['adresa'];
	$qyteti  = $_POST['qyteti'];
	$mobil   = $_POST['mobil'];
	
	$paketa  = $_POST['paketa'];
	$koment  = $_POST['koment'];

	$IPTV="IPTV";
	$user="$IPTV$username";
	

	
	$sql1 = "insert into rm_users(username, acctype,  ipmodecm, staticipcm, groupid, usertype";
	$sql2 = "values ('$user', $lloji, $ipmodecm, '$staticipcm', $grupi, $usertype";
	
	
	
	
/**		
	if($ipmodecm == 1){
		$sql1 .= ",poolidcm ";
		$sql2 .= ",$poolidcm ";
		
		include 'gjej_ip.php';
		$staticipcm = elire($poolidcm);
		$sql1 .= ",staticipcm ";
		$sql2 .= ",'$staticipcm' ";	
	}
	if($ipmodecm == 2){
		$sql1 .= ",staticipcm ";
		$sql2 .= ",'$staticipcm' ";
	}
*/
	$sql1 .= ", firstname, lastname, company, address, city, mobile, taxid, srvid,
			 comment, enableuser, expiration, createdon, createdby, maccm ) ";
	$sql2 .= ", '$emri', '$mbiemri', '$kompania', '$adresa', '$qyteti', '$mobil',
			 '$vatid', 46, '$koment', 1, date_add(now(), INTERVAL 2 day), date(now()), '$admin', '$maccm' )";
	
	$query = $sql1 . $sql2;
	mysql_query($query) or die("<p> klienti nuk u ruajt $query</p>[ <a href=shtoklient_kabllor.php>Provone perseri</a> ] ose [ <a href onclick=\"window.close()\">Mbylle dritaren </a> ]");
	
	include 'x_log/reb_functions.php';

	echo "<div align=center><p>Klienti $user u ruajt me sukses</p>";
	echo "<p><img src='images/iconspng/check-64.png' width=50 height=50></p>";
	echo "<p>[ <a href=shto.php>Regjistro tjetrin</a> ] ose ";
	echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]</p>";
?>
