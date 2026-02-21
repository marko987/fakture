<!DOCTYPE html>
<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	if($admin == 'ardiankurteshi' || $admin == 'adelinagashi' || $admin == 'admin' || $admin=='agon'){}
	else
		header("Location: index.php");
?>
<html>
<head>
	<title>Raportet</title>
	<meta charset='utf-8'>
	<link rel="stylesheet" type="text/css" href="stili.css" />
	<script language="JavaScript" src=skripta.js></script>
	<script language="JavaScript" src=js_logoff.js></script>
	<style>
		table{
			border-color: grey;
		}
		tr.rend1{
			background-color: lightgreen;
		}
	</style>
	<script>
    function highlight(objekti, vlera){
    	var e = document.getElementById(vlera);
    	var prej = document.getElementById("prej").value;
		var deri = document.getElementById("deri").value;
		var shto = 0;

       	if(objekti.checked == true){
        	e.setAttribute("class", "rend1");
        	shto = 1;
       	}
       	else {
       		e.setAttribute("class", "rend");
       		shto = 0;
       	}
       	if (window.XMLHttpRequest){
				xmlhttp=new XMLHttpRequest();
			}
			xmlhttp.onreadystatechange=function(){
				if (xmlhttp.readyState==4 && xmlhttp.status==200){
		    		//rez = JSON.parse(xmlhttp.responseText);
				    document.getElementById("total_pagesa").innerHTML = xmlhttp.responseText;
					//document.getElementById("total_eshte").value = rez.kaucioni;
    			}
  			}
			xmlhttp.open("GET","a_eshte.php?id="+vlera+"&prej="+prej+"&deri="+deri+"&shto="+shto, true);
			xmlhttp.send();
    }
    </script>
</head>
<?php 
	include 'funksionet.php';
	kyqu();
?>
<body onload="logoff()">

<?php 

forma();
if(isset($_GET['cont']))
	raport();

function forma(){ 
	$adminid = $_SESSION['id'];
	$privilegj=33;
	include 'privilegj.php';
	
	$shitesi="";
	if(isset($_POST['submit'])){
		$shitesi = $_POST['shitesi'];
	}
	?>
		<h2>Forma</h2>
	<form name=forma method="POST" action='eshte.php?cont=raport'>
	<table border="0">
	<tr>
		<td>Shitesi: </td>
		<td>
			<select name=shitesi>
			<?php
			$qrt_shitesi = "select id, username from fat_admin order by username";
			$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
			echo "<option value='any'>-Te gjithe-</option>";
			while($rez = mysql_fetch_row($rzt_shitesi)){
				echo "<option value=$rez[0] ";
				if($shitesi==$rez[0]) echo " selected ";
				echo "> $rez[1] </option>";
			} ?>
			</select>
		</td>
	</tr>
	<tr>
		<td>Prej: 
		<td><input type="text" class="kalendar" name="T1" size="20" readonly onclick="displayDatePicker('T1', false, 'dmy', '.');">
	<tr>
		<td>Deri:
		<td><input type="text" class="kalendar" name="T2" size="20" readonly onclick="displayDatePicker('T2', false, 'dmy', '.');">
		</td>
	<tr>
	  <td>&nbsp;</td>
	  <td><input type="submit" value="Kerko" name="submit">
			<input type="reset" value="Pastro" name="reset"></font></td>
	</tr>
</table>
</form>
<?php }

function raport(){
	echo "<h2>Raporti</h2>";
	$totali = 0;
	$totali_eshte = 0;
	$shitesi = $_POST['shitesi'];
    $prej = todate($_POST['T1']);
	$deri = todate($_POST['T2']);
	echo "<input type=hidden name=prej value='".$prej."' id='prej'>";
	echo "<input type=hidden name=deri value='".$deri."' id='deri'>";
	if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
			"order by fat_faturat.id";
			
    $result = mysql_query($query) or die ("gabime ne perzgjedhje $query"); ?>
    <table border=1 width=1000>
    <tr>
	    <th></th>
	    <th>ID</th>
	    <th>Klienti</th>
	    <th>Admin</th>
	    <th>Prej</th>
	    <th>Deri</th>
	    <th>Data pag.</th>
	    <th>Pershkrimi</th>
	    <th>Pako</th>
	    <th>Vlera</th>
    <?php
		while ($rez = mysql_fetch_row($result)){ 
			if($rez[9] == 1){
				echo "<tr class='rend1' id='". $rez[0]."'>";
				$totali_eshte += $rez[7];
			}
			else
				echo "<tr class='rend' id='". $rez[0]."'>";
			?>
			<td class="raport"><input type=checkbox onclick="highlight(this, this.value);" value=<?php echo $rez[0]; if($rez[9] == 1) echo " checked"; ?>> 
			<td class="raport"><?php echo $rez[0]; ?>
			<td class="raport"><?php echo $rez[1]; ?>
			<td class="raport"><?php echo $rez[2]; ?>
			<td class="raport"><?php echo data($rez[3]); ?>
			<td class="raport"><?php echo data($rez[4]); ?>
			<td class="raport"><?php echo data($rez[5]); ?>
			<td class="raport"><?php echo $rez[6]; ?>
			<td class="raport"><?php echo $rez[8]; ?>
			<td class="raport" align=right>&nbsp;<?php echo $rez[7]."</td>"; $totali += $rez[7]; 
		} ?>&nbsp;
		<tr class=rend>
			<td class=raport colspan="8">
			<td class=raport align=right bgcolor="lightgreen"><b>Totali:</b></td>
			<td class=raport bgcolor="lightgreen"><b><div id='total_pagesa'><?php echo $totali_eshte; ?></div></b></td>
		<tr class=rend>
			<td class=raport colspan="8">
			<td class=raport align=right><b>Totali:</b></td>
			<td class=raport ><b><?php echo number_format($totali, 2)." €"; ?></b></td>
	</table>
	
	<?php
	$qry_1 = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.kaucion, 'Kaucion', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses between '$prej' and '$deri' and me_kaucion=1 ";
	if($shitesi != 'any')
		$qry_1 .= " and fat_pajisjet.admin=$shitesi ";

	$qry_2= "union 
			select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.aktivizim_vlera, 'Aktivizim', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses between '$prej' and '$deri' and me_aktivizim=1";
	if($shitesi != 'any')
		$qry_2 .= " and fat_pajisjet.admin=$shitesi";

	$qry_pajisje = $qry_1 . $qry_2;
	$rez_pajisje = mysql_query($qry_pajisje) or die('Ngecje te pajisjet '. $qry_pajisje);
	if(mysql_num_rows($rez_pajisje) < 1){
		echo "<p>Nuk ka te hyra te kaucionet<p>";
	}
	else {
	?>
	<h3>Te Hyrat nga Kaucionet</h3>
    <table width=1000 border=1 >
    <tr>
    <th >ID
    <th >Klienti
    <th >Pajisja
    <th >Seriali
    <th >Data Marrjes
    <th >Data Pageses
    <th >Admini
    <th >Lloji
    <th >Pagesa
    <?php
		$totali = 0;
		$shenimet = "id\tKlienti\tPajisja\tSeriali\tData Marrjes\tData Pageses\tAdmini\tPagesa\tLloji\t\n";
		while ($p = mysql_fetch_row($rez_pajisje)){ 
			$shenimet .= "$p[0]\t$p[1]\t$p[2]\t$p[3]\t$p[4]\t$p[6]\t$p[5]\t$p[6]\t$p[7]\t$p[8]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $p[0]; ?>
			<td class=raport><?php echo $p[1]; ?>
			<td class=raport><?php echo $p[2]; ?>
			<td class=raport><?php echo $p[3]; ?>
			<td class=raport><?php echo data($p[4]); ?>
			<td class=raport><?php echo data($p[5]); ?>
			<td class=raport><?php echo $p[8]; ?>
			<td class=raport><?php echo $p[7]; $totali += $p[6]; ?>
			<td class=raport><?php echo $p[6]; 
		}?>&nbsp;
			<tr class=rend>
				<td class="raport" colspan="7">&nbsp;
				<td class="raport"><b>Totali
				<td class="raport"><b><?php echo number_format($totali,2)." &euro;"; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>

	<?php }
	$qry_kthim = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_kthimit,
				fat_pajisjet.kaucion_kthim, fat_admin.username, data_kthimit_kaucionit
				from fat_pajisjet left join fat_admin
				on fat_pajisjet.pranoi = fat_admin.id
				where fat_pajisjet.data_kthimit_kaucionit between '$prej' and '$deri'";
	if($shitesi != 'any')
		$qry_kthim .= " and fat_pajisjet.pranoi = $shitesi";
	$rez_kthim = mysql_query($qry_kthim) or die('Ngecje te kthimet');
	if(mysql_num_rows($rez_kthim) < 1){
		echo "<p>Nuk ka kthime te kaucionet<p>";
	}
	else { ?>
<h3>Kthimet nga Kaucionet</h3>
    <table width=1000 border=1>
    <tr>
    <th >ID
    <th >Klienti
    <th >Pajisja
    <th >Seriali
    <th >Data Kthimit te Paisjes
	<th >Data Kthimit te Kaucion
    <th >Admini
    <th >Vlera Kthyer
    <?php
		$totali = 0;
		$shenimet = "id\tKlienti\tPajisja\tSeriali\tData Marrjes\tKaucion\tAdmini\tData e kthimit2\n";
		while ($k = mysql_fetch_row($rez_kthim)){ 
			$shenimet .= "$k[0]\t$k[1]\t$k[2]\t$k[3]\t$k[4]\t$k[6]\t$k[5]\t$k[7]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $k[0]; ?>
			<td class=raport><?php echo $k[1]; ?>
			<td class=raport><?php echo $k[2]; ?>
			<td class=raport><?php echo $k[3]; ?>
			<td class=raport><?php echo data($k[4]); ?>
			<td class=raport><?php echo $k[7]; ?>
			<td class=raport><?php echo $k[6]; ?>
			<td class=raport><?php echo $k[5]; $totali += $k[5]; 
		}?>&nbsp;
			<tr class=rend>
				<td class="raport" colspan="6">&nbsp;
				<td class="raport" align="right"><b>Totali:
				<td class="raport" align="right"><b><?php echo number_format($totali,2)." &euro;"; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>
<?php 
}} ?> 