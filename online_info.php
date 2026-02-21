<!DOCTYPE html>
<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin_id = $_SESSION['id'];
	$admin = $_SESSION['admin'];
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
<script language="JavaScript" src=js_logoff.js></script>
<script type="text/javascript">
</script>
<link rel="stylesheet" type="text/css" href="stili.css" />
<style>
table{
	border-collapse: separate;
}
td {
	margin: 2px 1px 1px 1px;
	font-size: 14px;
}
</style>
</head>
<body onload="logoff()">
<?php 
	include 'funksionet.php';
	kyqu();
	if(isset($_GET['user']))
		$username=$_GET['user'];
	else
	{
		echo "<p> Nuk eshte dhene emri i klientit </p>";
		exit;
	}
	$qry_lloji = "select acctype from rm_users where username='$username'";
	$rez_lloji = mysql_query($qry_lloji) or die("Ngecje te emri");
	$lloji = mysql_fetch_row($rez_lloji);
	
	// per klientat e wirelessit
	if($lloji[0] == 0)
	{					
		$qry_user = "select rm_users.username, rm_users.enableuser, rm_users.createdby, rm_users.createdon
					from rm_users where username='$username' limit 1";
		$rez_user = mysql_query($qry_user) or die("probleme te user");
		$data_user = mysql_fetch_row($rez_user);
		
		$qry_on = "select radacct.username, radacct.framedipaddress, 
					radacct.acctstarttime, radacct.acctstoptime, nas.shortname 
					from radacct 
					left join nas on radacct.nasipaddress = nas.nasname
					where radacct.username = '$username'
					order by radacct.radacctid desc limit 1";
		$rez_on = mysql_query($qry_on) or die('ngecje te tedhenat online');
		$data_on = mysql_fetch_row($rez_on);
		
		echo "<h3>Podaci za $username</h3>";
		echo "<table border=0>";
		echo "<tr>
				<td>Tip:</td>
				<td>Wireless</td>
			  <tr>
			  	<td>Status naloga:</td>";
		if($data_user[1]==1)
			echo "<td bgcolor=green>aktivan</td>";
		else 
			echo "<td bgcolor=red>istekao</td>";
		
		echo "</tr><tr><td>Status veze:</td>";
		if(strlen(trim($data_on[3]))<3)
			echo "<td bgcolor=dodgerblue>prijavljen";
		else
			echo "<td>odjavljen</td>";
		echo "</tr><tr><td>Poslednje odjavljivanje:</td><td>". data(substr($data_on[2], 0, 10)). ' '.substr($data_on[2], 11, 5);
		echo "<tr><td>Trenutna IP adresa:<td>$data_on[1]
			<tr><td>NAS:<td>$data_on[4]
			<tr><td>Vreme registracije:<td>".data($data_user[3]).
			"<tr><td>Registrovao:<td>$data_user[2]";
		echo "<tr><td><td>&nbsp";
		echo "<tr><td><td><input type=button value=Osvezi onclick=\"location.reload(true)\">";
		echo " <input type=button value=Zatvori onclick=\"window.close()\">";
		echo "</table>";
		
	}
	// nese klienti eshte kabllor
	if($lloji[0]==6)
	{
		$qry_data = "select rm_users.username, rm_users.enableuser, rm_users.createdon, rm_users.createdby,
					rm_onlinecm.snr, rm_onlinecm.txpwr, rm_onlinecm.rxpwr, rm_onlinecm.maccpe, rm_onlinecm.timestamp,
					rm_onlinecm.pingtime, rm_cmts.name, rm_onlinecm.staticipcm, rm_onlinecm.ipcpe
					from rm_users
					left join rm_onlinecm on rm_users.username=rm_onlinecm.username
					left join rm_cmts on rm_onlinecm.cmtsid = rm_cmts.id
					where rm_users.username = '$username'";
					
		$qry_user = "select  rm_users.username, rm_users.enableuser, rm_users.createdon, rm_users.createdby
					from rm_users where rm_users.username = '$username' ";
		$rez_user = mysql_query($qry_user) or die('ngecje te useri');
		$data_user = mysql_fetch_row($rez_user);
		
		$qry_on  = "select rm_onlinecm.snr, rm_onlinecm.txpwr, rm_onlinecm.rxpwr, rm_onlinecm.maccpe, 
					rm_onlinecm.timestamp, rm_onlinecm.pingtime, rm_cmts.name, rm_onlinecm.staticipcm, 
					rm_onlinecm.ipcpe, rm_onlinecm.upstreamname
					from rm_onlinecm 
					left join rm_cmts on rm_onlinecm.cmtsid = rm_cmts.id
					where rm_onlinecm.username = '$username'";
		$rez_on = mysql_query($qry_on) or die('ngecje te shenimet');
		$data_on = mysql_fetch_row($rez_on);

		echo "<h3>Te dhenat per $username</h3>";
		echo "<table border=0>";
		echo "<tr><td>Lloji: <td colspan=2> Kabllor
			<tr><td>Statusi: ";
		if($data_user[1]==1)
			echo "<td bgcolor=green>&nbsp;Aktiv&nbsp;<td>&nbsp;";
		else 
			echo "<td bgcolor=red>&nbsp;Arkive&nbsp;<td>&nbsp;";
		
		echo "<tr><td>Online: ";
		if(strlen(trim($data_on[1]))<1)
			echo "<td>&nbsp;Jo&nbsp;<td>&nbsp;";
		else
			echo "<td bgcolor=dodgerblue>&nbsp;Po&nbsp;<td>&nbsp;";
		echo "<tr><td>I kyqur me: <td colspan=2>". data(substr($data_on[4], 0, 10)).' '.substr($data_on[4], 11, 5);
		echo "<tr><td>Modem IP: <td colspan=2>";
		if(strlen(trim($data_on[7]))>1) echo $data_on[7]; else echo "n/a";
			echo "<tr><td>PC IP: <td colspan=2>";
		if(strlen(trim($data_on[8]))>1) echo $data_on[8]; else echo "n/a";
			echo "<tr><td>Baza: <td colspan=2>$data_on[6]";
		echo "<tr><td>UpStream Ch.</td><td colspan=2>$data_on[9]</td></tr>";
		echo "<tr><td>SNR: <td width=121 align=center>$data_on[0]<br>".snr($data_on[0])."<td>&nbsp;";
		echo "<tr><td>TX: <td width=121 align=center>$data_on[1]<br>".tx($data_on[1])."<td>&nbsp;";
		echo "<tr><td>RX: <td width=121 align=center>$data_on[2]<br>".rx($data_on[2])."<td>&nbsp;";
		echo "<tr><td colspan=3>&nbsp;";
		echo "<tr><td>&nbsp<td colspan=2><input type=button value=Rifresko onclick=\"location.reload(true)\">";
		echo " <input type=button value=Mbylle onclick=\"window.close()\">";
		echo "</table>";
		qkyqu();
	}
	function tx($a)
	{
		$a = round($a);
		if($a > 115)
			$sms = "<img src=images/bar/kuq.png width=$a height=7>";
		if($a <= 115 && $a >= 95)
			$sms = "<img src=images/bar/gjelbert.png width=$a height=7>";
		if($a < 95)
			$sms = "<img src=images/bar/verdh.png width=$a height=7>";
		$sms .= "<img src=images/bar/zi.png width=".(120-$a)." height=7>";
		return $sms;
	}
	function rx($a)
	{
		$a = round($a);
		if($a > 75)
			$sms = "<img src=images/bar/kuq.png width=$a height=7>";
		if($a <= 75 && $a >= 50)
			$sms = "<img src=images/bar/gjelbert.png width=$a height=7>";
		if($a < 50)
			$sms = "<img src=images/bar/verdh.png width=$a height=7>";
		$sms .= "<img src=images/bar/zi.png width=".(120-$a)." height=7>";
		return $sms;
	}
	function snr($a)
	{
		//$e = $a;
		$a = ($a * 120) / 50;
		$a = round($a);
		$sms = "<img src='images/bar/tri.png' width='$a' height=7 style=\"float:left;\">";
		$sms .= "<img src=images/bar/zi.png width=".(120-$a)." height=7 style=\"float:left;\">";
		return $sms;
	}
?>
