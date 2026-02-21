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
	if(isset($_GET['admin'])) {
		$admin_get = $_GET['admin'];
	} else {
		exit("cantot get admin");
	}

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
	
	
if($admin_id_get>0){
	echo "
	<table class=raport border=1>
	<tr>
		<th>Id
		<th>Shitesi
		<th>Pershkrimi
		<th>Vlera
		<th>Koha
		<th width=20> Edit";
	$total=0.00;
	$last_transfer = mysql_result(mysql_query("SELECT id FROM fat_transferet where admin=$admin_id_get and transfered='1' order by id DESC LIMIT 1"),0);
	
	$shpenzim_id_prej = mysql_result(mysql_query("SELECT shpenzim_id_deri FROM fat_transferet where admin=$admin_id_get and transfered='1' and id=$last_transfer LIMIT 1"),0);
	if (is_numeric($shpenzim_id_prej)) { }
	 else {		$shpenzim_id_prej=0;	 }
	
	$qry_admin = "select id, admin, koment, vlera, data_shpenz from fat_shpenzime where admin=$admin_id_get and id>$shpenzim_id_prej";
	$rezult = mysql_query($qry_admin) or die('Ngecje te adminat');
	while($rez = mysql_fetch_row($rezult)){
		$total=$total+$rez[3];
		echo "<tr class=rend>";
		echo "<td class=raport align=center>$rez[0]";
		echo "<td class=raport align=center>$admin_get"; 
		echo "<td class=raport>$rez[2]";
		echo "<td class=raport align=right>$rez[3] &euro;";
		echo "<td class=raport align=center>$rez[4]";
		echo "<td class=raport align=center><a href=edit_shpenzimet.php?id_shpenz=$rez[0]&id=$admin_id_get&admin=$admin_get><img src=images/iconspng/pencil.png hegiht=20 width=20 title='Ndrysho ne perpunim'></a>";
	}
	echo "<tr class=rend>";
	echo "<td class=raport colspan=3 align=center><h3>Total</h3>";
	echo "<td class=raport align=right><h3>$total &euro;</h3>";
	echo "<td colspan=2 align=center>";

}
else{
	echo "
	<table class=raport border=1>
	<tr>
		<th>Id
		<th>Shitesi
		<th>Pershkrimi
		<th>Vlera
		<th>Koha]";
	$qrt_shitesi = "select id, username from fat_admin order by username";
	$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
	while($rez = mysql_fetch_row($rzt_shitesi)){
		
		$id_adm=$rez[0];
		$emri=$rez[1];
		
		$last_transfer = mysql_result(mysql_query("SELECT id FROM fat_transferet where admin=$id_adm and transfered='1' order by id DESC LIMIT 1"),0);
		$shpenzim_id_prej = mysql_result(mysql_query("SELECT shpenzim_id_deri FROM fat_transferet where admin=$id_adm and transfered='1' and id=$last_transfer LIMIT 1"),0);
		if (is_numeric($shpenzim_id_prej)) { }
		else {		$shpenzim_id_prej=0;	 }
		
		$qry_admin = "select id, admin, koment, vlera, data_shpenz from fat_shpenzime where admin=$id_adm and id>$shpenzim_id_prej";
		$rezult = mysql_query($qry_admin) or die('Ngecje te adminat');
		while($rez = mysql_fetch_row($rezult)){
		$total=$total+$rez[3];
		echo "<tr class=rend>";
		echo "<td class=raport align=center>$rez[0]";
		echo "<td class=raport align=center>$emri"; 
		echo "<td class=raport>$rez[2]";
		echo "<td class=raport align=right>$rez[3] &euro;";
		echo "<td class=raport align=center>$rez[4]";
		}
	}
	echo "<tr class=rend>";
	echo "<td class=raport colspan=3 align=center><h3>Total</h3>";
	echo "<td class=raport align=right><h3>$total &euro;</h3>";
	echo "<td colspan=1 align=center>";
}
	

	?>
</div>