<!DOCTYPE html>
<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<style>
td{
	border-color:grey;
}
</style>
</head>
<?php
include 'funksionet.php';
if(isset($_GET['user'])){
    $user = $_GET['user'];
	kyqu();
	
	$adminid = $_SESSION['id'];
	$privilegj=15;
	include 'privilegj.php';
	echo "[ <a href=listafaturav.php?user=$user><- Nazad</a> ]";
	echo "<br><h2>Istorija korisnika $user</h2>";
	// gjejm llojin e klientit kabllor apo wireless
	$qry_lloji = "select acctype from rm_users where username='$user' limit 1";
	$rez_lloji = mysql_query($qry_lloji) or die('ngecje te lloji');
	$lloji = mysql_fetch_row($rez_lloji);
	if($lloji[0] == 0) {
		$query = "select DAYNAME(AcctStartTime), date(AcctStartTime), date(AcctStopTime), sum(AcctInputOctets)/1048576, ".
             " sum(AcctOutputOctets)/1048576 from radacct ".
             " where UserName = '".$user .
             "' and AcctStartTime between date(now() - interval + 3 month) and now() ".
             " group by day(AcctStartTime) ".
             " order by AcctStartTime desc";

		$result = mysql_query($query) or die('gabime ne perzgjedhje te tedhenave');
		$ngjyra='#CCCCFF'; ?>
		<body style="padding: 10px">
		<table class=raport border=1>
			<tr>
			<th>Dan
			<th>Datum
			<th>Datum
			<th>Download
			<th>Upload

		<?php while ($rez = mysql_fetch_row($result)){ ?>
			<tr class=rend>
			<td ><font face=verdana size=2><?php echo dita($rez[0]); ?>&nbsp;
			<td ><font face=verdana size=2><?php echo data($rez[1]); ?>&nbsp;
			<td ><font face=verdana size=2><?php echo data($rez[2]); ?>&nbsp;
			<td align=right><font face=verdana size=2><?php echo number_format($rez[4], 2, '.', ' '); ?>&nbsp MB
			<td align=right><font face=verdana size=2><?php echo number_format($rez[3], 2, '.', ' '); ?>&nbsp MB
			<?php
		//qkyqu();
		}
	} //lloji
	if($lloji[0] == 6){
		$qry_data = "select distinct(date(koha)) from fat_onlinecm where username='$user' order by date(koha) desc limit 31";
		$rez_data = mysql_query($qry_data) or die('Ngecje te data');
		echo "<table class=raport border=1>";
		while($data = mysql_fetch_row($rez_data)){
			echo "<tr><td rowspan=3 valign=center><font size=1>".data($data[0])."</td>";
			$qry_online = "select time(koha), `on` from fat_onlinecm where username='$user' and date(koha) = '$data[0]' order by koha";
			$rez_online = mysql_query($qry_online) or die('ngecje te online '.$qry_online);
			
			echo "<tr>";
			$qry_online1 = "select time(koha), `on` from fat_onlinecm where username='$user' and date(koha) = '$data[0]' order by koha";
			$rez_online1 = mysql_query($qry_online1) or die('ngecje te online '.$qry_online1);
			while($on = mysql_fetch_row($rez_online1)){
				if($on[1] == 1)
					echo "<td bgcolor=blue style=\"padding:0px;font-size:6px;\"><font size=1>&nbsp;</td>";
				else
					echo "<td bgcolor=red style=\"padding:0px;font-size:6px;\"><font size=1>&nbsp;</td>";
			}
			
			echo "<tr>";
			$qry_online2 = "select hour(koha), count(hour(koha)) from fat_onlinecm
					where username='$user' and date(koha) = '$data[0]' group by hour(koha) order by koha";
			$rez_online2 = mysql_query($qry_online2) or die('ngecje te online '.$qry_online2);
			while($on1 = mysql_fetch_row($rez_online2)){
				echo "<td colspan=$on1[1]><font size=1>$on1[0]";
			}
			echo "<tr><td><font size=1>&nbsp;";
		}
		echo "</table>";
	}
}
echo "</table><br> ";
echo "[ <a href=listafaturav.php?user=$user><- Izlaz</a> ]"; 
qkyqu();
?>
</body>