<!DOCTYPE html>
<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css" />
</head>
<body>
<?php 
	$username = $_GET['user'];
	include 'funksionet.php';
    kyqu();
	
	$privilegj=21;
	include 'privilegj.php';
	
	$qrt_total = "select count(*) from fat_faturat where username='".$username."'";
	$rs_total = mysql_query($qrt_total) or die('Ngecje te numri total '. mysql_error());
	$total = mysql_fetch_row($rs_total);
	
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
	
    $query = "select id, date(prej), date(deri), date(data_pag), Pershkrimi, rm_services.srvname, vlera ".
			 " from fat_faturat left join rm_services
			 on fat_faturat.paketa = rm_services.srvid where username ='".$username."' order by prej desc, id desc limit 25"; /*$start, $paging";*/
	$result = mysql_query($query) or die("<br>Gabime ne sql $query <br>"); 
?>
	<table class='raport' border=1>
	<tr>
		<th width="40">Br.</th>
    	<th>Od</th>
 	   	<th>Do</th>
    	<th>Datum placanja</th>
    	<th> Opis </th>
    	<th>Usluga</th>
    	<th width='50'>Iznos</th>
    	<th width="25">&nbsp;</th>
    </tr>
<?php
	while($rez = mysql_fetch_row($result)){
        echo "<tr class=rend>";
        echo "<td class=raport align=center>";
        if(is_null($rez[3]) or $rez[3]=="0000-00-00")
        	echo "<a href=paguaj_fature.php?user=$username&id=$rez[0]>$rez[0]</a>";
        else
        	echo $rez[0];
        echo "<td class=raport width=70 align=center>". data($rez[1])."</td>";
        echo "<td class=raport width=70 align=center>". data($rez[2])."</td>";
        echo "<td class=raport width=70 align=center>". data($rez[3])."</td>";
        echo "<td class=raport class=raport>$rez[4]</td>";
        echo "<td class=raport class=raport>$rez[5]</td>";
        echo "<td class=raport align=right>$rez[6]</td>";
        echo "<td class=raport align=center><a target=\"_blank\" href=printpdf.php?id=$rez[0]>";
        echo "<img border=0 src=images/iconspng/printer.png width=20 height=20 alt=Printo></a></td></tr>";
	}
	echo "</table><br>";
	/*
	if($page > 0)
		echo "<a href=\"listafaturav.php?user=$username&page=1\"><div class=divlink> << </div></a>&nbsp;";
	else
		echo "<div class=divlink> << </div>&nbsp;";

	if($page > 0)
		echo "<a href=\"listafaturav.php?user=$username&page=". ($page) ."\"><div class=divlink> < </div></a>&nbsp;";
	else 
		echo "<div class=divlink> < </div>&nbsp;";

	echo "<div style=\"float:left; padding:1 10; border:1;\">&nbsp;". ($page+1). "&nbsp;</div>";
	
	if($page < floor($total[0]/$paging))
		echo "<a href=\"listafaturav.php?user=$username&page=". ($page+2)."\"><div class=divlink> > </div></a>&nbsp;";
	else
		echo "<div class=divlink> > </div>&nbsp;";

	if($page < floor($total[0]/$paging))
		echo "<a href=\"listafaturav.php?user=$username&page=". (ceil($total[0]/$paging)) ."\"><div class=divlink> >> </div></a>&nbsp;";
	else
		echo "<div class=divlink> >> </div>&nbsp;";
	echo " Total pages: ". (ceil($total[0]/$paging))."</font>";*/
	qkyqu();
?>
</body>
