<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<script language="JavaScript" src=js_logoff.js></script>
</head>
<?php 
$id = $_GET['id'];
?>
<div class=thate>
<div class=titull>Tiketa numer <?php echo $id; ?></div>
<h3>Detajet e tiketes</h3>
<?php
	include 'funksionet.php';
	kyqu();
	$qry_tiketa = "select tik_tiketat.id, tik_tiketat.krijimi, fat_admin.username, tik_tiketat.dega, tik_tiketat.klienti, tik_tiketat.adresa,
				  tik_tiketat.subjekti, tik_tiketat.pershkrimi, tik_tiketat.prioriteti, tik_tiketat.per_daten, 
				  tik_punetoret.emri, tik_punetoret.mbiemri
				  from tik_tiketat left join fat_admin
				  on tik_tiketat.admin = fat_admin.id
				  left join tik_punetoret
				  on tik_tiketat.punetori1 = tik_punetoret.idpunetori
				  where tik_tiketat.id=$id";
	$rez_tiketa = mysql_query($qry_tiketa) or die('ngecje '. mysql_error());
	$tiketa = mysql_fetch_row($rez_tiketa);
	
	$qry_fundi = "select tik_punetoret.emri, tik_punetoret.mbiemri, tik_tiketat.koha_kryerjes, tik_tiketat.puna_kryer
				  from tik_tiketat left join tik_punetoret
				  on tik_tiketat.punetori2 = tik_punetoret.idpunetori
				  where tik_tiketat.id=$id";
	$rez_fundi = mysql_query($qry_fundi) or die('ngecje2 '.mysql_error());
	$fundi = mysql_fetch_row($rez_fundi);
?>
<table class=raport2 border=1>
<tr class=rend>
	<td class=raport width=100>Tiketa nr.:
	<td class=raport  width=200><b><?php echo $tiketa[0]; ?></b>
<tr class=rend>
	<td class=raport colspan=2 align=center>Shtuar me: 
<tr class=rend>
	<td class=raport>Data:
	<td class=raport><b><?php echo data(substr($tiketa[1], 0, 10)); ?></b>
<tr class=rend>
	<td class=raport>Ora:
	<td class=raport><b><?php echo substr($tiketa[1], 11, 5); ?></b>
<tr class=rend>
	<td class=raport >Shtoi: 
	<td class=raport ><b><?php echo $tiketa[2]; ?></b>
<tr class=rend>
	<td class=raport >Departamenti:
	<td class=raport ><b><?php echo $tiketa[3]; ?></b>
<tr class=rend>
	<td class=raport >Klienti
	<td class=raport ><b><?php echo $tiketa[4]; ?></b>
<tr class=rend>
	<td class=raport >Adresa:
	<td class=raport ><b><?php echo $tiketa[5]; ?></b>
<tr class=rend>
	<td class=raport >Subjekti:
	<td class=raport ><b><?php echo $tiketa[6]; ?></b>
<tr class=rend>
	<td class=raport >Pershkrimi:
	<td class=raport ><b><?php echo $tiketa[7]; ?></b>
<tr class=rend>
	<td class=raport >Prioriteti:
	<td class=raport ><b><?php echo $tiketa[8]; ?></b>
<tr class=rend>
	<td class=raport colspan=2 align=center>Termini:
<tr class=rend>
	<td class=raport>Data:
	<td class=raport ><b><?php echo data(substr($tiketa[9], 0,10)); ?></b>
<tr class=rend>
	<td class=raport>Ora:
	<td class=raport ><b><?php echo substr($tiketa[9], 11,5); ?></b>
<tr class=rend>
	<td class=raport >Punetori:
	<td class=raport ><b><?php echo $tiketa[10]; ?></b>
<tr class=rend>
	<td class=raport colspan=2 align=center>Koha kryerjes:
<tr class=rend>
	<td class=raport>Data:
	<td class=raport ><b><?php echo data(substr($fundi[2], 0,10)); ?></b>
<tr class=rend>
	<td class=raport>Ora:
	<td class=raport ><b><?php echo substr($fundi[2], 11,5); ?></b>
<tr class=rend>
	<td class=raport >Pershkrimi
	<td class=raport ><b><?php echo $fundi[3]; ?></b>
<tr class=rend>
	<td class=raport>Perfundoi:
	<td class=raport <b><?php echo $fundi[0] .' '.$fundi[1]; 
	qkyqu();
	?></b>
</table>
</div>
</body>