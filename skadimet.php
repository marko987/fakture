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
		document.getElementById("prej").disabled = false;
		document.getElementById("deri").disabled = false;
    }
	else{
		document.getElementById("prej").disabled = true;
		document.getElementById("deri").disabled = true;
	}
}
</script>
</head>
<!-- qetu eshte body -->
<body>
<font face=verdana size=2>
<?php
	$privilegj=35;
	include 'privilegj.php';
?>
<form name=forma method="POST" action=raportet.php?cont=skadimi>
<h3>izvestaj isteka</h3>
<table border="0">
	<tr>
		<td><font face=Verdana size=2>Prikazi:
		<td><select name=koha id=koha onchange="ndryshimi();">
			<option value=data>Do danas</option>
			<option value=1>U naredna 4 dana</option>
			<option value=5>5 do 15 dana</option>
			<option value=16>16 do 30 dana</option>
			<option value=31>tokom 30 dana</option>
			</select>
	<div id=divdata style="display: none;">
	<tr>
		<td colspan=2><font face=verdana size=2><br>ili u periodu
	<tr>
		<td><font face=verdana size=2>Od:
		<td><font face=verdana size=2><input type="text" class=kalendar name="prej" id="prej" size="20" readonly onclick="displayDatePicker('prej', false, 'dmy', '.');">
	<tr>
		<td><font face=verdana size=2>Do: 
		<td><font face=verdana size=2><input type="text" class=kalendar name="deri" id="deri" size="20" readonly onclick="displayDatePicker('deri', false, 'dmy', '.');">
	</div>
	<tr>
	  <td>&nbsp;</td>
	  <td><font face=verdana size=2><input type="submit" value="Prikazi" name="submit">
		</font></td>
	</tr>
</table>
</form>
<?php 

if (isset($_POST['submit'])){
	$koha = $_POST['koha'];
	$count = 0;
	if(isset($_POST['prej'])){
		$prej = todate($_POST['prej']);
		$deri = todate($_POST['deri']);
		$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, date(rm_users.expiration), rm_users.enableuser
			from rm_users where date(expiration) between '$prej' and '$deri'
			order by rm_users.expiration";
	}
	else {
		switch ($koha) {
			case '1':
				$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, date(rm_users.expiration), rm_users.enableuser
						from rm_users where 
						date(expiration) between date_add(date(now()), interval -4 day) and date(now()) order by date(expiration)";
				break;
			case '5':
				$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, date(rm_users.expiration), rm_users.enableuser
						from rm_users where 
						date(expiration) between date_add(date(now()), interval -15 day) and date_add(date(now()), interval -5 day) order by date(expiration)";
				break;
			case '16':
				$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, date(rm_users.expiration), rm_users.enableuser
						from rm_users where 
						date(expiration) between date_add(date(now()), interval -30 day) and date_add(date(now()), interval -16 day) order by date(expiration)";
				break;
			case '31':
				$query = "select rm_users.username, rm_users.firstname, rm_users.lastname, rm_users.address, rm_users.city, rm_users.mobile, rm_users.createdby, date(rm_users.expiration), rm_users.enableuser
						from rm_users where 
						date(expiration) < date_add(date(now()), interval -31 day) order by date(expiration)";
				break;
		}
	}

 
	$result = mysql_query($query) or die("Greska u izboru!"); ?>
	<table class=raport border=1>
	<tr>
		<th>Nalog istice
		<th>Korisnicko ime
		<th>Ime
		<th>Prezime
		<th>Adresa
		<th>Grad
		<th>Telefon
		<th>Registrovao
<?php
	$shenimet = "UserName\tEmri\tMbiemri\tAdresa\tQyteti\tShteti\tData kyqjes\n";
	while ($rez = mysql_fetch_row($result)){ 
		$shenimet .= "$rez[7]\t$rez[0]\t$rez[1]\t$rez[2]\t$rez[3]\t$rez[4]\t$rez[5]\t$rez[6]\n";?>
		<tr class=rend>
			<td class=raport><?php echo data($rez[7]); ?>
			<td class=raport <?php if ($rez[8] == 0) echo "bgcolor=red"; ?>><?php echo $rez[0]; ?>
			<td class=raport><?php echo $rez[1]; ?>
			<td class=raport><?php echo $rez[2]; ?>
			<td class=raport><?php echo $rez[3]; ?>
			<td class=raport><?php echo $rez[4]; ?>
			<td class=raport><?php echo $rez[5]; ?>
			<td class=raport><?php echo $rez[6]; $count++;
	}
	echo "</table>";
	echo "Ukupno: $count<br>"; ?>
	<form action=toexcel.php method=post>
	<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
	<input type=submit name=submit value="Sacuvaj u excel">
	</form>
	<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->
<?php } 
qkyqu();
?>