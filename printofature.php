<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$manager = $_SESSION['emri']; 
?>
<!--
	Ky fajll nuk eshte ne perdorim
	mund te fshihet lirisht
-->
<html>
<head>
<title>Deftese Parapagimi</title>
<link rel="stylesheet" type="text/css" href="stili.css" />
<script>
function veprimet(){
	document.print();
	document.close();
}
</script>
</head>

<body onload="window.print(); window.close(); history.back();">
<?php 
    $id = $_GET['id'];
    include 'funksionet.php';
    kyqu();
    $query = "select fat_faturat.id, fat_faturat.username, fat_faturat.admin, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			 fat_faturat.pershkrimi, fat_faturat.vlera, fat_faturat.borgjimbetur, fat_faturat.paketa, rm_users.firstname, rm_users.lastname, 
			 rm_users.company, rm_users.mobile, rm_users.address, rm_users.staticipcpe, rm_users.taxid, rm_services.srvname,
			 fat_admin.emri, fat_admin.mbiemri
			 from fat_faturat
			 left join rm_users on fat_faturat.username = rm_users.username
			 left join rm_services on fat_faturat.paketa = rm_services.srvid
			 left join fat_admin on fat_faturat.admin = fat_admin.id
             where fat_faturat.id=$id";
    $rezult = mysql_query($query) or die('gabime ne sql');
    $rez = mysql_fetch_row($rezult);
?>
<table border="0" width="620" id="table1">
	<tr>
		<td colspan="3"><font face="Copperplate Gothic Bold" size="4">Deftese
		Parapagimi</font></td>
		<td width="96" align="right">
			<font face="Verdana" size="2">Nr. Rendor:</font></td>
		<td width="124" align="left">
			<font face=verdana size=2><b><?php echo $rez[0] ."</b>"; ?></td>
	</tr>
	<tr>
		<td width="90">&nbsp;</td>
		<td width="145">&nbsp;</td>
		<td width="140">&nbsp;</td>
		<td width="100" align="right">&nbsp;</td>
		<td width="145" align="left">&nbsp;</td>
	</tr>
	<tr>
		<td align="right">
			<font face="Verdana" size="2">Emri:</font></td>
		<td align="left">
			<font face=verdana size=2><b><?php echo $rez[10] ." ". $rez[11]; ?></td>
		<td >&nbsp;</td>
		<td colspan=2><font face=verdana size=2>Paketa:
		<font face="Verdana" size="2"><b><?php echo $rez[17]; ?></font></td>
	</tr>
	<tr>
		<td align="right">
			<font face="Verdana" size="2">Adresa:</font></td>
		<td align="left">
			<font face=verdana size=2><b><?php echo $rez[14]; ?></td>
		<td >&nbsp;</td>
		<td align="right">
			<font face="Verdana" size="2">IP Adresa:</font></td>
		<td align="left" ><font face=verdana size=2><b><?php echo $rez[15]; ?></td>
	</tr>
	<tr>
		<td align="right">
			<font face="Verdana" size="2">Telefoni:</font></td>
		<td align="left">
			<font face=verdana size=2><b><?php echo $rez[13]; ?></td>
		<td >&nbsp;</td>
		<td align="right">
			<font size="2" face="Verdana">data pageses:</font></td>
		<td align="left"><font face=verdana size=2><b><?php echo data($rez[5]); ?></td>
	</tr>
</table><br><br>
<table border="1" width="620" id="table2" style="border-collapse:collapse;">
	<tr>
		<td width="90" align=center>
			<font face="Verdana" size="2"><b>Prej</b></font></td>
		<td width="90" align=center>
			<font face="Verdana" size="2"><b>Deri</b></font></td>
		<td align=center>
			<font face="Verdana" size="2"><b>Pershkrimi</b></font></td>
		<td width="80" align=center>
			<font face="Verdana" size="2"><b>Vlera</b></font></td>
	</tr>
	<tr>
		<td>
			<font face="courier new" size=2><?php echo data($rez[3]); ?></td>
		<td>
			<font face="courier new" size=2><?php echo data($rez[4]); ?></td>
		<td>
			<font face="courier new" size=2><?php echo $rez[6]; ?></td>
		<td>
			<font face="courier new" size=2><?php echo $rez[7].' €'; ?></td>
	</tr>
</table>
<br>

<table border="0" width=620 id="table3">
	<tr>
		<td width="140"><font face="Verdana" size="2">Pagoi</font></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td width="140"><font face="Verdana" size="2">Pranoi</font></td>
	</tr>
	<tr>
		<td class=mevije></td>
		<td>&nbsp;</td>
		<td align=center><font face=verdana size=1>vv</td>
		<td>&nbsp;</td>
		<td class=mevije><?php echo $rez[18] .' '. $rez[19];?></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td colspan=5 style="border: 1px solid #000000"><font face="Verdana" size="1">
	Verejtje: Prishjet dhe pengesat ne internet duhet te lajmerohen ne telefonin 044 120 445 ose te paraqiten ne zyren tone.
	Prishjet dhe pengesat e palajmeraura nuk do te merren parasysh ne zbritje eventuale.<br> 
	Me rrespekt ComNet.
	</td>
	</tr>
</table>
<?php qkyqu(); ?>
</body>
</html>