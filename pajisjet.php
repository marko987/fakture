<?php
	//session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];

	kyqu();
	/*
	Ky fajll paraqet raportin e pajisjeve te pa kthyera
	perdoret te raportet
	*/
?>
<head>
<script >
function ndryshimi(){
	var a=document.getElementById("koha").value;
    if(a=="data"){
		document.getElementById("data").disabled = false;
    }
	else{
		document.getElementById("data").disabled =true;
	}
}
</script>
</head>
<!-- qetu eshte body -->
<body>
<font face=verdana size=2>
<?php
$privilegj=38;
include 'privilegj.php';
	echo "<h2>&nbsp;Oprema za povratak</h2>";
	$count = 0;
	$query = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.pershkrimi, fat_pajisjet.data_marrjes,
		fat_admin.username, fat_pajisjet.kaucion
		from fat_pajisjet left join fat_admin
		on fat_pajisjet.admin = fat_admin.id
		where fat_pajisjet.data_kthimit is null or fat_pajisjet.data_kthimit = '0000-00-00 00:00:00'
		order by data_marrjes;";
 
	$result = mysql_query($query) or die("gabime ne perzgjedhje"); ?>
	<table class=raport border=1>
	<tr>
		<th>Broj
		<th>Korisnik
		<th>Uredjaj
		<th>Serijski broj
		<th>Napomena
		<th>Datum povratka
		<th>Davalac
		<th>Kaucija
<?php
	$shenimet = "ID\tKlienti\tPajisja\tSeriali\tPershkrimi\tData marrjes\tDhenesi\tKoment\n";
	while ($rez = mysql_fetch_row($result)){ 
		$shenimet .= "$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\t$rez[7]\n";?>
		<tr class=rend>
			<td class=raport><?php echo $rez[0]; ?>
			<td class=raport><?php echo $rez[1]; ?>
			<td class=raport><?php echo $rez[2]; ?>
			<td class=raport><?php echo $rez[3]; ?>
			<td class=raport><?php echo $rez[4]; ?>
			<td class=raport><?php echo data($rez[5]) ?>
			<td class=raport><?php echo $rez[6]; ?>
			<td class=raport><?php echo $rez[7]. " &euro;"; $count ++; 
	}
	echo "<tr border=0><td><td><td><td><td><td><td class=detail>Ukupno:<td class=detail>$count";
	echo "</table>";
	//qkyqu();
	?><br><br>
	<form action=toexcel.php method=post>
	<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
	<input type=submit name=submit value="Sacuvaj u excel">
	</form>
	<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->