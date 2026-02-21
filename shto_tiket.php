<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$adminid = $_SESSION['id'];
	$admin = $_SESSION['admin']; 
?>
<head>
<script language="JavaScript" src=js_logoff.js></script>
<script language="JavaScript" src=skripta.js></script>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<?php
include 'funksionet.php';
kyqu();
 
if(isset($_POST['submit'])){
	$klienti = null;
	$adresa = null;
	$subjekti = null;
	$pershkrimi = null;
	$punetori = null;
	
	$departamenti = $_POST['departamenti'];
	$klienti   = $_POST['klienti'];
	$adresa    = $_POST['adresa'];
	$subjekti  = $_POST['subjekti'];
	$pershkrimi = $_POST['pershkrimi'];
	$prioriteti = $_POST['prioriteti'];
	$punetori  = $_POST['punetori'];
	$me_termin = $_POST['me_termin'];
	
	if($me_termin == 'po'){
		$data      = todate($_POST['data']);
		$ora       = $_POST['ora'].':'.$_POST['minutat'];
	$qry1 = "insert into tik_tiketat(krijimi, admin, dega, lloji, klienti, adresa, subjekti, pershkrimi, prioriteti,
			per_daten, punetori1) values(now(), $adminid, '$departamenti', '2', '$klienti', '$adresa', 
			'$subjekti', '$pershkrimi', '$prioriteti', concat('$data', ' ', '$ora'), '$punetori')";
	}
	else
	$qry1 = "insert into tik_tiketat(krijimi, admin, dega, lloji, klienti, adresa, subjekti, pershkrimi, prioriteti,
			punetori1) values(now(), $adminid, '$departamenti', '2', '$klienti', '$adresa', 
			'$subjekti', '$pershkrimi', '$prioriteti', '$punetori')";
			
	echo "<div class=thate>
		  <div class=titull>Novi nalog</div>";
	mysql_query($qry1) or die("<p>Tiketa nuk u hap, ju lutem provone perseri</p>");
	echo "<p><div align=center>Nalog uspesno otvoren.</p><br>";
	echo "<img src=\"images/iconspng/check-64.png\" width=50 height=50>";
	echo "<p>[ <a href=listafaturav.php?user=". $_GET['user']. "><-Nazad</a> ]</p>";
	echo "</div></div>";
	return;
}	
?>
<head>
<link rel="stylesheet" type="text/css" href="../stili.css">
</head>
<body>
<div class=thate>
<div class=titull>Novi nalog</div>
<?php 
	$privilegj=61;
	include 'privilegj.php'; ?>
<p>[ <a href=listafaturav.php?user=<?php echo $_GET['user']; ?>><-Nazad</a> ]</p>
<h2> &nbsp;Novi nalog</h2>
<form name shto_tikete method=post action=shto_tiket.php?user=<?php echo $_GET['user']; ?>>
<table border=0>
<tr><td>
<table border=0>
<tr>
	<td>Uplatno mesto:
	<td><select name=departamenti>
			<option value=1>Partes</option>
			<option value=2>Kusce</option>
			<option value=3>Teren</option>
			</select>
<tr>
	<td>Korisnik:
	<td><input type=text name=klienti value='<?php echo $_GET['user']; ?>' readonly>
<tr>
	<td>Adresa:
	<td><input type=text name=adresa>
<tr>
	<td>Predmet: 
	<td><input type=text name=subjekti placeholder="Kratak opis" maxlength="35">
<tr>
	<td>Opis:
	<td><textarea name=pershkrimi cols=20 rows=5 placeholder="Detaljan opis, ako je potrebno."></textarea>
<tr>
	<td>Prioritet:
	<td><select name=prioriteti>
			<option value=1> 1 </option>
			<option value=2> 2 </option>
			<option value=3 selected> 3 </option>
			</select>
<tr>
	<td>Radnik:
	<td><select name=punetori>
		<?php 
			$qryp = "select idpunetori, emri, mbiemri from tik_punetoret";
			$rezp = mysql_query($qryp) or die('<p>Ngecje te punetoret</P>');
			echo "<option value=''>&nbsp;</option>";
			while($p = mysql_fetch_row($rezp))
				echo "<option value=$p[0]>$p[1] $p[2]</option>";
		?>
</table>
<td valign=top>
<fieldset>
<legend>Termin</legend>
<table border=0>
<tr>
	<td>Termin:
	<td><input type=radio name=me_termin value=jo checked>Ne<br>
		<input type=radio name=me_termin value=po>Da
<tr >
	<td >Datum:
	<td ><table border=0><tr><td><input type=text name=data readonly>
	<td valign=center<a onclick="displayDatePicker('data', false, 'dmy', '.');" ><img src=images/iconspng/calendar.png width="25" height="25"></a>
	</table>
<tr>
	<td> Vreme:<td><select name=ora>
			<option value=10>10</option>
			<option value=11>11</option>
			<option value=12>12</option>
			<option value=13>13</option>
			<option value=14>14</option>
			<option value=15>15</option>
			<option value=16>16</option>
			<option value=17>17</option>
			<option value=18>18</option>
			<option value=19>19</option>
			<option value=20>20</option></select>:
			<select name=minutat>
			<option value=00>00</option>
			<option value=05>05</option>
			<option value=10>10</option>
			<option value=15>15</option>
			<option value=20>20</option>
			<option value=25>25</option>
			<option value=30>30</option>
			<option value=35>35</option>
			<option value=40>40</option>
			<option value=45>45</option>
			<option value=50>50</option>
			<option value=55>55</option></select>
</form>
</table>
</fieldset>
<tr>
	<td>
	<td ><input type=submit name=submit value=" Sacuvaj ">
</table>
<?php qkyqu(); ?>
</body>