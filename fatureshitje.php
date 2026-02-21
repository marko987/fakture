<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
?>
<!-- shtimi i nje fature te re -->
<head>
</script>
<script language="JavaScript" src=skripta.js>
</script>
<link rel="stylesheet" type="text/css" href="stili.css" />
</head>

<body style="padding:0;">
<?php
include 'funksionet.php';
echo "<div class=thate>";
echo "<div class=titull>Racun</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
	$adminid = $_SESSION['id'];
	$privilegj=28;
	include 'privilegj.php';
	
	kyqu(); ?>
	
	<br><h2> Racun</h2><br><br>
	<table border=0>
	<form method=post action=fatureshitje.php>
	<tr>
		<td class=details>Opis:
		<td><textarea rows="4" name="pershkrimi" cols="30" placeholder='Opisi prodaju'></textarea>
	<tr>
		<td class=details>Troskovi:
		<td><input type=text name=qmimi>
	<tr>
		<td>
		<td>
	<tr>
		<td class details>
		<td ><input type=submit name=submit value=Sacuvaj onclick="this.form.submit();this.disabled=true;">&nbsp;&nbsp;<input type=button value=Otkazi onclick="window.close();">
		</table>
	</form>	
		<?php
	//}
	echo "<br>";
	qkyqu();
}

function ruaj(){
    $pershkrimi = $_POST['pershkrimi'];
    $qmimi = $_POST['qmimi'];
	
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	
    kyqu();

	if($adminid < 1){
		echo "<p>Ngecje te administratori</p>";
		echo "<p>fatura NUK u ruajt</p>";
		exit;
	}
	
    $query = "insert into fat_faturat (username, admin, prej, deri, data_pag, pershkrimi, vlera) 
	values('shitje', '$adminid', date(now()), date(now()), now(), '$pershkrimi', $qmimi)";
   
    mysql_query($query) or die("Te dhenat nuk u ruajten, [ <a href=fatureshitje.php>Provo perseri</a> ]<br><br>");
    
	echo "<div align=center><p>Prodaja je uspesno obavljena</p>";
	echo "<img src=images/iconspng/check-64.png><br><br>";
    
	echo "[ <a href=fatureshitje.php>Druga prodaja</a> ] ";
    echo "[ <a href onclick=\"window.close();\">Otkazi</a> ]<br><br>";	
    qkyqu();
}
?>