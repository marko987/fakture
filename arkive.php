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
<script type="text/javascript">

</script>
</head>
<body style="padding:0;">
<?php
include 'funksionet.php';
$username = $_GET['user'];

echo "<div class=thate>";
echo "<div class=titull>Posalji u arhivu</div>";
echo "<div style=\"padding-left:10\">";
$privilegj=13;
include 'privilegj.php';

if(isset($_POST['submit']))
    arkivo();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
	$adminid = $_SESSION['id'];
    $username = $_GET['user'];
	kyqu();
	$mundet=1;

	$qry_arkive = "select enableuser from rm_users where username='$username'";
	$rez_arkive = mysql_query($qry_arkive) or die('Ngecje te arkivat');
	$rez = mysql_fetch_row($rez_arkive);
	if($rez[0]==0){
		echo "<p>Korisnik $username je vec poslat u arhivu</p>";
		$mundet = 0;
	}
	$qry_faturat ="select count(*) from fat_faturat where username='$username' and data_pag is null";
	$rez_faturat = mysql_query($qry_faturat) or die('Ngecje te faturat');
	$rezf = mysql_fetch_row($rez_faturat);
	if($rezf[0]>0){
		echo "<p>Korisnik $username ima neplacene racune!</p>";
		$mundet = 0;
	}
	$qry_pajisjet = "select count(*) from fat_pajisjet where username='$username' and data_kthimit is null";
	$rez_pajisjet = mysql_query($qry_pajisjet) or die('Ngecje te faturat');
	$rezp=mysql_fetch_row($rez_pajisjet);
	if($rezp[0]>0){
		echo "<p>Korisnik $username nije vratio opremu!</p>";
		$mundet = 0;
	}
	if($mundet == 0){
		echo "<p>Korinik $username se ne moze poslati u arhivu !</p>";
	}
	else{
		echo "<p>Korisnik $username ce biti poslat u arhivu<p>";
		echo "<form method=post action=arkive.php?user=$username>";
		echo "<input type=submit name=submit value=Arhiva>";
	}
	echo "<br><br><br>";
    echo "[ <a href=listafaturav.php?user=$username>Racuni</a> ] ";
    echo " [ <a href=listapajisjev.php?username=$username>Oprema</a> ]<br><br>";
	qkyqu();
}

function arkivo(){
	kyqu();
	$username = $_GET['user'];
	$qry_arkiv = "update rm_users set enableuser=0 where username='$username' limit 1";
	mysql_query($qry_arkiv) or die("<p>Arkiva nuk u be $qry_arkiv<p>". mysql_error());
	echo "<p>Korisnik $username je uspesno poslat u arhivu!<p>";
    echo "[ <a target=_top href=faturimi.php?user=$username>Vertetohu</a> ] ";
	qkyqu();
}
?>