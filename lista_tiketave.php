<!DOCTYPE html>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<script language="JavaScript" src=js_logoff.js></script>
</head>
<div class=thate>
<div class=titull>
	Nalozi korisnika:
</div>
<!-- Pjesa e tiketave -->
<?php
	include 'funksionet.php';
	kyqu();
	if(isset($_GET['user']))
		$username=$_GET['user'];
	else {
		$query = "select username from rm_users where enableuser=1 order by username limit 1";
		$rez = mysql_query($query) or die('Nuk u gjet klienti');
		$result = mysql_fetch_row($rez);
		$username = $result[0];
	}
	echo " <p>&nbsp;[ <a href=listafaturav.php?user=$username><- Nazad</a> ]</p>";
	
	// paging
	$qrt_total = "select count(*) from tik_tiketat where klienti='".$username."'";
	$rs_total = mysql_query($qrt_total) or die('Ngecje te numri total');
	$total = mysql_fetch_row($rs_total);
	
	$paging = 15;
	if(isset($_GET['page']))
		$page=$_GET['page']-1;
	else
		$page=0;
	$start = $paging * $page;
	
	if($page < 0 || $page > ceil($total[0]/$paging)){
		echo "<p>Diqka keni dhene gabim !</p>";
		echo "<p>page= $page</p>";
		return;
	}
?>

<table border=1 class=raport>
	<tr>
		<th>Id
		<th>Datum kreiranja
		<th>Korisnik
		<th>Adresa
		<th>Predmet
		<th>Za radnike
		<th width=35>Hitno
		<th>Termin
		<th width=18>
	<?php
		$qry_tiketat = "select id, krijimi, klienti, tik_tiketat.adresa, subjekti, tik_punetoret.emri, tik_punetoret.mbiemri, per_daten, prioriteti, koha_kryerjes
			 from tik_tiketat 
			 left join tik_punetoret on tik_tiketat.punetori1 = tik_punetoret.idpunetori
			 where klienti='$username' order by id desc";
		$rez_tiketat = mysql_query($qry_tiketat) or die("<p>Ngecje te tiketat</p>");
		while($tiketat = mysql_fetch_row($rez_tiketat)){
			echo "<tr class=rend><td class=raport align=center>".$tiketat[0];
			echo "<td class=raport>".data(substr($tiketat[1], 0, 10)) . "&nbsp;" .substr($tiketat[1], 11, 5);
			echo "<td class=raport>".$tiketat[2];
			echo "<td class=raport>".$tiketat[3];
			echo "<td class=raport>".$tiketat[4];
			echo "<td class=raport>".$tiketat[5]. " ".$tiketat[6];
			echo "<td class=raport align=center>".$tiketat[8];
			echo "<td class=raport>".data(substr($tiketat[7],0 ,10));
			echo "<td class=raport>";
			echo "<a href onclick=\"window.open('tiketat/shfaq_tiket.php?id=$tiketat[0]', '', 'width=400, height=500')\">";
			echo "<img src=images/iconspng/search_lense.png width=18 height=18 title='Detaljan pogled'></a>";
		}
	echo "</table><br><font face=verdana size=2>";
	
	echo "<a href=\"lista_tiketave.php?user=$username&page=1\"><div class=divlink> << </div></a>&nbsp;";
	if($page > 0)
		echo "<a href=\"lista_tiketave.php?user=$username&page=". ($page) ."\"><div class=divlink> < </div></a>&nbsp;";
	else 
		echo "<div class=divlink> < </div>&nbsp;";
	echo "<div style=\"float:left; padding:1 10; border:1;\">". ($page+1). "</div>";
	if($page < floor($total[0]/$paging))
		echo "<a href=\"lista_tiketave.php?user=$username&page=". ($page+2)."\"><div class=divlink> > </div></a>&nbsp;";
	else
		echo "<div class=divlink> > </div>&nbsp;";
	echo "<a href=\"lista_tiketave.php?user=$username&page=". (ceil($total[0]/$paging)) ."\"><div class=divlink> >> </div></a>&nbsp;";
	echo " Total pages: ". (ceil($total[0]/$paging));
qkyqu();	
?>	
<br><br>
</div>