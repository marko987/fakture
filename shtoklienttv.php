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
<script type="text/javascript">
	function mundet(str){
		if (str.trim().length < 4){
			document.getElementById("lista").innerHTML="<img src=images/iconspng/delete_2.png width=18 height=18>";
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
				document.getElementById("lista").innerHTML=xmlhttp.responseText;
			}
		}
		xmlhttp.open("GET","a_username.php?username="+str,true);
		xmlhttp.send();
	}
</script>
</head>
<body style="padding:10;">
[ <a href=shtoklient.php>Shto klient te internetit</a> ] [ Shto klient per TV ]<br>
<?php
if(isset($_POST['submit'])){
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
	
	if(isset($_POST['shteti']))
		$shteti  = $_POST['shteti'];
	else $shteti = " ";
	
	if(isset($_POST['mobil']))
		$mobil   = $_POST['mobil'];
	else $mobil = " ";
	
	if(isset($_POST['email']))
		$email   = $_POST['email'];
	else $email = " ";
	
	if(isset($_POST['vatid']))
		$vatid   = $_POST['vatid'];
	else $vatid = " ";
	
	if(isset($_POST['koment']))
		$koment  = $_POST['koment'];
	else $koment = " ";
			
	$query = "insert into fat_tvusers(username, firstname, lastname, company, address, city, state, mobile, email, taxid,
			 comment, expiration, createdon, createdby)
			 values (lower(concat('tv_', '$emri', '$mbiemri')), '$emri', '$mbiemri', '$kompania', '$adresa', '$qyteti', '$shteti', '$mobil',
			 '$email', '$vatid', '$koment', date_add(now(), INTERVAL 2 day), date(now()), '$admin')";
	
	mysql_query($query) or die("<p> klienti nuk u ruajt $query</p>[ <a href=shtoklient.php>Provone perseri</a> ] ose [ <a href onclick=\"window.close()\">Mbylle dritaren </a> ]");
	
	echo "<div align=center><p>Klienti $emri $mbiemri u ruajt me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a href=shtoklient.php>Regjistro tjetrin</a> ] ose ";
	echo " [ <a href onclick=\"window.close()\">Mbylle dritaren</a> ]</p>";
}
else {
	$privilegj=11;
	include 'privilegj.php';
?>
<h2>Regjistrimi i klientit te ri per TV</h2>
<br>
<form action=shtoklienttv.php method=post>
<table border=0>
<!--<tr>
	<td align=right class=raport>Emri ose MAC adresa:
	<td><input type=text name=username onkeyup="mundet(this.value)">&nbsp;<span id=lista></span></td>-->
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
	<td align=right class=raport>Shteti:
	<td><input type=text name=shteti>
<tr>
	<td align=right class=raport>Tel. Mobil:
	<td><input type=text name=mobil>
<tr>
	<td align=right class=raport>Email:
	<td><input type=text name=email>
<tr>
	<td align=right class=raport>TVSH/NR Fiskal:
	<td><input type=text name=vatid>
<tr>
	<td align=right class=raport>Koment:
	<td><textarea name=koment cols=25 rows=6></textarea>
<tr>
	<td>
	<td><input type=submit name=submit value=Ruaj>&nbsp;&nbsp;<input type=button value=" Mbylle " onclick="window.close()">
</table>
<?php
}
qkyqu();
?>
</body>