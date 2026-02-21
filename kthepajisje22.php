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
<script language="JavaScript" src=skripta.js></script>
<script language="JavaScript" src=excelskripta.js></script>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<div class=thate>
<div class=titull>Kthimi i pajisjes</div>
<body>
<?php
$privilegj=54;
include 'privilegj.php';
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	$id	      = $_GET['id'];
	
	$kaucion_kthim = $_POST['kaucion_kthim'];
	$koment = $_POST['koment'];	
	
	$qry = '';
	if(isset($_POST['data_kthimit'])){
		$data_kthimit  = todate($_POST['data_kthimit']);
		$qry = "update fat_pajisjet set data_kthimit='$data_kthimit', pranoi=$adminid, kaucion_kthim = '$kaucion_kthim', koment='$koment' where id=$id";
	}
	else {
		$qry = "update fat_pajisjet set data_kthimit=date(now()), pranoi=$adminid, kaucion_kthim = '$kaucion_kthim', koment='$koment' where id=$id";
	}
	mysql_query($qry) or die("<p>Kthimi nuk u be!</p>[ <a href=listapajisjev.php?user=$username >Provone perseri</a> ] 
				ose [ <a href=listafaturav.php?user=$username > <-Kthehu mbrapa</a> ]");
	
	echo "<div align=center><p>Kthimi u be me sukses!</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a href=listapajisjev.php?username=$username >Pajisjet</a> ]"; 
	echo " ose [ <a href=listafaturav.php?user=$username >Faturat</a> ]</p>";
}
else {
$username = $_GET['user'];
$id 	  = $_GET['id'];
?>
<p>[ <a href=listapajisjev.php?username=<?php echo $username; ?>><- Mbrapa</a> ]
<h2>Kthimi i pajisjes per <?php echo $username; ?></h2>
<p>Klienti kthen pajisjen dhe merr kaucionin komplet ose pjeserisht.</p>
<?php
$query = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.pershkrimi, fat_pajisjet.data_marrjes,
		fat_admin.username, fat_pajisjet.koment, fat_pajisjet.kaucion 
		from fat_pajisjet left join fat_admin
		on fat_pajisjet.admin = fat_admin.id
		where fat_pajisjet.id=$id";
$rezult = mysql_query($query) or die("ngecje te pajisja");
$r = mysql_fetch_row($rezult); ?>
<form action=kthepajisje.php?user=<?php echo $username; ?>&id=<?php echo $id; ?> method=post>
<table border=0>
<tr>
	<td >Klienti:
	<td><b><?php echo $username; ?></td>
<tr >
	<td >Emri pajisjes:
	<td><b><?php echo $r[2]; ?>
<tr >
	<td >Seriali:
	<td><b><?php echo $r[3]; ?>
<tr >
	<td >Pershkrimi:
	<td><b><?php echo $r[4]; ?>
<tr >
	<td >Data marrjes:
	<td><b> <?php echo data($r[5]); ?>
<tr >
	<td >Kaucion: 
	<td ><b><?php echo $r[8]; ?> &euro;
<tr >
	<td >Kaucioni qe kthehet:
	<td><b><input type=text name=kaucion_kthim value='<?php echo $r[8]; ?>'>
<tr >
	<td >Data Kthimit:
	<td ><input type=text name=data_kthimit class=kalendar readonly onclick="displayDatePicker('data_kthimit', false, 'dmy', '.');">
<tr >
	<td >Koment:
	<td><textarea name=koment rows=4 cols=25><?php echo $r[7];?></textarea>
<tr >
	<td><td>&nbsp;
<tr >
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