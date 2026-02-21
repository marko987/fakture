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
echo "<div class=titull>Pauza</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
	$adminid = $_SESSION['id'];
	$privilegj=29;
	include 'privilegj.php';
	
    $username = $_GET['user'];
	kyqu();

	//Nese klienti e ka nje fature borgj
	$qry_pauze = "select prej, deri, datediff(deri, prej), datediff(date(now()), prej), datediff(deri, date(now())), pershkrimi
			from fat_faturat where fat_faturat.username='$username' and (pershkrimi like 'Parapagim per internet%' or pershkrimi like 'Pauze')
			order by id desc limit 1";
	$rez_pauze = mysql_query($qry_pauze) or die("<p>Ngecje te borgjet <p>");
	$pauze = mysql_fetch_row($rez_pauze);
	
	//Nese klienti veq eshte ne pauze, nxjerre nga pauza
	if($pauze[5] == "Pauze"){
		echo "<p>Klientin <b>$username</b> hiqe nga pauza dhe vazhdoja internetin</p>";
		echo "<form method=post action=pauze.php?user=$username>";
		echo "<input type=submit value=Vazhdoja name=submit>";
		echo "<br><br>";
    	echo "[ <a href=listafaturav.php?user=$username><- Nazad</a> ]<br><br>";
    	return;
	}
	/* 
	Nuk ka pauze nese
	Klienti veq eshte ne pauze ose afatizim 3 ditor
	klientit i kan mbet sepaku edhe 4 dite
	*/
	if($pauze[4] < 4){
		echo "<p>Korisnik $username ne moze uci u pauzu !</p>";
		echo "[ <a href=listafaturav.php?user=$username><-Nazad</a> ]<br><br>";
		exit;
	}
	
	// Dergojme klientin ne pauze
	echo "<p>Klientin <b>$username</b> dergoje ne pauze</p>";
	echo "<form method=post action=pauze.php?user=$username>";
	echo "<input type=submit value=Pauze name=submit>";
	echo "<br><br>";
    echo "[ <a href=listafaturav.php?user=$username><- Nazad</a> ]<br><br>";
	qkyqu();
}

function ruaj(){
	$username = $_GET['user'];
	$submit = $_POST['submit'];

	if($submit=='Pauze'){
	    kyqu();
	    $query = "update rm_users set expiration=now() where username='$username'";
	    mysql_query($query) or die("Klienti nuk hyri ne pauze!");
	    $query = "update fat_faturat set pershkrimi='Pauze' where username='$username' order by id desc limit 1";
	    mysql_query($query) or die("<p>Pershkrimi i fatures nuk ndryshoi</p>");
    
		echo "<div align=center><p>Klienti <b>$username</b> hyri ne pauze me sukses</p>";
		echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p></div>";
		echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Mbrapa</a> ]";
	}

	if($submit=='Vazhdoja'){
	    kyqu();
		
		// expiration
		$qry_exp = "select date(expiration) from rm_users where username='$username' limit 1";
		$rez_exp = mysql_query($qry_exp) or die ("<p>ngecje te expiration</p>");
		$expiration = mysql_fetch_row($rez_exp);
		
	    $qry_max = "select max(deri), time(data_pag), data_pag 
				from fat_faturat 
				where username='$username' and (pershkrimi like 'Parapagim per internet' or pershkrimi like 'Pauze')";
	    $rez_max = mysql_query($qry_max) or die('Ngecje 1');
	    $rezm = mysql_fetch_row($rez_max);
		
		$date1 = date_create($expiration[0]);
		$date2 = date_create(substr($rezm[0], 0, 10));
		$diff = date_diff($date2, $date1); 
		$diff = $diff->format("%a");            //ditet prej sot deri te expiration
		$sot = date_create(date("Y-m-d"));
		
		$skadimi = date_add($sot, date_interval_create_from_date_string($diff." days"));
		$skadimi = date_format($skadimi,"Y-m-d");

	    $query = "update rm_users set expiration=concat('$skadimi',' ', time(now())) where username='$username'";
	    mysql_query($query) or die("Klienti nuk iu vazhdua interneti! $query");

	    if(is_null($rezm[2]))
	    	$query = "update fat_faturat set pershkrimi='Parapagim per internet - BORGJ', deri=concat('$skadimi',' ', time(now())) 
				where username='$username' and pershkrimi='Pauze' order by id desc limit 1";
	    else
	    	$query = "update fat_faturat set pershkrimi='Parapagim per internet', deri=concat('$skadimi',' ', time(now())) 
				where username='$username' and pershkrimi='Pauze' order by id desc limit 1";
	    mysql_query($query) or die("Pershkrimi i fatures nuk ndryshoi");
    
		echo "<div align=center><p>Klientit <b>$username</b> iu vazhdua interneti me sukses</p>";
		echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p></div>";
		echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Mbrapa</a> ]";
	}
	qkyqu();
}

?>
