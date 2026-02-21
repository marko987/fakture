<?php
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin_id = $_SESSION['id'];
	$admin = $_SESSION['admin'];
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">

<script type="text/javascript">
</script>
<style type="text/css">
a:link {color: #000066;}
a:visited {color: #000066;}
a:hover {text-decoration:underline;}
a {text-decoration: none;}
</style>
<link rel="stylesheet" type="text/css" href="../stili.css" />
</head>
<font face=verdana size=2>
<?php
	$error='';
	if(isset($_POST['submit'])){
		$reseller = $_POST['reseller'];
		$prej = todate($_POST['prej']);
		$deri = todate($_POST['deri']);
		$error    ='';
			
		if($reseller < 1){
			$error .= "<p>Nije izabran preprodavac</p>";
		}
		if(strlen($error) > 1){
			echo $error, PHP_EOL;
			echo "<p>Izvestaj se ne moze prikazati.<p>", PHP_EOL;
			return;
		}
		// gjejm emrin e resellerit
		$qry_reselleri = "select username from fat_admin where id=$reseller";
		$rez_reselleri = mysql_query($qry_reselleri) or die('Ngecje te reselleri');
		$reselleri = mysql_fetch_row($rez_reselleri);
		
		// gjejme shumen e te hyrave te resellerit
		$qry_sumreselleri = "select sum(vlera) from fat_kredite where admini='$reseller' group by admini";
		$rez_sumreselleri = mysql_query($qry_sumreselleri) or die ('ngecje te shuma '. mysql_error());
		$hyrje = mysql_fetch_row($rez_sumreselleri);
		
		// gjejme totalin e faturave te resellerit
		$qry_daljereselleri = "select sum(vlera) from fat_faturat where admin='$reseller' group by admin";
		$rez_daljereselleri = mysql_query($qry_daljereselleri) or die ('ngecje te dalje');
		$dalje = mysql_fetch_row($rez_daljereselleri);
		
		echo "<h3>Izvestaj za $reselleri[0]</h3><br>";
		echo "<table border=1 style=\"border-collapse:collapse\">";
		echo "<tr><td>Ukupan prihod:<td align=right>".number_format($hyrje[0], 2);
		echo "<tr><td>Ukupna primanja:<td align=right>".number_format($dalje[0], 2);
		echo "<tr><td>Raspolozivo:<td align=right>".number_format($hyrje[0]-$dalje[0], 2);
		echo "</table><br><br>";
		
		echo "<h3>Dugovi</h3>";
		$total = 0;
		echo "<table border=1 class=raport>", PHP_EOL;
		echo "<tr>", PHP_EOL;
		echo "<th>#", PHP_EOL;
		echo "<th>Datum", PHP_EOL;
		echo "<th>Vreme", PHP_EOL;
		echo "<th>Dodao", PHP_EOL;
		echo "<th>Iznos", PHP_EOL;
		$qry = "select fat_kredite.id, fat_kredite.data, fat_admin.username, fat_kredite.vlera
				from fat_kredite left join fat_admin
				on fat_kredite.shtoi = fat_admin.id
				where date(fat_kredite.data) between '$prej' and '$deri' and admini='$reseller' and fat_kredite.data_pageses is null  
				order by id desc";
		$rez_shenimet = mysql_query($qry) or die("<p>Ngecje</p>");
		while($shenimet = mysql_fetch_array($rez_shenimet)){
			echo "<tr class=rend>", PHP_EOL;
			echo "<td>$shenimet[id]", PHP_EOL;
			echo "<td>".data(substr($shenimet['data'], 0, 10));
			echo "<td>".substr($shenimet['data'],11,5);
			echo "<td>$shenimet[username]", PHP_EOL;
			echo "<td>$shenimet[vlera]", PHP_EOL;
			$total += $shenimet['vlera'];			
		}
		echo "<tr class=rend><td><td><td><td>Ukupno:<td>".number_format($total, 2)." &euro;";
		echo "</table>", PHP_EOL;		
		
		echo "<h3>Naplata</h3>";
		$total = 0;
		echo "<table border=1 class=raport>", PHP_EOL;
		echo "<tr>", PHP_EOL;
		echo "<th>#", PHP_EOL;
		echo "<th>Datum", PHP_EOL;
		echo "<th>Vreme", PHP_EOL;
		echo "<th>Dodao", PHP_EOL;
		echo "<th>Iznos", PHP_EOL;
		$qry = "select fat_kredite.id, fat_kredite.data, fat_admin.username, fat_kredite.vlera
				from fat_kredite left join fat_admin
				on fat_kredite.shtoi = fat_admin.id
				where date(fat_kredite.data) between '$prej' and '$deri' and admini='$reseller' and fat_kredite.data_pageses is not null  
				order by id desc";
		$rez_shenimet = mysql_query($qry) or die("<p>Ngecje</p>");
		while($shenimet = mysql_fetch_array($rez_shenimet)){
			echo "<tr class=rend>", PHP_EOL;
			echo "<td>$shenimet[id]", PHP_EOL;
			echo "<td>".data(substr($shenimet['data'], 0, 10));
			echo "<td>".substr($shenimet['data'],11,5);
			echo "<td>$shenimet[username]", PHP_EOL;
			echo "<td>$shenimet[vlera]", PHP_EOL;
			$total += $shenimet['vlera'];			
		}
		echo "<tr class=rend><td><td><td><td>Ukupno:<td>".number_format($total, 2)." &euro;";
		echo "</table>", PHP_EOL;		
		return;
	}
	$privilegj=33;
	include 'privilegj.php';
	?>
	<form action=raportet.php?cont=raport_kredie method=post>
	<h2>Kredit izvestaj za preprodavce</h2><br>
	<table border=0>
		<tr>
			<td><font face=verdana size=2>Preprodavci:
			<td><select name=reseller>
				<option value='-2'>Izaberi</option>
			<?php
				$qry_reseller="select id, username from fat_admin where lloji=1";
				$rez_reseller=mysql_query($qry_reseller) or die ("<p>Ngecje te resellerat</p>");
				while($reseller = mysql_fetch_array($rez_reseller)){
					echo "<option value=$reseller[id]>$reseller[username]</option>";
				}
				echo "</select>";
			?>
		<tr>
			<td><font face=verdana size=2>Od: 
			<td ><table border=0 style="border-collapse:collapse;">
				<tr><td><font face=verdana size=2><input type="text" name="prej" size="20">
					<td valign=center align=right><a onclick="displayDatePicker('prej', false, 'dmy', '.');" >
						<img src=images/iconspng/calendar.png width="25" height="25"></font>
				</table>
			</td>
		<tr>
			<td><font face=verdana size=2>Do:
			<td><table border=0 style="border-collapse:collapse;">
				<tr><td><font face=verdana size=2><input type="text" name="deri" size="20">
					<td valign=center align=right><a onclick="displayDatePicker('deri', false, 'dmy', '.');" >
					<img src=images/iconspng/calendar.png width="25" height="25">
				</table>
		<tr>
			<td><td><input type=submit value=Prikazi name=submit>
	</table>
	<br>
</td>

<!-- Pjesa e djatht e tabeles, detajet dhe faturat -->
<td valign=top>
</table>
</body>