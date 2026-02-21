<?php
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];

	kyqu();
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
$privilegj=34;
include 'privilegj.php';
?>
<h2>Izvestaj duga</h2>
<p>Sledeca tabela prikazuje sve neplacene racune za korisnike.</p>
<?php
	$count = 0;
	$query = "select fat_faturat.id, fat_faturat.username, fat_admin.username, fat_faturat.prej, fat_faturat.deri,
			fat_faturat.pershkrimi, fat_faturat.vlera
			from fat_faturat left join fat_admin
			on fat_faturat.admin = fat_admin.id
			where fat_faturat.data_pag is null or fat_faturat.data_pag = '0000-00-00 00:00:00' order by prej";
 
	$result = mysql_query($query) or die("gabime ne perzgjedhje"); ?>
	<table class=raport border=1>
	<tr>
		<th>Broj
		<th>Korisnik
		<th>Prodavac
		<th>Od	
		<th>Do	
		<th>Napomena
		<th>Iznos
<?php
	$shenimet = "ID\tKlienti\tShitesi\tPrej\tDeri\tPershkrimi\tVlera\n";
	while ($rez = mysql_fetch_row($result)){ 
		$shenimet .= "$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\n";?>
		<tr class=rend>
			<td class=raport><?php echo $rez[0]; ?>
			<td class=raport><?php echo $rez[1]; ?>
			<td class=raport><?php echo $rez[2]; ?>
			<td class=raport><?php echo $rez[3]; ?>
			<td class=raport><?php echo $rez[4]; ?>
			<td class=raport><?php echo $rez[5]; ?>
			<td class=raport><?php echo $rez[6]; $count += $rez[6]; 
	}
	echo "<tr border=0><td><td><td><td><td><td class=detail>Ukupno:<td class=detail>$count";
	echo "</table>";
	qkyqu();
	?>
	<form action=toexcel.php method=post>
	<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
	<input type=submit name=submit value="Sacuvaj u excel">
	</form>
	<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->