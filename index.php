<?php 
	session_start();
	session_unset();
	include 'funksionet.php';

	if (isset($_POST['submit'])){
		kyqu();		
		$emri = $_POST['emri'];
		$pasi = $_POST['pasi'];
		$emri = pastro($emri);
		$pasi = pastro($pasi);
		$query = "select id, username, shifra from fat_admin where username='$emri' and shifra=md5('$pasi') and lloji=0";
		$result = mysql_query($query) or die("gabime ne sql $query");
		$seanca = mysql_fetch_row($result);
		if(mysql_num_rows($result)>0){
			$_SESSION['login'] = "po";
			$_SESSION['id'] = $seanca[0];
			$_SESSION['admin'] = $seanca[1];
			header("Location: faturimi.php");
		}
		qkyqu();
	}
?>
<head>
<title>Evidencija racuna</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
td {padding:5px 15px;}
hr {
width:100%;
color:grey;
background-color:grey;
border:1px;
height:1px;
}
</style>
<link rel="stylesheet" type="text/css" href="stili_login.css">
</head>
<body>
<br><br><br><br>
<table border=0 align=center>
<tr><td>
<div class=divi><div class=titulli>Administratorski kontrol panel</div>
<div class=kontenti>
<form action=index.php method=post>
<table style="border-collapse:collapse; border-width:0px; border-color:grey; border-style:solid">
	<tr>
		<td colspan=2 align=center valign=center><br><img src="images/netgames2.png" width=205 height=60><br><br></td>
	</tr>
	<tr>
		<td align=right height=30><font face=verdana size=2> Ime menadzera:</td>
		<td> <input autofocus type=text name=emri size=20></td>
	</tr>
	<tr>
		<td align=right height=30><font face=verdana size=2> Sifra: </td>
		<td><input type=password name=pasi size=20> </td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td> <input type=submit value=Prijava name=submit></td>
</form>
</table>
</font>
</div>
</div>
</td></tr></table>
</body>
<?php
function kodo($diqka){
    $ctx = hash_init('md5');
    hash_update($ctx, $diqka);
    return hash_final($ctx);
}
?>
