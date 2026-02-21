<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
		
	}
	
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	
	if(isset($_GET['id'])) {
		$admin_id_get = $_GET['id'];
	} else {
		exit("cantot get id");
	}
	if(isset($_GET['sh_id_prej'])) {
		$sh_id_prej = $_GET['sh_id_prej'];
	} else {
		exit("cantot get sh_id_prej");
	}
	if(isset($_GET['sh_id_deri'])) {
		$sh_id_deri = $_GET['sh_id_deri'];
	} else {
		exit("cantot get sh_id_deri");
	}
	if(isset($_GET['admin'])) {
		$admin_get = $_GET['admin'];
	} else {
		exit("cantot get admin");
	}

	
	//exit("sh_id_prej: $sh_id_prej | sh_id_deri: $sh_id_deri");
	//kyqu();
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<style>
td.reseller{
	background: url('../images/iconspng/globe.png') no-repeat scroll 1px 1px;
	background-size: 18px 18px;
	background-position: right center;
	font-size:11px;
	border-color:grey;
	padding-right:20px;
}
.raport{
	padding: 2px;
	padding-left: 5px;
	padding-right: 10px;
}
</style>
</head>
<div class=thate>
<div class=titull align=center>Lista e shpenzimeve <?php 

	echo "- $admin_get";
	 ?></div>
<?php
include 'funksionet.php';
$privilegj=28;
include 'privilegj.php';
?>

<?php 
	//$admin_get=$_GET["admin"];
	kyqu();
	
	

	echo "
	<table class=raport border=1>
	<tr>
		<th>Id
		<th>Shitesi
		<th>Pershkrimi
		<th>Vlera
		<th>Koha";
	$total=0.00;
	$qry_admin = 'select id, admin, koment, vlera, data_shpenz from fat_shpenzime where admin='.$admin_id_get.' and id >' . $sh_id_prej .' and id <=' . $sh_id_deri;
	$rezult = mysql_query($qry_admin) or die('Ngecje te adminat<br>'. $qry_admin);
	while($rez = mysql_fetch_row($rezult)){
		$total=$total+$rez[3];
		echo "<tr class=rend>";
		echo "<td class=raport align=center>$rez[0]";
		echo "<td class=raport align=center>$admin_get"; 
		echo "<td class=raport>$rez[2]";
		echo "<td class=raport align=right>$rez[3] &euro;";
		echo "<td class=raport align=center>$rez[4]";
	}
	echo "<tr class=rend>";
	echo "<td class=raport colspan=3 align=center><h3>Total</h3>";
	echo "<td class=raport align=right><h3>$total &euro;</h3>";
	echo "<td colspan=2 align=center>";


	?>
</div>