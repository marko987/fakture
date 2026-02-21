<!DOCTYPE html>
<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
    include 'funksionet.php';
    kyqu(); 
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<script>
function ndrysho(){
	document.getElementById('submiti').disabled = false;
}
function mundet(str, phpja, divi){
	if (str.trim().length < 4){
		document.getElementById(divi).innerHTML="<img src=images/iconspng/delete_2.png width=18 height=18>";
		return;
	}
	if (window.XMLHttpRequest){// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	}
	else{					  // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4 && xmlhttp.status==200){
			//divi
			document.getElementById(divi).innerHTML=xmlhttp.responseText;
		}
	};
	// phpja psh "a_username.php?username="
	xmlhttp.open("GET",phpja+str,true);
	xmlhttp.send();
}
</script>
</head>
<body style="padding:0px 5px 0px 5px;">
<?php
/* 
 * Pjesa ku regjistrohet klienti i ri
 * pasi te jen dergu shenimet e tij me submit
 */
if(isset($_POST['submit'])){
	$username = $_POST['username'];
	$lloji 	  = '0';
	$shifra1  = $_POST['shifra1'];
	$shifra2  = $_POST['shifra2'];
	$grupi    = $_POST['grupi'];
	
	if(isset($_POST['usemacauth']))	
		$usemacauth = $_POST['usemacauth'];
	else $usemacauth = 0;
	
	
	if(isset($_POST['emri']))
		$emri    = $_POST['emri'];
	else $emri = " ";
	
	if(isset($_POST['mbiemri']))
		$mbiemri = $_POST['mbiemri'];
	else $mbiemri = " ";
	
	if(isset($_POST['kompania']))
		$kompania= $_POST['kompania'];
	else $kompania = " ";
	
	if(isset($_POST['adresa']))
		$adresa  = $_POST['adresa'];
	else $adresa = " ";
	
	if(isset($_POST['qyteti']))
		$qyteti  = $_POST['qyteti'];
	else $qyteti = " ";
	
	if(isset($_POST['mobil']))
		$mobil   = $_POST['mobil'];
	else $mobil = " ";
	
	if(isset($_POST['vatid']))
		$vatid   = $_POST['vatid'];
	else $vatid = " ";
	
	if(isset($_POST['paketa']))
		$paketa  = $_POST['paketa'];
	else $paketa = " ";
	
	if(isset($_POST['koment']))
		$koment  = $_POST['koment'];
	else $koment = " ";
	/* 
	 * Kontrollat per erroret e mundshme
	 */
	$error = "";
	
	if (strlen(trim($username)) <4){
		$error .= "<li>Emri teper i shkurte, emri duhet te jete sepaku 4 simbole !</li>";
	}
	
	if ($shifra1 != $shifra2){
		$error .="<li>Shifrat sekrete nuk perputhen</li>";
	}
	if(strlen($error)>0){
		echo "<p>Klienti nuk u shtua per gabimet si vijojne:<ol>";
		echo $error."</ol>";
		echo "[ <a href=shtoklient_wireless.php>Provone perseri</a> ] ose";
		echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]";
		exit;
	}
	
	$sql1 = "insert into rm_users(username, groupid, acctype, password";
	$sql2 = "values ('$username', $grupi, $lloji, md5('$shifra1')";
			
	$sql1 .= ", usemacauth, firstname, lastname, company, address, city, mobile, taxid, srvid,
			 comment, enableuser, expiration, createdon, createdby) ";
	$sql2 .= ",  $usemacauth, '$emri', '$mbiemri', '$kompania', '$adresa', '$qyteti', '$mobil',
			 '$vatid', $paketa, '$koment', 1, date_add(now(), INTERVAL 2 day), date(now()), '$admin')";
	
	$query = $sql1 . $sql2;
	mysql_query($query) or die("<p> klienti nuk u ruajt $query</p>[ <a href=shtoklient_wireless.php>Provone perseri</a> ] ose [ <a href onclick=\"window.close()\">Mbylle dritaren </a> ]");
	
		$qry_check1 = "INSERT INTO radcheck(username, attribute, op, value) VALUES ('$username', 'Cleartext-Password', ':=', '$shifra1')";
		$qry_check2 = "INSERT INTO radcheck(username, attribute, op, value) VALUES ('$username', 'Simultaneous-Use', ':=', '1')";
		mysql_query($qry_check1) or die ('Ngecje te check1');
		mysql_query($qry_check2) or die ('Ngecje te check2');


	echo "<div align=center><p>Klienti $username u ruajt me sukses</p>";
	echo "<p><img src='images/iconspng/check-64.png' width=50 height=50></p>";
	echo "<p>[ <a href=shto.php>Regjistro tjetrin</a> ] ose ";
	echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]</p>";
}
else{
	/* 
	 * Prej ketu fillon forma per
	 * regjistrimin e klientit te ri
	 */
	$privilegj=11;
	include 'privilegj.php';
?>
<th scope="col"><a href=shtoklient.php>Back</a></th>
<h2>Novi korisnika (Wireless)</h2>
<form action='shtoklient_wireless.php' method=post name="forma">
<table border=0 style="border-collapse:separate;">
<tr>
	<td align=right class=raport>Ime ili MAC adresa:
	<td><input type=text name=username onkeyup="mundet(this.value, 'a_username.php?username=', 'lista');">&nbsp;<span id='lista'></span></td>
<tr>
	<td align=right class=raport class=raport>Lozinka:
	<td><input type=text name=shifra1>
<tr>
	<td align=right class=raport class=raport>Potvrda lozinke:
	<td><input type=text name=shifra2>
<tr>
	<td align="right" class=raport>Grupa:</td>
	<td><select name=grupi onchange="ndrysho()">
		<?php 
		$qry_grupi = "select groupid, groupname from rm_usergroups";
		$rez_grupi = mysql_query($qry_grupi) or die("<p>Ngecje te grupet</p>");
		while($grupi = mysql_fetch_row($rez_grupi)){
			echo "<option value=$grupi[0]>$grupi[1]</option>";
		}
		?>
		</select>  <font size=1 color=red><b><- Obavezno izabrati !<b></font>
<tr>
	<td align=right class=raport>Ime:
	<td><input type=text name=emri>
<tr>
	<td align=right class=raport>Prezime:
	<td><input type=text name=mbiemri>
<tr>
	<td align=right class=raport>Preduzece:
	<td><input type=text name=kompania>
<tr>
	<td align=right class=raport>Adresa:
	<td><input type=text name=adresa>
<tr>
	<td align=right class=raport>Grad:
	<td><input type=text name=qyteti>
<tr>
	<td align=right class=raport>Tel. Broj mobilnog telefona:
	<td><input type=text name=mobil>
<tr>
	<td align=right class=raport>PIB:
	<td><input type=text name=vatid>
<tr>
	<td align=right class=raport>Usluga:
	<td>
	<?php 
	$qry_paketa = "select srvid, srvname from rm_services where gentftp='0'";
	$qry_rez  = mysql_query($qry_paketa) or die('ngecje te paketat');
	echo "<select name=paketa>";
	while($rez = mysql_fetch_row($qry_rez)){
		echo "<option value=$rez[0] ";
		if($rez[1]=="Internet Pako Home 1") echo " selected ";
		echo ">$rez[1]</option>";
	}
	echo "</select>";
	?>
<tr>
	<td align=right class=raport>Napomena:
	<td><textarea name=koment cols=25 rows=4></textarea>
<tr>
	<td>
	<td><input type=submit id=submiti name=submit value=Dodavanje korisnika disabled>&nbsp;&nbsp;<input type=button value=" Otkazi " onclick="window.close()">
</table>
<?php
}
qkyqu();
?>
</body>