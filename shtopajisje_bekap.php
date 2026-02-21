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
<script language="JavaScript" src=skripta.js></script>
<script language="JavaScript" src=excelskripta.js></script>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<div class=thate>
<div class=titull>Regjistrimi i pajisjes</div>
<body style="padding:0;">
<?php
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	$emri 	  = $_POST['emri'];
	$seriali  = $_POST['seriali'];
	$pershkrimi = $_POST['pershkrimi'];
	$kaucion    = $_POST['kaucion'];
	$data_marr = todate($_POST['data_marrjes']);
	$koment    = $_POST['koment'];

	if(isset($_GET['data_marrjes']))
		$qry = "insert into fat_pajisjet(username, emri, seriali, pershkrimi, kaucion, data_marrjes, koment, admin)
			values('$username', '$emri', '$seriali', '$pershkrimi', '$kaucion', '$data_marr', '$koment', '$adminid')";
	else
		$qry = "insert into fat_pajisjet(username, emri, seriali, pershkrimi, kaucion, data_marrjes, koment, admin)
			values('$username', '$emri', '$seriali', '$pershkrimi', '$kaucion', date(now()), '$koment', '$adminid')";
	
	mysql_query($qry) or die("<p>Pajisja nuk u ruajt $qry</p>[ <a href=shtopajisje.php?user=$username >Provone perseri</a> ] 
				ose [ <a href=listafaturav.php?user=$username > <-Kthehu mbrapa</a> ]");
	
	echo "<div align=center><p>Pajisja u regjistrua me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a href=listapajisjev.php?username=$username >Pajisjet</a> ]"; 
	echo " ose [ <a href=listafaturav.php?user=$username >Faturat</a> ]</p>";
}
else {
$username = $_GET['user'];

$privilegj=51;
include 'privilegj.php';
?>
<p>[ <a href=listapajisjev.php?username=<?php echo $username; ?>><- Mbrapa</a> ]
<h2>Regjistrimi i pajisjes per <?php echo $username; ?></h2>
<br>
<form action=shtopajisje.php?user=<?php echo $username; ?> method=post>
<table border=0>
<tr>
	<td align=right>Klienti:
	<td><?php echo $username; ?></td>
<tr>
	<td align=right>Emri pajisjes:
	<td><input type=text name="emri">
<tr>
	<td align=right>Seriali:
	<td><input type=text name=seriali>
<tr>
	<td align=right>Pershkrimi:
	<td><textarea name=pershkrimi rows=6 cols=25></textarea>
<tr>
	<td align=right>Kaucion:
	<td><input type=text name=kaucion>&nbsp;<font color=red><b>&euro;</b></font>
<tr>
	<td align=right>Data marrjes:
	<td ><input type=text name=data_marrjes class=kalendar onclick="displayDatePicker('data_marrjes', false, 'dmy', '.');" readonly>
<tr>
	<td align=right>Koment:
	<td><textarea name=koment rows=6 cols=25 placeholder="Mund te mos plotesohet"></textarea>
<tr>
	<td>
	<td><input type=submit name=submit value=" Ruaj ">
</table>
<?php
echo "[ <a href=listapajisjev.php?username=$username><- Mbrapa</a> ]";
}
qkyqu();
?>
</div>
</body>