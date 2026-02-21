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
	$username = $_GET['username'];
	include 'funksionet.php';
    kyqu();
	
	$adminid = $_SESSION['id'];
	$privilegj=52;
	include 'privilegj.php';
	$rend = 1;
	
	echo "[ <a href=listafaturav.php?user=$username><- Racuni</a> ] ";
	echo "[ <a href=shtopajisje.php?user=$username>Dodaj opremu</a> ] ";
	echo "<br><br>";
	$qrt_total = "select count(*) from fat_pajisjet where username='$username'";
	$rs_total = mysql_query($qrt_total) or die('Ngecje te numri total');
	$total = mysql_fetch_row($rs_total);

	// nr total i pajisjeve per faqe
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
	
    $query = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.emri, fat_pajisjet.seriali, fat_pajisjet.pershkrimi, 
    		data_marrjes, data_kthimit, fat_admin.username, fat_pajisjet.pranoi, fat_pajisjet.kaucion ".
			 "from fat_pajisjet left join fat_admin 
			 on fat_pajisjet.admin = fat_admin.id where fat_pajisjet.username ='".$username."' order by fat_pajisjet.id asc limit $start, $paging";
	$result = mysql_query($query) or die("<br>Gabime ne sql $query <br>");
?>
	<table class=raport border=1>
	<tr>
		<th>Br.
		<th>Ime
		<th>Serijski broj
		<th>Opis
		<th>Datum montaze
		<th>Kaucija
		<th>Datum vracanja 
		<th>Zabelezeno
		<th>Potvrdjeno
		<th>
<?php
	while($rez = mysql_fetch_row($result)){
        echo "<tr class=rend height=20>";
    	echo "<td align=center><font face=verdana size=1>$rez[0]</a>";
        echo "<td><font face=verdana size=1>". $rez[2];
        echo "<td><font face=verdana size=1>". $rez[3];
        echo "<td><font face=verdana size=1>". $rez[4];
        echo "<td><font face=verdana size=1>". data($rez[5]);
		echo "<td><font face=verdana size=1>". $rez[9];
        echo "<td><font face=verdana size=1>". data($rez[6]);
        echo "<td><font face=verdana size=1> $rez[7]";
        if(!is_null($rez[8])){
	        $qry_admin = "select fat_admin.username from fat_admin where fat_admin.id = $rez[8]";
    	    $rez_admin =mysql_query($qry_admin) or die ("ngecje te admin");
        	$radmin = mysql_fetch_row($rez_admin);
        	echo "<td ><font face=verdana size=1>$radmin[0]";
        }
        else  echo "<td ><font face=verdana size=1>$rez[8]";
		if(is_null($rez[6]) || $rez[6] =='0000-00-00 00:00:00')
			echo "<td><a href=kthepajisje.php?user=$username&id=$rez[0] title=\"Kthe pajisjen\"><img src=images/iconspng/arrow_left.png height=20 width=20></a>";
		else
			echo "<td><a target=_blank href=deftes_kaucioni.php?user=$username&id=$rez[0] title=\"Printo Deftesen\"><img src=images/iconspng/printer.png height=22 width=22></a>";
	}
    qkyqu();
	echo "</table><br><font face=verdana size=2>";
	
	echo "<a href=\"listapajisjev.php?user=$username&page=1\"><div class=divlink> << </div></a>&nbsp;";
	if($page > 0)
		echo "<a href=\"listapajisjev.php?user=$username&page=". ($page) ."\"><div class=divlink> < </div></a>&nbsp;";
	else 
		echo "<div class=divlink> < </div>&nbsp;";
	echo "<div style=\"float:left; padding:1 10; border:1;\">". ($page+1). "</div>";
	if($page < floor($total[0]/$paging))
		echo "<a href=\"listapajisjev.php?user=$username&page=". ($page+2)."\"><div class=divlink> > </div></a>&nbsp;";
	else
		echo "<div class=divlink> > </div>&nbsp;";
	echo "<a href=\"listapajisjev.php?user=$username&page=". (ceil($total[0]/$paging)) ."\"><div class=divlink> >> </div></a>&nbsp;";
	echo " Broj stranice: ". (ceil($total[0]/$paging));
	/*for($i=1; $i<=floor($total/$paging)+1; $i++){
		echo "<a href=\"listapajisjev.php?user=$username&page=$i\"><div class=divlink> $i </div></a>&nbsp;";
	}*/
?>
</BODY>
</HTML>
