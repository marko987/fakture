<?php
//	class Privilegj{
	
	/* 
	 * funksioni i cili e kontrollon nese perdoruesi
	 * mundet apo nuk mundet te vazhdoj ekzekutimin e programit
	 * $klienti - id e klientit
	 * $privilegji - id e privilegjit te programit
	 
	function ndalo($klienti, $privilegji){
		$ndalo = 0;*/
		kyqu();
		$qry_priv = "select fat_autorizimet.`true` from fat_autorizimet where id_admin=$adminid and id_priv=$privilegj";
		$rez_priv = mysql_query($qry_priv) or die('Ngecje te privilegjet ');
		$priv = mysql_fetch_row($rez_priv);
		if(mysql_num_rows($rez_priv) == 0 || $priv[0] == 0){
			echo "<div align=center><font face=verdana size=2>";
			echo "<p>Nuk jeni te autorizuar te hyni ne kete pjese !</p>";
			echo "<p><img src=\"images/iconspng/stop3.png\"></p></div><br>";
			exit;
		}
		//echo "<p>$qry_priv true po na del: $priv[0]";
	//}
	//}
?>