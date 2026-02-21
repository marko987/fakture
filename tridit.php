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
function vlera(){
	x = document.getElementById("paketa").value;
	y = document.getElementById("periudha").value;
	/*
	if (str.trim().length <= 3){
		document.getElementById("lista").innerHTML="";
		return;
  	}*/
	if (window.XMLHttpRequest){// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
  	}
	else{					  // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  	}
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4 && xmlhttp.status==200){
			a = xmlhttp.responseText;
		    document.getElementById("vlera").innerHTML="<input type=text name=qmimi value='"+a+"' readonly=readonly>";
    	}
  	}
	xmlhttp.open("GET","a_vlera.php?paketa="+x+"&periudha="+y,true);
	xmlhttp.send();
}
</script>
</head>

<body style="padding:0;">
<?php    $username = $_GET['user']; ?>
[ <a href=fature.php?user=<?php echo $username; ?>>prepaid</a> ] 
[ <a href=fature_borgj.php?user=<?php echo $username; ?>>postpaid</a> ] 
[ Depozit 1 dan ] 
[ <a href=fature_nje.php?user=<?php echo $username; ?>>Prvi racun</a> ]  <br><br>
<?php
include 'funksionet.php';
echo "<div class=thate>";
echo "<div class=titull>Depozit 1 dan</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
    $username = $_GET['user'];
	kyqu();
	$adminid = $_SESSION['id'];
	$privilegj=26;
	include 'privilegj.php';

	//Nese klienti e ka nje fature borgj
	$qry_fat_borgj = "select fat_faturat.id, fat_faturat.username, fat_faturat.data_pag
			from fat_faturat where fat_faturat.data_pag is null and fat_faturat.username='$username'
			order by id desc limit 1";
	$rez_borgj = mysql_query($qry_fat_borgj) or die('Ngecje te borgjet');
	$rezb = mysql_fetch_row($rez_borgj);
	if(mysql_num_rows($rez_borgj)>0){
		echo "<p>Klienti $username e ka faturen $rezb[0] te pa paguar</p>";
		echo "<p>Nuk mund te shtohet fature tjeter !</p>";
		echo "[ <a href=listafaturav.php?user=$username><-Mbrapa</a> ]<br><br>";
		exit;
	}
	
	//Nese klienti ka pas afatizim nuk mund t'i shtohet nje afatizim i dyte
	$qry_skadimi = "select id, datediff(deri,prej) from fat_faturat where username='$username' order by fat_faturat.id desc limit 1";
	$result_skadimi = mysql_query($qry_skadimi) or die("<br>Ngecje ne query<br>");
	$rez_skadimi = mysql_fetch_row($result_skadimi);
	if(mysql_num_rows($result_skadimi)>0 && $rez_skadimi[1] < 4){
		echo "<p><font face=verdana size=2>Klienti $username e ka pasur ne afatizim 1 ditore me numer $rez_skadimi[0].<br>";
		echo "Nuk mund te shtohet afatizim tjeter !</p>";
		echo "<br>[ <a target=_parent href=faturimi.php?user=$username><- Ktehu mbprapa</a>]<br><br></font>";
		return;
	}
	
	//Nese klienti ka afat me shume se 4 dit nga dita e sotit.
	$qry_skadimi = "select datediff(date(rm_users.expiration), date(now())) from rm_users where rm_users.username='$username'";
	$result_skadimi = mysql_query($qry_skadimi) or die("<br>Ngecje ne query 2<br>");
	$rez_skadimi = mysql_fetch_row($result_skadimi);
	if($rez_skadimi[0] > 4){
		echo "<p><font face=verdana size=2>Korisnik $username jos uvek ima dosta vremena za placanje.<br>";
		echo "Ne mozete dodati depozit!</p>";
		echo "<br>[ <a target=_parent href=faturimi.php?user=$username><- Nazad</a>]<br><br></font>";
		return;
	}
	
	//Shtojme nje afatizim
	$qry_shtyrje = "select date(rm_users.expiration), date(now()), datediff(date(rm_users.expiration), date(now())),
					date_add(date(expiration), INTERVAL 1 DAY), date_add(date(now()), INTERVAL 1 DAY), srvid
					from rm_users where rm_users.username='$username'";
	$result_shtyrje = mysql_query($qry_shtyrje) or die("<br>Ngecje ne query 3<br>");
	$rez_shtyrje = mysql_fetch_row($result_shtyrje);
	echo "<form name=forma action='tridit.php?user=$username' method=post>";
	?>
	<br><font face=verdana size=3><b>Shtimi i nje afatizimi</b></font><br><br><br><br>
	<table border = 0>
	<tr>
		<td><font face=verdana size=2>Skadimi i klientit:
		<td><input type=text name=skadimi value="<?php echo data($rez_shtyrje[0]); ?>" readonly>
	<tr>
		<td><font face=verdana size=2>Shtyhet per:
		<td><?php
			if($rez_shtyrje[2] > 0){
				$skadimi = data($rez_shtyrje[3]);
				$prej = $rez_shtyrje[0];
			}
			else{
				$skadimi = data($rez_shtyrje[4]);
				$prej = $rez_shtyrje[1]; 
			}
			echo "<input type=text name=skadimi value='$skadimi' readonly>"; ?>
			<input type=hidden name=prej value="<?php echo $prej;?>">
			<input type=hidden name=paketa value="<?php echo $rez_shtyrje[5];?>">
	<tr>
		<td><td><input type=submit name=submit value=Ruaj onclick="this.form.submit();this.disabled=true;">&nbsp;<input type=reset name=reset value=Pastro>
	</table></form>	
		<?php
	echo "<br>";
    echo "[<a target=_top href=faturimi.php?user=$username><- Mbrapa</a> ]<br><br>";
}
	

function ruaj(){
	$username= $_GET['user'];
	$prej 	 = $_POST['prej'];
	$skadimi = todate($_POST['skadimi']);     
	$paketa  = $_POST['paketa'];
	$admin   = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	$pershkrimi = "Afatizim 1 ditore";
	
    kyqu();
	
	if($adminid < 1){
		echo "<p>Ngecje te administratori</p>";
		echo "<p>fatura NUK u ruajt</p>";
		exit;
	}	
	
	//nese veq eshte nje fature e njejt
	$qry_njejt = "select username, prej, pershkrimi from fat_faturat where username='$username' and prej='$prej' and pershkrimi='$pershkrimi'";
	$rez_njejt = mysql_query($qry_njejt) or die("<p>Gabime te 'njejt'</p>");
	if(mysql_num_rows($rez_njejt) > 0){
		echo "<p>Fatura e njejt ekziston<p>";
		echo "<p>Fatura nuk u ruajt !</p>";
		return;
	}
	// pjesa per oren
	// nese skadimi eshte sot
	if($reb[1] == 0){
		$qry_ora = "select greatest(time(expiration), time(now())) from rm_users where username='$emri'";
		$rez_ora = mysql_query($qry_ora);
		$ora     = mysql_fetch_row($rez_ora);
	}
	// nese skadimi ka qene me heret
	if($reb[1] < 0){
		$qry_ora = "select time(now())";
		$rez_ora = mysql_query($qry_ora);
		$ora     = mysql_fetch_row($rez_ora);
	}
	// nese skadimi eshte neser e tutje
	if($reb[1] > 0){
		$qry_ora = "select time(expiration) from rm_users where username='$emri'";
		$rez_ora = mysql_query($qry_ora);
		$ora     = mysql_fetch_row($rez_ora);
	}
	
	// pjesa per rebuild
	$qry_reb = "select acctype, datediff(date(expiration), date(now())), srvid from rm_users where username='$username'";
	$rez_reb = mysql_query($qry_reb);
	$reb = mysql_fetch_row($rez_reb);

    $query = "insert into fat_faturat (username, admin, prej, deri, data_pag, pershkrimi, vlera, paketa) 
			values('$username', '$adminid', '$prej', '$skadimi', now(), '$pershkrimi', 0.0, $paketa )";
    //$result = mysql_query($query) or die("Te dhenat nuk u ruajten $query!");
	
    //$id  = mysql_insert_id();
	//echo "<br><br><div align=center><h3> Afatizimi prej 1 diteve u krye me sukses .</h3><br>";
	//echo "<img src=\"images/iconspng/check-64.png\" width=50 height=50></div><br>";    

	// Ndryshimi i skadences se klientit
	$query2 = "update rm_users set expiration=date_add(concat('$prej ', time(now())), INTERVAL 1 DAY) where username='$username'";
	//mysql_query($query2) or die ('Data e skadimit nuk ndryshoi');
	begin();
	$result1 = mysql_query($query);
	$id      = mysql_insert_id();
	$result2 = mysql_query($query2);
	if(!$result1 || !$result2){
		rollback(); // transaction rolls back
		echo "<br><br><h3> Ndryshimet nuk u bene, <br><br>Ju lutem provone perseri!</h3>";
		echo "<a target=_top href=faturimi.php?user=$emri>[<- Mbrapa]</a>";
		exit;
	}
	else{
		commit(); // transaction is committed
		echo "<br><br><div align=center><h3>Fatura nr $id per <u>$emri</u> u ruajt me sukses</h3>";
		echo "<img src=\"images/iconspng/check-64.png\" width=50 height=50></div><br>";  
	}
	
	// Nese klienti eshte disable do te behet enable
	$qry_update = "update rm_users set enableuser=1 where username='$username'";
	mysql_query($qry_update) or die("Klienti nuk u be aktiv");
	
	// bojm rebuild
	if($reb[0]==6 && $reb[1] < 1)
		include 'x_log/reb_functions.php';
	if($reb[0]==0 && $reb[1] <1 )
		include 'x_log/disconnect.php';


	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==41)
		include 'tridit_iptv.php';

	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==42)
		include 'tridit_iptv.php';

	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==43)
		include 'tridit_iptv.php';

	
    echo "<br>";
    echo "[ <a target=_top href=faturimi.php?user=$username><- Mbrapa</a> ]";	
    echo " ";
    echo "[ <a target=\"_blank\" href=printpdf.php?id=$id> Printo</a> ]<br><br>";
}
qkyqu();
?>
