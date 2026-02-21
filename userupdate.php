<?php
		
mysql_connect('10.2.2.200', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server <b>radius_iptv</b>');
mysql_select_db('radius') or die ('probleme me databaze <b>radius_iptv</b>');
		

		$qry_mac = "select maccm, username, firstname, lastname, acctype, groupid, password, ipmodecm, mac, company, 
									address, city, enableuser, mobile, email, taxid, srvid, comment, expiration, createdby, createdon, staticipcm, poolidcm
		from rm_users where poolidcm=0 ";
				$rez_mac = mysql_query($qry_mac) or die("<p>Ngecje te mac</p> ".mysql_error());
		while($mac = mysql_fetch_row($rez_mac)){
			
			$maccm=$mac[0];
			$user=$mac[1];
			$emri=$mac[2];
			$mbiemri=$mac[3];
			//$lloji=$mac[4];
			$grupi=$mac[5];
			$shifra1=$mac[6];
			$ipmodecm=$mac[7];
			$macaddr=$mac[8];
			$kompania=$mac[9];
			$adresa=$mac[10];
			$qyteti=$mac[11];
			$enable=$mac[12];
			$mobil=$mac[13];
			$email=$mac[14];
			$vatid=$mac[15];
			$paketa=$mac[16];
			$koment=$mac[17];
			$exp=$mac[18];
			$admin=$mac[19];
			$createdoon=$mac[20];
			$staticipcm=$mac[21];
			$poolidcm=$mac[22];
			
			
			echo "Klienti u murr nga 10.2.2.200 $user<br>";
			
			
    mysql_connect('localhost', 'radius', 'radius123') or die ('probleme me server');
    mysql_select_db('radius') or die ('probleme me databaze');
			
	//$qry1 = "update rm_users set usertype='3' where username='$user'";
	//		mysql_query($qry1) or die("<p>Nuk iu vazhdua data ne serverin 10.2.2.200</a>.");

		//echo "Klenti: $user u be update<br>";
		
		$IPTV="IPTV";
		$userIPTV="$IPTV$user";
		
	
		
	$qry2 = "insert into rm_users(username, firstname, lastname, acctype, maccm, enableuser, srvid, expiration, createdby, createdon, poolidcm, usertype)
			values( '$userIPTV', '$emri', '$mbiemri', 6, '$maccm', '$enable', 46, '$exp', '$admin', '$createdoon', 8, 3)";
		mysql_query($qry2) or die("<p>Klienti nuk u regjistrua ne serverin 2 $userIPTV<br></a>.");
		echo "<p>Klienti $userIPTV u regjistrua ne serverin <b>radius_iptv</b></p><br>";
		
/**

$qry2 = "insert into rm_users(username, firstname, lastname, acctype, groupid, maccm, password, ipmodecm, mac, company, address, city, enableuser, mobile, email, taxid, srvid, comment, expiration, createdby, createdon, staticipcm, poolidcm)
			values( '$userIPTV', '$emri', '$mbiemri', '$lloji', '$grupi', '$maccm', $shifra1, '$ipmodecm', '$macaddr', '$kompania', '$adresa', '$qyteti', '$enable', '$mobil', '$email', '$vatid', '$paketa', '$koment', '$exp', '$admin', '$createdoon', '$staticipcm', '$poolidcm' )";
		mysql_query($qry2) or die("<p>Klienti nuk u regjistrua ne serverin 2</a>.");
		echo "<p>Klienti u regjistrua ne serverin <b>radius_iptv</b></p><br>";

*/
 mysql_close();


}
		

?>
