<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
		
	}
	
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	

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

.input_shuma{
	width:80px;
	left-margin:0px;
	border: 0px;
	padding:2px;
	#background : #e1e1e1;
	caret-color: transparent;
	cursor: default;
	text-align: center;
}
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
</style>
</head>

<div class=thate>


		
<?php
if(isset($_POST['ruaj'])){
	include 'funksionet.php';
	kyqu();
	$pershkrimi = $_POST['pershkrimi'];
	$vlera = $_POST['vlera'];
	$id_shpenz = $_POST['id_shpenz'];
	
	$qry = "update fat_shpenzime set vlera='$vlera', koment='$pershkrimi'  where id=$id_shpenz";
	mysql_query($qry) or die(mysql_error());
	echo "<div class=titull align=center>Editimi u ruajt</div>
		<table class=raport border=1>
		<tr>
		<th>Id
		<th>Shitesi
		<th>Pershkrimi
		<th>Vlera
		<th>Koha
	";
	
	$qry_admin = "select id, admin, koment, vlera, data_shpenz from fat_shpenzime where id=$id_shpenz";
	$rezult = mysql_query($qry_admin) or die('Ngecje te adminat');
	while($rez = mysql_fetch_row($rezult)){
		$total=$total+$rez[3];
		echo "<tr class=rend>";
		echo "<td class=raport align=center>$rez[0]";
		echo "<td class=raport align=center>$admin_get"; 
		echo "<td class=raport>$rez[2]";
		echo "<td class=raport align=right>$rez[3] &euro;";
		echo "<td class=raport align=center>$rez[4]";
	}
	
}
else {
	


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
	


	if(isset($_GET['id_shpenz'])) {
		$id_shpenz = $_GET['id_shpenz'];
	} else {
		exit("cantot get id");
	}

	
	echo "
	<div class=titull align=center>Edito shpenzimin me numer - $id_shpenz</div>
	<table class=raport border=1>
	<tr>
		<th>Id
		<th>Shitesi
		<th>Pershkrimi
		<th>Vlera
		<th>Koha
		<th width=20>
	";

include 'funksionet.php';
$privilegj=28;
include 'privilegj.php';

	kyqu();
	$last_transfer = mysql_result(mysql_query("SELECT id FROM fat_transferet where admin=$admin_id_get and transfered='1' order by id DESC LIMIT 1"),0);
	$shpenzim_id_prej = mysql_result(mysql_query("SELECT shpenzim_id_deri FROM fat_transferet where admin=$admin_id_get and transfered='1' and id=$last_transfer LIMIT 1"),0);
	if (is_numeric($shpenzim_id_prej)) { }
	 else {		$shpenzim_id_prej=0;	 }
	 
	echo"<form name=edit_shpenzimet action=edit_shpenzimet.php method=post>";
	$qry_admin = "select id, admin, koment, vlera, data_shpenz from fat_shpenzime where admin=$admin_id_get and id>$shpenzim_id_prej and id=$id_shpenz";
	$rezult = mysql_query($qry_admin) or die('Ngecje te adminat');
	while($rez = mysql_fetch_row($rezult)){
		$total=$total+$rez[3];
		echo "<tr class=rend>";
		echo "<td class=raport align=center>$rez[0]";
		echo "<input hidden readonly $id_shpenz class=input_dis type=text name=id_shpenz  value=$id_shpenz ></input>";
		echo "<td class=raport align=center>$admin_get"; 
		echo "<td class=raport>				<textarea rows=4 cols=30 name=pershkrimi type=text>$rez[2]</textarea>";
		echo "<td class=raport align=right> <input class=input_shuma name=vlera value=$rez[3] type=number step=any></input> &euro;";
		echo "<td class=raport align=center>$rez[4]";
		echo "<td class=raport align=center>";
		echo "<input type=submit name=ruaj value='ruaj'></input>";
	}
	echo"</form>";
}
?>