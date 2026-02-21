<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin_id = $_SESSION['id'];
	$admin = $_SESSION['admin'];
?>
<!DOCTYPE html>
<HTML>
<head>
<title>A&N NET</title>
<link rel="stylesheet" type="text/css" href="stili.css">
<script src=js_logoff.js></script>
<script>
function klientet(str){
	if (str.trim().length < 3){
		document.getElementById("klienti").innerHTML="";
		return;
  	}
	if (window.XMLHttpRequest){
		xmlhttp=new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4 && xmlhttp.status==200){
		    document.getElementById("lista2").innerHTML=xmlhttp.responseText;
    	}
  	}
	xmlhttp.open("GET","tiketat/a_lista.php?username="+str, true);
	xmlhttp.send();
}
function shko(diqka){
	window.location = "faturimi.php?user="+diqka;
}
</script>
<link rel="stylesheet" type="text/css" href="stili.css" />
</head>
<body onload="logoff()">
<?php 
	include 'funksionet.php';
	
	if(isset($_GET['user']))
		$username=$_GET['user'];
	else {
		kyqu();
		$query = "select username from rm_users where enableuser=1 order by username limit 1";
		$rez = mysql_query($query) or die('Nuk u gjet klienti');
		$result = mysql_fetch_row($rez);
		$username = $result[0];
		qkyqu();
	}
?>
<!-- qetu eshte body -->
<div align=center>
<table border=0 width=1000 ><!-- style="border-collapse:collapse;" -->
	<tr>
	<td colspan=2>
	<?php include 'header.php'; ?>
	
<!-- Pjesa e majt, emrat e krejt klientav -->
<tr>
		<td width=180 valign=top>
<div class=thate>
	<div class=titull>
		Akcija
	</div>
	<table border=0 style="border-collapse:collapse;">
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/shtoadmin.png" alt="Shto user">
		</td>
		<td class=leftmenu>
			<a href onclick="window.open('shtoklient.php', '', 'width=600, height=900')">Novi korisnik</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/shopping_cart.png" alt="Shitja">
		</td>
		<td class=leftmenu>
			<a href onclick="window.open('fatureshitje.php', '', 'width=450, height=320')">Prodaja</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/fature.png" alt="Novi racun">
		</td>
		<td class=leftmenu>
			<a  target=I1 href=fature.php?user=<?php echo $username; ?>>Novi racun</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/pay2.png" width=32 height=32 alt="Shpenzime">
		</td>
		<td class=leftmenu>
			<a href onclick="window.open('shpenzime.php', '', 'width=650, height=320')">Trošenje</a>
		</td>
	
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/pause3.png" alt="Novi racun">
		</td>
		<td class=leftmenu>
			<a target=I1 href=pauze.php?user=<?php echo $username; ?>>Pauza</a>
		</td>
	<tr>
		<td colspan=2>
			<hr>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/network.png" alt="Oprema">
		</td>
		<td class=leftmenu>
			<a target=I1 href=listapajisjev.php?username=<?php echo $username; ?>>Oprema</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/kontrata.png" alt="Ugovori">
		</td>
		<td class=leftmenu>
			<a target=I1 href=listakontratave.php?user=<?php echo $username; ?>>Ugovori</a>
		</td>
	<tr>
		<td colspan=2>
			<hr>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/tag_green.png" alt="Nalozi">
		</td>
		<td class=leftmenu>
			<a target=I1 href=lista_tiketave.php?user=<?php echo $username; ?>>Nalozi</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/calendar.png" alt="Istorijat">
		</td>
		<td class=leftmenu>
			<a target=I1 href=historiku.php?user=<?php echo $username; ?>>Istorijat</a>
		</td>
	<tr>
		<td class=leftmenu>
			<img src="images/iconspng/close_delete.png" alt="Posalji u arhivu">
		</td>
		<td class=leftmenu>
			<a target=I1 href=arkive.php?user=<?php echo $username; ?>>Posalji u arhivu</a>
		</td>
	</table>
</div>
<div class=thate>
	<div class=titull>
		Pregled korisnika
	</div>
	Korisnici:
	<input list=klienti autofocus name=klienti onkeyup="klientet(this.value);" onchange="shko(this.value);">
	<div id="lista2">
		<datalist id="klienti">
			<option value=' '>
		</datalist>
	</div>
</div>
</td>

<!-- Pjesa e djatht e tabeles, detajet dhe faturat -->
<td valign=top>
<div class=thate>
<div class=titull style="padding:2px 2px 1px 2px;">
<table border='0' style="margin:0px; padding:0px; border-collapse:collapse;" width='100%'>
	<tr>
	<td style="vertical-align:bottom;">
		Korisnicki podaci: <?php echo $username."&nbsp"; 
	
		// wireless ili kablovski
		kyqu();
		$qry_lloji = "select rm_users.acctype from rm_users where username='$username'";
		$rez_lloji = mysql_query($qry_lloji);
		$lloji = mysql_fetch_row($rez_lloji);
	
		//online
		$online=0;
		if($lloji[0] == 0)
		{
			$qry_on = "select acctstoptime from radacct where username='$username'
					order by radacct.radacctid desc limit 1";
			$rez_on = mysql_query($qry_on) or die(mysql_error());
			$on = mysql_fetch_row($rez_on);
			if(mysql_num_rows($rez_on)>0 && strlen(trim($on[0]))<1)
				$online=1;
		}
		if($lloji[0] == 6)
		{
			$qry_on = "select username, staticipcm from rm_onlinecm where username='$username' limit 1";
			$rez_on = mysql_query($qry_on);
			$on = mysql_fetch_row($rez_on);
			if(mysql_num_rows($rez_on)>0)
				$online=1;
		}
		if($online==1)
		{
			echo "<a href onclick=\"window.open('online_info.php?user=$username', '', 'width=400, height=420')\">";
			echo "<img src=images/iconspng/lamp_active.png title='Online' width=19 height=19 ></a></td>";
		}
		else
		{
			echo "<a href onclick=\"window.open('online_info.php?user=$username', '', 'width=350, height=420')\">";
			echo "<img src=images/iconspng/lamp_inactive.png title='ofline' width=19 height=19 ></a></td>";
		}
	
	?>
	<td align='right' valign='bottom' style="padding-bottom:0px;">
	<a target=I1 href=shto_tiket.php?user=<?php echo $username; ?> ><img src="images/iconspng/shto_tiket.png" width=19 height=19 title='Novi nalog'></a>
	<a target=I1 href=edito_klient.php?user=<?php echo $username; ?> ><img src="images/iconspng/pencil.png" width=19 height=19 title='Azuriranje podataka'></a>
	<?php 
	//if($type[0] == 0){
		echo "<a target=I1 href=password.php?user=$username>";
		echo "<img src='images/iconspng/unlock.png' width=19 height=19 title='Promena lozinke'></a> ";
		echo "<a target=I1 href=kthe_kabllor.php?user=$username>";
		echo "<img src='images/iconspng/Modem.png' width=19 height=19 title='Kablovski'></a>";
	//} 
	?>
</table>
</div>

<!-- Korisnicki podaci -->
<table border=0 width=100% style="font-family: Verdana; font-size:10pt; border-collapse:collapse">
<?php
	$query ="select username, firstname, lastname, company, mobile, address, city, staticipcpe, rm_services.srvname, 
			date(rm_users.expiration), rm_users.enableuser, datediff(date(expiration), date(now())), comment, createdon, staticipcm "
			."from rm_users left join rm_services on rm_users.srvid = rm_services.srvid "
			."where rm_users.username = \"$username\"";

	$result = mysql_query($query) or die("Ngecje te klienti");
	if(mysql_num_rows($result)<1){
		echo "<br><br>";
		echo "<p>Korisnik nije pronadjen !</p><br><br>";
		return;
	}
	while($rez = mysql_fetch_row($result)){
?>
<tr><td class=details width=100>Ime:
	<td><b><?php echo $rez[1] . " $rez[2] </b>"; ?>
    <td class=details>IP Adresa:
	<td width=200><b><?php if($lloji[0]==6) echo $on[1]; else echo $rez[7]; ?>
<tr><td class=details>Adresa:
	<td><b><?php echo $rez[5]; ?>
	<td class=details>Usloga:
	<td><b><?php echo $rez[8] ?>
<tr><td class=details>Preduzece:
	<td><b><?php echo $rez[3] ?>
	<td class=details>Nalog istice:
	<td <?php if($rez[10]==0) echo "bgcolor=red";
			  if($rez[10]==1 && $rez[11] <= 0) echo "bgcolor=yellow";?>
			  ><b><?php echo data($rez[9]); ?>
<tr><td class=details>Telefon:
	<td><b><?php echo $rez[4] ?>
	<td class=details>Napomena:
	<td>
		<table border=0>
			<td valign=center align=left>
				<?php if(strlen(trim($rez[12])) < 1){
					echo "<img src='images/iconspng/comment.png' width=18 height=18 ";
				}
				else {
					echo "<img src='images/iconspng2/comment2.png' width=18 height=18 ";
				}
				echo "onclick=\"window.open('koment.php?user=$username', '_blank', 
					 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=350, height=270')\">"; ?>
			<td valign=center align=left><?php echo substr($rez[12], 0, 10)."..."; ?>
		</table>
<tr>
	<td class=details>Vreme registracije:
	<td><b><?php echo data($rez[13]); ?>
	<td class=details>Dug:
	<td><?php
		$qry_borgjet = "select sum(vlera) from fat_faturat where username='$username' and (data_pag is null or data_pag='0000-00-00 00:00:00')";
		$rez_borgjet = mysql_query($qry_borgjet) or die('Ngecje te borgjet'. $qry_borgjet);
		$rezb = mysql_fetch_row($rez_borgjet);
		if($rezb[0]>0)
			echo "<b>$rezb[0] &euro;.</b>";
		else 
			echo "<b>0.00 &euro;.</b>";
		?>
	</td>
</tr>
<tr>
	<td class="details">Ugovor:</td>
	<td><b>
	<?php 
	$qry_kontrata = "select fat_kontratat.id from fat_kontratat where fat_kontratat.klienti ='$username' ";
	$rez_kontrata = mysql_query($qry_kontrata) or die('Ngecje te kontrata');
	$kontrata = mysql_num_rows($rez_kontrata);
	if($kontrata == 0)
		echo "Bez ugovora";
	else
		echo "Ugovor";
	?>
	</b></td>
	<td class="details">Ukupno racuna: </td>
	<td><b>	<?php
		$qry_totalet2 = "select count(mbyllur) from tik_tiketat where klienti='$username'";
		$rez_totalet2 = mysql_query($qry_totalet2);
		$tot2 = mysql_fetch_row($rez_totalet2);
		echo "$tot2[0]";
		?></b></td>
</table>
</div>

<table border=0 width=100% style="font-family: Verdana; font-size: 10pt">
<tr><td colspan=4>
<?php $username = $rez[0]; } 
qkyqu();
?>
</table> 
<iframe name="I1" src=<?php echo "listafaturav.php?user=$username"; ?> marginwidth="0" marginheight="0" height="590" width="100%" border="0" frameborder="0">
</iframe>
</table>
</body>
</html>