<!DOCTYPE html>
<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
?>
<html>
<head>
<title>A&N NET</title>
	<meta charset="utf-8"> 
	<link rel="stylesheet" type="text/css" href="stili.css" />
	<script language="JavaScript" src=skripta.js></script>
	<script language="JavaScript" src=excelskripta.js></script>
	<script language="JavaScript" src=js_logoff.js></script>
</head>
<?php 
	include 'funksionet.php';
	kyqu();
?>

<!-- qetu eshte body -->
<body onload="logoff()">
<div align=center>
<table border=0 width=1000 >
	<tr>
	<td colspan=2>
	<?php include 'header2.php'; ?>
	
<!-- Pjesa e majt, emrat e krejt klientav -->
<tr>
	<td width=180 valign=top>
<div class=thate>
	<div class=titull>
		Izveštaji
	</div>
	<table border=0>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/kontrata.png" alt="Dnevni izveštaj">
		</td>
		<td class=leftmenu>
			<a href=raportet.php?cont=raporti_shitesit>Izveštaj prodavca</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/raport.png" alt="Dnevni izveštaj">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=raport'>Dnevni izveštaj</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/raport2.png" alt="Prošireni izveštaj">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=raport2'>Prošireni izveštaj</a>
		</td>
	</tr>

	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/raport2.png" alt="Prošireni izveštaj">
		</td>
		<td class=leftmenu>
			<a href='dtv.php'>Izveštaj TV</a>
		</td>
	</tr>
	<tr>
	<td class=leftmenu>
			<img src="images/trans.jpg" alt="Tranferet" width=32 height=32>
	</td>
	<td class=leftmenu>
			<a href=raportet.php?cont=transferet>Transferi</a>
	</td>
	</tr>

	<tr>
		<td class=leftmenu colspan="2">
			<hr>
		</td>
	</tr>	
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/money.png" width=32 height=32>
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=raport_kredie'>Izveštaj kredit</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/euro.png" alt="Dugovi">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=borgjet'>Dugovi</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/ipod.png" alt="Oprema">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=pajisjet'>Povratak opreme</a>
		</td>
	</tr>
	<tr>
		<td colspan=2 valign=center>
			<hr>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/skadimet.png" alt="Zastarelost">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=skadimi'>Zastarelost</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/plus_2.png" alt="Racuni">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=kyqjet'>Kyqjet</a>
		</td>
	</tr>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/delete_2.png" alt="Arhiva">
		</td>
		<td class=leftmenu>
			<a href='raportet.php?cont=arkivat'>Arhiva</a>
		</td>
	</tr>
	</table>
</div>
</td>

<!-- Pjesa e djatht e tabeles, detajet dhe faturat -->
<td valign=top>
<div class=thate>
<div class=titull>
	Detalji izvestaja:
</div>

<!-- pjesa e djathte e tabeles me permbajtje -->
<?php
if(isset($_GET['cont']))
	$cont = $_GET['cont'];
else
	$cont="raporti_shitesit";
	
switch($cont) {
	case "raporti_shitesit":
		raport_shitesi();
		break;
	case "raport":
		forma_pazari();
		raport_pazari();
		break;
	case "raport2":
		forma_pazari2();
		raport_pazari2();
		break;
	case "borgjet":
		include 'borgjet.php';
		break;
	case "transferet":
		include 'transferet.php';
		break;	
	case "pajisjet":
		include 'pajisjet.php';
		break;
	case "kyqjet":
		forma_kyqjet();
		raport_kyqjet();
		break;	
	case "arkivat":
		forma_arkivat();
		raport_arkivat();
		break;
	case "skadimi":
		include 'skadimet.php';
		break;
	case "raport_kredie":
		include 'raport_kredie.php';
		break;
	default :
		raport_shitesi();
		echo "</div><tr><td colspan=2>";
		break;
}
echo "</table>";

function forma_pazari(){
	$adminid = $_SESSION['id'];
	$privilegj=32;
	include 'privilegj.php';
	
	$dita="";
	$shitesi="";
	if(isset($_POST['submit'])){
		$dita = $_POST['T1'];
		$shitesi = $_POST['shitesi'];
	}
?>
<h2>Trazenje podataka</h2>
<form name=forma method="POST" action=raportet.php?cont=raport>
<table border="0">
	<tr>
		<td>Prodavac: </td>
		<td>
			<select name=shitesi>
			<?php
			$qrt_shitesi = "select id, username from fat_admin order by username";
			$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
			while($rez = mysql_fetch_row($rzt_shitesi)){
				echo "<option value=$rez[0] ";
				if($shitesi==$rez[0]) echo " selected ";
				echo "> $rez[1] </option>";
			} ?>
			</select>
		</td>
	</tr>
	<tr>
		<td>Izaberi datum:</td>
		<td >
			<input class='kalendar' type="text" name="T1" readonly value='<?php echo $dita; ?>' onclick="displayDatePicker('T1', false, 'dmy', '.');">
		</td>
	<tr>
	  	<td>&nbsp;</td>
	  	<td>
	  		<input type="submit" value="Pretrazivanje" name="submit">
			<input type="reset" value="Otkazi" name="reset">
		</td>
	</tr>
</table>
</form>
<?php } 

function forma_arkivat() { 
	$privilegj=37;
	$adminid = $_SESSION['id'];
	include 'privilegj.php';
	?>
	<h2>Prikazi arhivu za period</h2>
	<form name=forma method="POST" action=raportet.php?cont=arkivat>
	<table border="0">
	<tr>
		<td>Od:</td>
		<td><input type="text" class="kalendar" name="prej" readonly onclick="displayDatePicker('prej', false, 'dmy', '.');">
		</td>
	<tr>
		<td>Do:</td>
		<td ><input type="text" class="kalendar" name="deri" readonly onclick="displayDatePicker('deri', false, 'dmy', '.');">
		</td>
	<tr>
		<td>&nbsp;</td>
		<td>
	<input type="submit" value="Prikaži" name="submit">
		<input type="reset" value="Otkaži" name="reset"></td>
	</tr>
	</table>
</form><?php }


function forma_kyqjet() { 
	$privilegj=36;
	$adminid = $_SESSION['id'];
	include 'privilegj.php';?>
	<h2>Prikaži kyqjet za period</h2>
<form name=forma method="POST" action=raportet.php?cont=kyqjet>
<table border="0">
	<tr>
		<td>Od: </td>
		<td ><input type="text" class="kalendar" name="prej" readonly onclick="displayDatePicker('prej', false, 'dmy', '.');">
	</td>
	</tr>
	<tr>
		<td>Do:</td>
		<td ><input type="text" class="kalendar" name="deri" readonly onclick="displayDatePicker('deri', false, 'dmy', '.');">
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>
			<input type="submit" value="Prikaži" name="submit">
			<input type="reset" value="Otkaži" name="reset">
		</td>
	</tr>
</table>
</form><?php }

function forma_pazari2(){ 
	$adminid = $_SESSION['id'];
	$privilegj=33;
	include 'privilegj.php';
	
	$shitesi="";
	if(isset($_POST['submit'])){
		$shitesi = $_POST['shitesi'];
	}
	?>
	<h2>Prošireni izveštaj prodaje</h2>
	<form name=forma method="POST" action=raportet.php?cont=raport2>
	<table border="0">
	<tr>
		<td>Prodavac: </td>
		<td>
			<select name=shitesi>
			<?php
			$qrt_shitesi = "select id, username from fat_admin order by username";
			$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
			echo "<option value='any'>-Svi-</option>";
			while($rez = mysql_fetch_row($rzt_shitesi)){
				echo "<option value=$rez[0] ";
				if($shitesi==$rez[0]) echo " selected ";
				echo "> $rez[1] </option>";
			} ?>
			</select>
		</td>
	</tr>
	<tr>
		<td>Od: 
		<td><input class=kalendar type="text" name="T1" readonly onclick="displayDatePicker('T1', false, 'dmy', '.');" >
		</td>
	<tr>
		<td>Do:
		<td ><input type="text" class=kalendar name="T2" readonly onclick="displayDatePicker('T2', false, 'dmy', '.');" >
		</td>
	<tr>
		<td>&nbsp;</td>
	  	<td><input type="submit" value="Pretrazivanje" name="submit">
			<input type="reset" value="Otkazi" name="reset"></td>
	</tr>
</table>
</form>
<?php }

/***************************
 * raporti i kyqjeve 
 ***************************/
function raport_kyqjet(){
	if (isset($_POST['submit'])){
		$count = 0;
		$prej = todate($_POST['prej']);
		$deri = todate($_POST['deri']);
		$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, rm_users.createdon
				from rm_users where createdon between '$prej' and '$deri'
				order by rm_users.createdon";
  
		$result = mysql_query($query) or die("gabime ne perzgjedhje"); 
		$ngjyra='#CCCCFF'; ?>
		<table class=raport border=1>
		<tr>
			<th>Data reg.
			<th>UserName
			<th>Emri
			<th>Mbiemri
			<th>Adresa
			<th>Qyteti
			<th>Telefoni
			<th>Regjistroi
		<?php
		$shenimet = "UserName\tEmri\tMbiemri\tAdresa\tQyteti\tShteti\tData kyqjes\n";
		while ($rez = mysql_fetch_row($result)){ 
			$shenimet .= "$rez[7]\t$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\n";?>
			<tr class=rend>
				<td class=raport><?php echo data($rez[7]); ?>
				<td class=raport><?php echo $rez[0]; ?>
				<td class=raport><?php echo $rez[1]; ?>
				<td class=raport><?php echo $rez[2]; ?>
				<td class=raport><?php echo $rez[3]; ?>
				<td class=raport><?php echo $rez[4]; ?>
				<td class=raport><?php echo $rez[5]; ?>
				<td class=raport><?php echo $rez[6]; $count++;
		}
		echo "</table>";
		echo "Gjithsejt: $count<br>"; 
		echo "</div>"; ?>
		<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
		</form>
		<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->
		<?php
	}
}

/***************************
 * raporti i arkivav 
 ***************************/
function raport_arkivat(){
	if (isset($_POST['submit'])){
		$count = 0;
		$prej = todate($_POST['prej']);
		$deri = todate($_POST['deri']);
		$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, rm_users.createdon
				, date(expiration) from rm_users where expiration between '$prej' and '$deri' and rm_users.enableuser=0
				order by rm_users.expiration";
		$result = mysql_query($query) or die("gabime ne perzgjedhje"); 
		$ngjyra='#CCCCFF'; ?>
		<h3>Izveštaj arhive</h3>
		<table class=raport border=1>
		<tr>
			<th>Datum isteka
			<th>Datum registracije
			<th>Korisničko ime
			<th>Ime
			<th>Prezime
			<th>Adresa
			<th>Grad
			<th>Telefon
			<th>Registrovao
		<?php
		$shenimet = "UserName\tEmri\tMbiemri\tAdresa\tQyteti\tShteti\tData kyqjes\n";
		while ($rez = mysql_fetch_row($result)){ 
			$shenimet .= "$rez[8]\$rez[7]\t$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\n";?>
			<tr class=rend>
				<td class=raport><?php echo data($rez[8]); ?>
				<td class=raport><?php echo data($rez[7]); ?>
				<td class=raport><?php echo $rez[0]; ?>
				<td class=raport><?php echo $rez[1]; ?>
				<td class=raport><?php echo $rez[2]; ?>
				<td class=raport><?php echo $rez[3]; ?>
				<td class=raport><?php echo $rez[4]; ?>
				<td class=raport><?php echo $rez[5]; ?>
				<td class=raport><?php echo $rez[6]; $count++;
		}
		echo "</table>";
		echo "Ukupno: $count<br>";
		echo "</div>" ?>
		<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Sačuvaj u excel">
		</form>
		<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->
		<?php
	}
}

function raport_pazari(){
if (isset($_POST['submit'])){
	$shenimet;
	$totali = 0;
    $dita = todate($_POST['T1']);
	$shitesi = $_POST['shitesi'];
    $query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) = '".$dita."' and fat_faturat.admin=$shitesi and fat_faturat.eshte=1 ".
			"order by fat_faturat.id";
    $result = mysql_query($query) or die ("gabime ne perzgjedhje"); ?>
    <table class=raport border=1>
    <tr>
    <th >ID
    <th >Klienti
    <th >Admin
    <th >Prej
    <th >Deri
    <th >Data pag.
    <th >Pershkrimi
    <th >Pako
    <th >Vlera
    <?php
		$shenimet = "id\tShfrytezuesi\tNr i fatures\tPrej\tDeri\tPagesa\tPershkrimi\tStatusi\tVlera\n";
		while ($rez = mysql_fetch_row($result)){ 
			$shenimet .= "$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\t$rez[7]\t$rez[8]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $rez[0]; ?>
			<td class=raport><?php echo $rez[1]; ?>
			<td class=raport><?php echo $rez[2]; ?>
			<td class=raport><?php echo data($rez[3]); ?>
			<td class=raport><?php echo data($rez[4]); ?>
			<td class=raport><?php echo data($rez[5]); ?>
			<td class=raport><?php echo $rez[6]; ?>
			<td class=raport><?php echo $rez[8]; ?>
			<td class=raport><?php echo $rez[7]; $totali += $rez[7]; }?>&nbsp;
			<tr class=rend>
				<td class=raport colspan="7">&nbsp;
				<td class="raport"><b>Totali
				<td class="raport"><b><?php echo $totali; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>
<?php	
	$qry_pajisje = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.kaucion, 'Kaucion', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses = '$dita' and fat_pajisjet.admin=$shitesi and me_kaucion=1
			union
			select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.aktivizim_vlera, 'Aktivizim', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses = '$dita' and fat_pajisjet.admin=$shitesi and me_aktivizim=1";
	$rez_pajisje = mysql_query($qry_pajisje) or die('Ngecje te pajisjet');
	if(mysql_num_rows($rez_pajisje) < 1){
		echo "<p>Nema unosa kaucije<p>";
	}
	else {
	?>
	<h3>Te Hyrat nga Kaucionet</h3>
    <table class=raport border=1>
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
				fat_pajisjet.kaucion_kthim, fat_admin.username
				from fat_pajisjet left join fat_admin
				on fat_pajisjet.pranoi = fat_admin.id
				where fat_pajisjet.data_kthimit = '$dita' and fat_pajisjet.pranoi = $shitesi";
	$rez_kthim = mysql_query($qry_kthim) or die('Ngecje te kthimet');
	if(mysql_num_rows($rez_kthim) < 1){
		echo "<p>Nema povratka kaucije<p>";
	}
	else { ?>
<h3>Kthimet nga Kaucionet</h3>
    <table class=raport border=1>
    <tr>
    <th >ID
    <th >Klienti
    <th >Pajisja
    <th >Seriali
    <th >Data Kthimit
    <th >Admini
    <th >Vlera Kthyer
    <?php
		$totali = 0;
		$shenimet = "id\tKlienti\tPajisja\tSeriali\tData Marrjes\tKaucion\tAdmini\n";
		while ($k = mysql_fetch_row($rez_kthim)){ 
			$shenimet .= "$k[0]\t$k[1]\t$k[2]\t$k[3]\t$k[4]\t$k[6]\t$k[5]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $k[0]; ?>
			<td class=raport><?php echo $k[1]; ?>
			<td class=raport><?php echo $k[2]; ?>
			<td class=raport><?php echo $k[3]; ?>
			<td class=raport><?php echo data($k[4]); ?>
			<td class=raport><?php echo $k[6]; ?>
			<td class=raport><?php echo $k[5]; $totali += $k[5]; 
		}?>&nbsp;
			<tr class=rend><td>&nbsp;<td>&nbsp;<td>&nbsp;<td>&nbsp;<td>&nbsp;
			<td><b>Totali
			<td><b><?php echo number_format($totali,2)." &euro;"; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>	
	
<?php }}} 


function raport_pazari2(){
if (isset($_POST['submit'])){
	$shenimet;
	$totali = 0;
	$shitesi = $_POST['shitesi'];
    $prej = todate($_POST['T1']);
	$deri = todate($_POST['T2']);
	if($shitesi=='any')
		$query = "select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and fat_faturat.eshte=1 ".
			"order by fat_faturat.id";
	else
		$query = "select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and fat_faturat.eshte=1 ".
			"order by fat_faturat.id";
			
     $result = mysql_query($query) or die ("gabime ne perzgjedhje $query"); ?>
     <table class=raport border=1>
     <tr>
     <th >ID
     <th >Klienti
     <th >Admin
     <th >Prej
     <th >Deri
     <th >Data pag.
     <th >Pershkrimi
     <th >Pako
     <th >Vlera
     <?php
		$shenimet = "id\tShfrytezuesi\tNr i fatures\tPrej\tDeri\tPagesa\tPershkrimi\tStatusi\tVlera\n";
		while ($rez = mysql_fetch_row($result)){ 
			$shenimet .= "$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\t$rez[7]\t$rez[8]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $rez[0]; ?>
			<td class=raport><?php echo $rez[1]; ?>
			<td class=raport><?php echo $rez[2]; ?>
			<td class=raport><?php echo data($rez[3]); ?>
			<td class=raport><?php echo data($rez[4]); ?>
			<td class=raport><?php echo data($rez[5]); ?>
			<td class=raport><?php echo $rez[6]; ?>
			<td class=raport><?php echo $rez[8]; ?>
			<td class=raport align=right><?php echo $rez[7]."</td>"; $totali += $rez[7]; 
		}?>&nbsp;
		<tr class=rend>
			<td class="raport" colspan="7">&nbsp;
			<td class="raport" align=right><b>Ukupno:
			<td class="raport" align=right><b><?php echo number_format($totali, 2);?> €
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>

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
		echo "<p>Nema unosa kaucije<p>";
	}
	else {
	?>
	<h3>Te Hyrat nga Kaucionet</h3>
    <table class=raport border=1>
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
				fat_pajisjet.kaucion_kthim, fat_admin.username
				from fat_pajisjet left join fat_admin
				on fat_pajisjet.pranoi = fat_admin.id
				where fat_pajisjet.data_kthimit between '$prej' and '$deri'";
	if($shitesi != 'any')
		$qry_kthim .= " and fat_pajisjet.pranoi = $shitesi";
	$rez_kthim = mysql_query($qry_kthim) or die('Ngecje te kthimet');
	if(mysql_num_rows($rez_kthim) < 1){
		echo "<p>Nema povratka kaucije<p>";
	}
	else { ?>
<h3>Kthimet nga Kaucionet</h3>
    <table class=raport border=1>
    <tr>
    <th >ID
    <th >Klienti
    <th >Pajisja
    <th >Seriali
    <th >Data Kthimit
    <th >Admini
    <th >Vlera Kthyer
    <?php
		$totali = 0;
		$shenimet = "id\tKlienti\tPajisja\tSeriali\tData Marrjes\tKaucion\tAdmini\n";
		while ($k = mysql_fetch_row($rez_kthim)){ 
			$shenimet .= "$k[0]\t$k[1]\t$k[2]\t$k[3]\t$k[4]\t$k[6]\t$k[5]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $k[0]; ?>
			<td class=raport><?php echo $k[1]; ?>
			<td class=raport><?php echo $k[2]; ?>
			<td class=raport><?php echo $k[3]; ?>
			<td class=raport><?php echo data($k[4]); ?>
			<td class=raport><?php echo $k[6]; ?>
			<td class=raport><?php echo $k[5]; $totali += $k[5]; 
		}?>&nbsp;
			<tr class=rend>
				<td class="raport" colspan="5">&nbsp;
				<td class="raport" align="right"><b>Ukupno:
				<td class="raport" align="right"><b><?php echo number_format($totali,2)." &euro;"; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>


<?php }}} ?> 
</table>

<?php				
	function raport_shitesi(){
		$adminid = $_SESSION['id'];
		$privilegj=31;
		include 'privilegj.php';
		
		$admin = $_SESSION['admin'];
		$id = $_SESSION['id'];
		$totali = 0;
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
		fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname
		from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
		left join rm_services on fat_faturat.paketa = rm_services.srvid
		where date(fat_faturat.data_pag) = date(now()) and fat_faturat.admin=$id ".
		"order by fat_faturat.id";
		$result = mysql_query($query) or die ("gabime ne perzgjedhje"); 
		echo "<h2>Dnevni izveštaj za $admin</h2>";?>
		<table class=raport border=1>
			<tr>
			<th >Broj
			<th >Korisnik
			<th >Menadzer
			<th >OD
			<th >Do
			<th >Datum placanja
			<th >Napomena
			<th >Usluga
			<th >Iznos
		<?php
			$shenimet = "id\tShfrytezuesi\tNr i fatures\tPrej\tDeri\tPagesa\tPershkrimi\tStatusi\tVlera\n";
			while ($rez = mysql_fetch_row($result)){ ?>
				<tr class=rend>
				<td class=raport><?php echo $rez[0]; ?>
				<td class=raport><?php echo $rez[1]; ?>
				<td class=raport><?php echo $rez[2]; ?>
				<td class=raport><?php echo data($rez[3]); ?>
				<td class=raport><?php echo data($rez[4]); ?>
				<td class=raport><?php echo data($rez[5]); ?>
				<td class=raport><?php echo $rez[6]; ?>
				<td class=raport><?php echo $rez[8]; ?>
				<td class=raport><?php echo $rez[7]; $totali += $rez[7];
			} ?>
			<tr class=rend>
				<td class="raport" colspan="7">&nbsp;
				<td class="raport"><b>Ukupno:</b>
				<td class="raport"><b><?php echo $totali; ?></b>
		</table>
	<?php	
	$qry_pajisje = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.kaucion, 'Kaucion', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses = date(now()) and fat_pajisjet.admin=$id and me_kaucion=1 
			union
			select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.data_marrjes,
			fat_pajisjet.data_pageses, fat_pajisjet.aktivizim_vlera, 'Aktivizim', fat_admin.username
			from fat_pajisjet left join fat_admin
			on fat_pajisjet.admin = fat_admin.id
			where fat_pajisjet.data_pageses = date(now()) and fat_pajisjet.admin=$id and me_aktivizim=1";
	$rez_pajisje = mysql_query($qry_pajisje) or die('Ngecje te pajisjet');
	if(mysql_num_rows($rez_pajisje) < 1){
		echo "<p>Nema unosa kaucije<p>";
	}
	else {
	?>
	<h3>Te Hyrat nga Kaucionet</h3>
    <table class=raport border=1>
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
				fat_pajisjet.kaucion_kthim, fat_admin.username
				from fat_pajisjet left join fat_admin
				on fat_pajisjet.pranoi = fat_admin.id
				where fat_pajisjet.data_kthimit = date(now()) and fat_pajisjet.pranoi = $id";
	$rez_kthim = mysql_query($qry_kthim) or die('Ngecje te kthimet');
	if(mysql_num_rows($rez_kthim) < 1){
		echo "<p>Nema povratka kaucije<p>";
	}
	else { ?>
<h3>Kthimet nga Kaucionet</h3>
    <table class=raport border=1>
    <tr>
    <th >ID
    <th >Klienti
    <th >Pajisja
    <th >Seriali
    <th >Data Kthimit
    <th >Admini
    <th >Vlera Kthyer
    <?php
		$totali = 0;
		$shenimet = "id\tKlienti\tPajisja\tSeriali\tData Marrjes\tKaucion\tAdmini\n";
		while ($k = mysql_fetch_row($rez_kthim)){ 
			$shenimet .= "$k[0]\t$k[1]\t$k[2]\t$k[3]\t$k[4]\t$k[6]\t$k[5]\n";?>
			<tr class=rend>
			<td class=raport><?php echo $k[0]; ?>
			<td class=raport><?php echo $k[1]; ?>
			<td class=raport><?php echo $k[2]; ?>
			<td class=raport><?php echo $k[3]; ?>
			<td class=raport><?php echo data($k[4]); ?>
			<td class=raport><?php echo $k[6]; ?>
			<td class=raport><?php echo $k[5]; $totali += $k[5]; 
		}?>&nbsp;
			<tr class=rend>
				<td class="raport" colspan="5">&nbsp;
				<td class="raport"><b>Totali
				<td class="raport"><b><?php echo number_format($totali,2)." &euro;"; ?>
	</table>
	<form action=toexcel.php method=post>
		<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
		<input type=submit name=submit value="Ruaje si excel">
	</form>	
	<?php }}
	qkyqu();
	?>