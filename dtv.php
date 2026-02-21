<!DOCTYPE html>
<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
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
	
	$shitesi="";
	if(isset($_POST['submit'])){
		$shitesi = $_POST['shitesi'];
	}
	?>
		<h2>Izvestaj</h2>
	<form name=forma method="POST" action='dtv.php?cont=raport'>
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
		<td><input type="text" class="kalendar" name="T1" size="20" readonly onclick="displayDatePicker('T1', false, 'dmy', '.');">
	<tr>
		<td>Do:
		<td><input type="text" class="kalendar" name="T2" size="20" readonly onclick="displayDatePicker('T2', false, 'dmy', '.');">
		</td>
	<tr>
	  <td>&nbsp;</td>
	  <td><input type="submit" value="Pretrazivanje" name="submit">
			<input type="reset" value="Otkazi" name="reset"></font></td>
	</tr>
</table>
</form>
<?php }

function raport(){
	echo "<h2>SMARTNET10</h2>";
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
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='21'".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='21' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	<?php

		$totali = 0;
	$totali_eshte = 0;

	echo "<h2>SMARTNET15</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='27' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='27' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	<?php

	$totali = 0;
	$totali_eshte = 0;
	echo "<h2>SMARTNET5</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='28' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='28' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	<?php

	$totali = 0;
	$totali_eshte = 0;
	echo "<h2>SmartNET10 + Wireless</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='32' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='32' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	<?php
	$totali = 0;
	$totali_eshte = 0;
	echo "<h2>SMARTNET15+Wireless</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='37' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='37' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	<?php

	$totali = 0;
	$totali_eshte = 0;

	echo "<h2>DTV</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='44' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='44' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]

	<?php

	$totali = 0;
	$totali_eshte58 = 0;

	echo "<h2>DTV 2</h2>";
		if($shitesi=='any')
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' and rm_services.srvid='45' ".
			"order by fat_faturat.id";
	else
		$query = " select fat_faturat.id, fat_faturat.username, fat_admin.username, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			fat_faturat.pershkrimi, fat_faturat.vlera, rm_services.srvname, fat_faturat.eshte
			from fat_faturat left join fat_admin on fat_faturat.admin = fat_admin.id
			left join rm_services on fat_faturat.paketa = rm_services.srvid
			where fat_faturat.admin=$shitesi and rm_services.srvid='45' and date(fat_faturat.data_pag) between '".$prej."' and '".$deri."' ".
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
				$totali_eshte58 += $rez[7];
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
			<td class=raport bgcolor="lightgreen"><b><div id='total_pagesa'><?php echo $totali_eshte58; ?></div></b></td>
		<tr class=rend>
			<td class=raport colspan="8">
			<td class=raport align=right><b>Totali:</b></td>
			<td class=raport ><b><?php echo number_format($totali, 2)." €"; ?></b></td>
	</table>
	[ <a href=raportet.php><b><- RAPORTET</b></a> ]
	
	?>
<?php 


} ?> 