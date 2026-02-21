<head>
<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
?>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<body>

<?php
	$username = $_GET['user'];
	include 'funksionet.php';
    kyqu();
	
	echo "[ Ugovori ] ";
	echo "[ <a href=shtokontrate.php?user=$username >Novi Ugovor</a> ] ";
	echo "[ <a href=listafaturav.php?user=$username >Racuni</a> ]<br><br>";
	$adminid = $_SESSION['id'];

	$privilegj=14;
	include 'privilegj.php';
	
	$qrt_total = "select count(*) from fat_kontratat where klienti='$username'";
	$rs_total = mysql_query($qrt_total) or die("Ngecje te numri total");
	$total = mysql_fetch_row($rs_total);
	// nr total i faturave per faqe
	//echo "<p>$qrt_total</p>";
	//echo "<p>$total</p>";
	$paging = 15;
	if(isset($_GET['page']))
		$page=$_GET['page']-1;
	else
		$page=0;
	$start = $paging * $page;
	
	if($page < 0 || $page > ceil($total[0]/$paging)){
		echo "<p>Diqka keni dhene gabim !</p>";
		echo "<p>page= $page</p>";
		return;
	}
	
    $query = "select fat_kontratat.id, fat_kontratat.lloji, prej, deri, data_nenshkrimit, fat_admin.username, vazhdim
			 from fat_kontratat left join fat_admin
			 on fat_kontratat.admin = fat_admin.id
			 where klienti ='".$username."' order by fat_kontratat.id desc limit $start, $paging";
	$result = mysql_query($query) or die("<br>Gabime ne sql <br>");
?>
	<table class=raport border=1>
	<tr>
		<th>Broj
		<th>Tip
		<th>Od
		<th>Do
		<th>Datump potpisa
		<th>Menadzer
		<th>Nastavak
		<th>
<?php
	while($rez = mysql_fetch_row($result)){
        echo "<tr class=rend>";
        echo "<td class=raport>". $rez[0];
		echo "<td class=raport>";
		if($rez[1]==1)
			echo "Ugovor za internet";
		if($rez[1]==2)
			echo "Ugovor za opremu";
        echo "<td class=raport>". data($rez[2]);
        echo "<td class=raport>". data($rez[3]);
        echo "<td class=raport>". data($rez[4]);
        echo "<td class=raport> $rez[5]";
        echo "<td class=raport>";
		if($rez[6]==0) echo "Ne";
		else echo "Da";
		
		if($rez[1]==1)
			echo "<td class=raport align=center> <a target=\"_blank\" href=kontrateinterneti.php?id=$rez[0]>";
		if($rez[1]==2)
			echo "<td class=raport align=center> <a target=\"_blank\" href=kontrateepajisjeve.php?id=$rez[0]>";
		echo "<img border=0 src=images/iconspng/printer.png width=20 height=20 alt=Printo></a>";
	}
    qkyqu();
	echo "</table><br><font face=verdana size=2>";
	
	echo "<a href=\"listafaturav.php?user=$username&page=1\"><div class=divlink> << </div></a>&nbsp;";
	if($page > 0)
		echo "<a href=\"listafaturav.php?user=$username&page=". ($page) ."\"><div class=divlink> < </div></a>&nbsp;";
	else 
		echo "<div class=divlink> < </div>&nbsp;";
	echo "<div style=\"float:left; padding:1 10; border:1;\">". ($page+1). "</div>";
	if($page < floor($total[0]/$paging))
		echo "<a href=\"listafaturav.php?user=$username&page=". ($page+2)."\"><div class=divlink> > </div></a>&nbsp;";
	else
		echo "<div class=divlink> > </div>&nbsp;";
	echo "<a href=\"listafaturav.php?user=$username&page=". (ceil($total[0]/$paging)) ."\"><div class=divlink> >> </div></a>&nbsp;";
	echo " Broj stranica: ". (ceil($total[0]/$paging));
?>
</BODY>
</HTML>
