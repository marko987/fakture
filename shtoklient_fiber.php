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
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<script>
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
function radia(vlera){
	if(vlera==0){
        document.forma.maccm.value = '';
        document.forma.maccm.disabled = true;
		document.getElementById('lista2').innerHTML="";
	}
	else{
        document.forma.maccm.disabled = false;
		var str = document.getElementById('maccm').value;
		var phpja = 'a_mac.php';
		var divi = 'lista2';
		mundet(str, phpja, divi);
	}
}
function radia(vlera){
	if(vlera==0){
        document.forma.maccm.value = '';
        document.forma.maccm.disabled = true;
		document.getElementById('lista3').innerHTML="";
	}
	else{
        document.forma.maccm.disabled = false;
		var str = document.getElementById('mac').value;
		var phpja = 'a_mac_cpe.php';
		var divi = 'lista3';
		mundet(str, phpja, divi);
	}
}
</script>
</head>
<body onload="setup()">

<script src="JavaScriptUtil.js"></script>
<script src="InputMask.js"></script>
<script language="JavaScript">
<!--
    function setup() {
        var custom2Mask = new InputMask("__:__:__:__:__:__", "maccm");
		var custom2Mask = new InputMask("__:__:__:__:__:__", "mac");
    }

</script>
</body>
<body style="padding:0px 5px 0px 5px;">
<?php
/* 
 * Pjesa ku regjistrohet klienti i ri
 * pasi te jen dergu shenimet e tij me submit
 */
	$lloji = '0';
	$usertype = '3';
if(isset($_POST['submit'])){
	$username = $_POST['username'];
	$usertype 	  = $_POST['usertype'];
	$shifra1  = $_POST['shifra1'];
	$grupi    = $_POST['grupi'];
	
	if(isset($_POST['maccm']))
		$maccm = $_POST['maccm'];
	else $maccm = " ";

	$ipmodecm = $_POST['ipmodecm'];
	if($ipmodecm == 1)
		$poolidcm = $_POST['poolidcm'];
	if($ipmodecm == 2)
		$staticipcm = $_POST['staticipcm'];
	if(isset($_POST['mac']))
		$macaddr = $_POST['mac'];
	else $macaddr = " ";
	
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
	
	if(isset($_POST['email']))
		$email   = $_POST['email'];
	else $email = " ";
	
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
	
	/*if($lloji == 6){
		if(strlen(trim($maccm))!=17)
			$error .="<li>Macadresa e modemit eshte dhene gabim</li>";
		else {
			$qry_maccm = "select maccm, username from rm_users where maccm='$maccm'";
			$rez_maccm = mysql_query($qry_maccm) or die("<p>Ngecje te macc adresa");
			$num_rows = mysql_num_rows($rez_maccm);
			if($num_rows > 0){
				$old_macc = mysql_fetch_row($rez_maccm);
				$error .= "<li>Macadresa <b>$maccm</b> gjindet te klienti <b>$old_macc[1]</b>";
			}	
		}	
	}*/
	if(strlen($error)>0){
		echo "<p>Klienti nuk u shtua per gabimet si vijojne:<ol>";
		echo $error."</ol>";
		echo "[ <a href=shtoklient_fiber.php>Provone perseri</a> ] ose";
		echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]";
		exit;
	}
	
	$sql1 = "insert into rm_users(username, groupid, acctype, password, ipmodecm, usertype";
	$sql2 = "values ('$username', $grupi, $lloji, md5('$shifra1'),$ipmodecm, $usertype";
			
	if($ipmodecm == 1){
		$sql1 .= ",poolidcm ";
		$sql2 .= ",$poolidcm ";
		
		include 'gjej_ip.php';
		$staticipcm = elire($poolidcm);
		//$sql1 .= ",staticipcm ";
		//$sql2 .= ",'$staticipcm' ";	
	}
	if($ipmodecm == 2){
		//$sql1 .= ",staticipcm ";
		//$sql2 .= ",'$staticipcm' ";
	}
	
	$sql1 .= ", mac, usemacauth, firstname, lastname, company, address, city, mobile, email, taxid, srvid,
			 comment, enableuser, expiration, createdon, createdby) ";
	$sql2 .= ", '$macaddr', $usemacauth, '$emri', '$mbiemri', '$kompania', '$adresa', '$qyteti', '$mobil',
			 '$email', '$vatid', $paketa, '$koment', 1, date_add(now(), INTERVAL 2 day), date(now()), '$admin')";
	
	$query = $sql1 . $sql2;
	mysql_query($query) or die("<p> klienti nuk u ruajt $query</p>[ <a href=shtoklient_fiber.php>Provone perseri</a> ] ose [ <a href onclick=\"window.close()\">Mbylle dritaren </a> ]");
	
	if($lloji == 0){
		$qry_check1 = "INSERT INTO radcheck(username, attribute, op, value) VALUES ('$username', 'Cleartext-Password', ':=', '$shifra1')";
		$qry_check2 = "INSERT INTO radcheck(username, attribute, op, value) VALUES ('$username', 'Simultaneous-Use', ':=', '1')";
		mysql_query($qry_check1) or die ('Ngecje te check1');
		mysql_query($qry_check2) or die ('Ngecje te check2');
	}	
	echo "<div align=center><p>Klienti $username u ruajt me sukses</p>";
	echo "<p><img src='images/iconspng/check-64.png' width=50 height=50></p>";
	echo "<p>[ <a href=shtoklient_fiber.php>Regjistro tjetrin</a> ] ose ";
	echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]</p>";
	
	// Shkruj ne radius IP_TV
	if($usertype == 3 || $usertype == 4)
		include 'shkruj_local.php';
	
	// Shkruj ne Stalker
	if($usertype == 3 || $usertype == 4)
	include 'shkruj_stalker.php';

	//if($iptv == 6)
	//echo "<p><img src='http://10.2.2.200/reb_functions.php' width=1 height=1></p><p>Rebuild success";

	
	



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
<h2>Regjistrimi i klientit te ri ne FiberNET</h2>
<form action='shtoklient_fiber.php' method=post name="forma">
<table border=0 style="border-collapse:separate;">
<tr>
	<td align=right class=raport>Emri ose MAC adresa:
	<td><input type=text name=username onkeyup="mundet(this.value, 'a_username_iptv.php?username=', 'lista');">&nbsp;<span id='lista'></span></td>
<tr>
	<td align=right class=raport>Lloji:
	<td><input type="radio" name="usertype" value="3" checked onchange="radia(this.value);">Internet + IPTV<br>
		  <input type="radio" name="usertype" value="2" onchange="radia(this.value);">Vetem Internet<br>
		  <input type="radio" name="usertype" value="4" onchange="radia(this.value);">Vetem IPTV
<tr>
	<td align=right class=raport class=raport>Shifra:
	<td><input type=text name=shifra1>
<tr>
	<td align=right class=raport>MAC adresa e reseverit: 
	<td><input type="text" name="maccm" id="maccm" onkeyup="mundet(this.value, 'a_mac_2.php?mac=', 'lista2');">&nbsp;<span id='lista2'></span></td>
<tr>
	<td align=right class=raport>Pool:
	<td >
	<table border="0">
		<tr> 
			<td ><input type="radio" name="ipmodecm" value="1" checked></td>
			<td ><select name="poolidcm" id="select"> <?php 
							$qry_pool = "select id, name from rm_ippools";
							$rez_pool = mysql_query($qry_pool) or die('Ngecje te pool');
							while($pool = mysql_fetch_row($rez_pool)){
								echo "<OPTION value=$pool[0]";
								if($pool[1]=="IPTV") echo " selected ";
								echo ">$pool[1]</OPTION>";
							}?>
				</select>
		</tr>
	</table>
<tr>
	<td align="right" class=raport>Grupi:</td>
	<td><select name=grupi>
		<?php 
		$qry_grupi = "select groupid, groupname from rm_usergroups";
		$rez_grupi = mysql_query($qry_grupi) or die("<p>Ngecje te grupet</p>");
		while($grupi = mysql_fetch_row($rez_grupi)){
			echo "<option value=$grupi[0]>$grupi[1]</option>";
		}
		?>
		</select>  <font size=1 color=red><b><- Ndryshoje patjeter !<b></font>
<tr>
	<td align=right class=raport>Emri:
	<td><input type=text name=emri>
<tr>
	<td align=right class=raport>Mbiemri:
	<td><input type=text name=mbiemri>
<tr>
	<td align=right class=raport>Kompania:
	<td><input type=text name=kompania>
<tr>
	<td align=right class=raport>Adresa:
	<td><input type=text name=adresa>
<tr>
	<td align=right class=raport>Qyteti:
	<td><input type=text name=qyteti>
<tr>
	<td align=right class=raport>Tel. Mobil:
	<td><input type=text name=mobil>
<tr>
	<td align=right class=raport>Paketa:
	<td>
	<?php 
	$qry_paketa = "select srvid, srvname from rm_services";
	$qry_rez  = mysql_query($qry_paketa) or die('ngecje te paketat');
	echo "<select name=paketa>";
	while($rez = mysql_fetch_row($qry_rez)){
		echo "<option value=$rez[0] ";
		if($rez[1]=="FIBERNET20 + IPTV") echo " selected ";
		echo ">$rez[1]</option>";
	}
	echo "</select>";
	?>
<tr>
	<td align=right class=raport>Koment:
	<td><textarea name=koment cols=25 rows=4></textarea>
<tr>
	<td>
	<td><input type=submit id=submiti name=submit value=Ruaj>&nbsp;&nbsp;<input type=button value=" Mbylle " onclick="window.close()">
</table>
<?php
}
qkyqu();
?>
</body>
