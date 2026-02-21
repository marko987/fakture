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

<body>
<div class=thate>
<div class=titull>Korisnicki kontrol panel</div>
<?php
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	$lloji 	  = $_POST['acctype'];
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
		$mac = $_POST['mac'];
	else $mac = "";
	
	if(isset($_POST['usemacauth']))	
		$usemacauth = $_POST['usemacauth'];
	else $usemacauth = 0;
	
	$ipmodecpe = $_POST['ipmodecpe'];
	if($ipmodecpe == 1)
		$poolidcpe = $_POST['poolidcpe'];
	if($ipmodecpe == 2)
		$staticipcpe = $_POST['staticipcpe'];
	
	$paketa = $_POST['paketa'];
	
	$query = "update rm_users set groupid='$grupi', acctype='$lloji', maccm='$maccm', ipmodecm='$ipmodecm', ipmodecpe='$ipmodecpe',
			usemacauth='$usemacauth', mac='$mac', srvid=$paketa";
	
	if($ipmodecm == 1){
		$query .= ", poolidcm='$poolidcm'";
		$staticipcm = $_POST['staticipcm'];
		
		include 'gjej_ip.php';
		$staticipcm = elire($poolidcm);
		$query .=", staticipcm='$staticipcm'";
	}
	if($ipmodecm == 2){
		$query .=", staticipcm='$staticipcm'";
	}
	if($ipmodecpe == 1){
		$query .= ", poolidcpe='$poolidcpe'";
		
		$staticipcpe = elire($poolidcpe);
		$query .=", staticipcpe='$staticipcpe'";
	}
	if($ipmodecpe == 2){
		$query .= ", staticipcpe='$staticipcpe'";
	}
	$query .= " where username='$username' limit 1";
	
	
	
	mysql_query($query) or die("<p> Klienti nuk u ndryshua!</p>[ <a href=kthe_kabllor.php>Provone perseri</a> ]");
	if($lloji == 6){
		$qry_check1 = "delete from radcheck where username='$username'";
		mysql_query($qry_check1);
		
		include 'x_log/reb_functions.php';
	}
	
	echo "<div align=center><p>Klienti $username u modifiku me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Mbrapa</a> ]";
}
else {
	$privilegj=12;
	include 'privilegj.php';
	$username=$_GET['user'];
	
	$qry_user = "select acctype, maccm, ipmodecm, poolidcm, staticipcm, mac, usemacauth, ipmodecpe, poolidcpe, staticipcpe, groupid
				from rm_users where username='$username' limit 1";
	$rez_user = mysql_query($qry_user) or die("Ngecje te klienti");
	$user = mysql_fetch_row($rez_user);

?>
<h2>Upravljanje korisnika <?php echo $username ;?></h2>
<form action=kthe_kabllor.php?user=<?php echo $username; ?> method=post name="forma">
<table border=0>
<tr>
	<td align="right" class=raport>Grupa:</td>
	<td><select name=grupi>
		<?php 
		$qry_grupi = "select groupid, groupname from rm_usergroups";
		$rez_grupi = mysql_query($qry_grupi) or die("<p>Ngecje te grupet</p>");
		while($grupi = mysql_fetch_row($rez_grupi)){
			echo "<option value=$grupi[0] ";
			if($grupi[0] == $user[10])
				echo " selected ";
			echo ">$grupi[1]</option>";
		}
		?>
		</select>
<tr>
<tr>
	<td align=right class=raport>Tip:
	<td><input type="radio" name="acctype" value="0" <?php if($user[0]==0) echo 'checked'; ?>>Wireless<br>
		<input type="radio" name="acctype" value="6" <?php if($user[0]==6) echo 'checked'; ?>>Kablovski
<tr>
	<td align=right class=raport>MAC adresa modema:  
	<td><input type=text name=maccm id="maccm" value='<?php echo $user[1];?>' onchange="control_mac()" onkeyup="mundet(this.value, 'a_mac.php?mac=', 'lista2');">&nbsp;<span id='lista2'></span>
<tr>
	<td align=right class=raport>IP adresa modema: 
	<td >
	<table border="0">
		<tr> 
			<td ><input type="radio" name="ipmodecm" value="1" <?php if($user[2]==1) echo 'checked';?>>IP pool</td>
			<td ><select name="poolidcm" id="select"> <?php 
							$qry_pool = "select id, name from rm_ippools";
							$rez_pool = mysql_query($qry_pool) or die('Ngecje te pool');
							while($pool = mysql_fetch_row($rez_pool)){
								if($user[3]==$pool[0])
									echo "<OPTION value='".$pool[0]."' selected>".$pool[1]."</OPTION>";
								else
									echo "<OPTION value='".$pool[0]."' >".$pool[1]."</OPTION>";
							}?>
				</select>
		</tr>
		<tr> 
			<td ><input type="radio" name="ipmodecm" value="2" <?php if($user[2]==2) echo 'checked';?>>Staticka IP adresa</td>
			<td ><input name="staticipcm" type="text" id="staticipcm" value='<?php echo $user[4];?>'></td>
		</tr>
	</table>
<tr> 
	<td align=right class=raport> MAC adresa CPE: </td>
	<td ><input name="mac" type="text" class="normal" id="mac" maxlength="17" value='<?php echo $user[5];?>' onkeyup="mundet(this.value, 'a_mac_cpe.php?mac=', 'lista3');">&nbsp;<span id='lista3'></span> 
		<input name="usemacauth" type="checkbox" id="usemacauth" value="1" <?php if($user[6]==1) echo 'checked';?>>Dozvola jedino ove MAC adrese
</tr>
<tr> 
	<td nowrap align=right class=raport>IP adresni mod CPE: </td>
	<td class="normal">
		<table width="100%" border="0">
			<tr> 
				<td ><input type="radio" name="ipmodecpe" value="0" <?php if($user[7]==0) echo 'checked';?>>NAS pool ili DHCP</td>
			</tr>
			<tr > 
				<td ><input type="radio" name="ipmodecpe" value="1" <?php if($user[7]==1) echo 'checked';?>>IP pool: 
				<select name="poolidcpe" class="normal" id="poolidcpe">
					<?php 
						$qry_pool = "select id, name from rm_ippools";
						$rez_pool = mysql_query($qry_pool) or die('Ngecje te pool');
						while($pool = mysql_fetch_row($rez_pool)){
							if($user[8]==$pool[0])
								echo "<OPTION value='".$pool[0]."' selected>".$pool[1]."</OPTION>";
							else
								echo "<OPTION value='".$pool[0]."'>".$pool[1]."</OPTION>";
						}
					?>
				</select>
				</td>
			</tr>
			<tr > 
				<td ><input type="radio" name="ipmodecpe" value="2" <?php if($user[7]==2) echo 'checked';?>>Staticka IP adresa: 
					<input name="staticipcpe" type="text" id="staticipcpe" value='<?php echo $user[9] ;?>'></td>
			</tr>
		</table></td>
</tr>
<tr>
	<td align=right><font face=verdana size=2>Usluga:
	<td><?php
		$querypaketaklientit = "select srvid from rm_users where username='".$username."'";
		$resultpaketaklientit = mysql_query($querypaketaklientit) or die('Ngecje te paketa e klientit');
		$paketaklientit = mysql_fetch_row($resultpaketaklientit);
					
		$querypaketa = "select srvid, srvname from rm_services";
		$resultpaketa = mysql_query($querypaketa) or die('Gabime tek paketat');
				
		echo "<select name=paketa id=paketa onchange=\"business();\">";
		while($paketat = mysql_fetch_row($resultpaketa)){
		echo "<option value=$paketat[0]";
		if($paketat[0] == $paketaklientit[0])
			echo " selected >".$paketat[1];
		else
			echo ">".$paketat[1];
		}
		echo "</select>"; ?>
<tr><td><td>&nbsp;
<tr>
	<td>
	<td><input type=submit name=submit value=' Sacuvaj '>
</table>
<?php
echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Nazad</a> ]</p>";
}
qkyqu();
?>
</div>
</body>