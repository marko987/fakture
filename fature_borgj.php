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
		    document.getElementById("vlera").innerHTML="<input type=text name=qmimi value='"+a+"' readonly>";
    	}
  	};
	xmlhttp.open("GET","a_vlera.php?paketa="+x+"&periudha="+y,true);
	xmlhttp.send();
}
</script>
</head>

<body style="padding:0;">
<?php    $username = $_GET['user']; ?>
[ <a href=fature.php?user=<?php echo $username; ?>>prepaid</a> ] 
[ postpaid ] 
[ <a href=tridit.php?user=<?php echo $username; ?>>Depozit 1 dan</a> ] 
[ <a href=fature_nje.php?user=<?php echo $username; ?>>Prvi racun</a> ] <br><br>

<?php
include 'funksionet.php';
echo "<div class=thate>";
echo "<div class=titull>Dodavanje postpaid racuna</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
	$adminid = $_SESSION['id'];
	$privilegj=23;
	include 'privilegj.php';
	
    $username = $_GET['user'];
	kyqu();

	// nese klienti e ka privilegjin 24 ai mund ta shtoj edhe
	// faturen e dyte borgj

	$qry_priv = "select `true` from fat_autorizimet where id_admin=$adminid and id_priv=24";
	$rez_priv = mysql_query($qry_priv) or die('Ka ngecje');
	$rpiv = mysql_fetch_row($rez_priv);
	if($rpiv[0]==0){

	//Nese klienti e ka nje fature borgj
	$qry_fat_borgj = "select fat_faturat.id, fat_faturat.username, fat_faturat.data_pag
			from fat_faturat where fat_faturat.data_pag is null and fat_faturat.username='$username'
			order by id desc limit 1";
	$rez_borgj = mysql_query($qry_fat_borgj) or die('Ngecje te borgjet');
	$rezb = mysql_fetch_row($rez_borgj);
	if(mysql_num_rows($rez_borgj)>0){
		echo "<p>Klienti $username e ka faturen $rezb[0] te pa paguar</p>";
		echo "<p>Nuk mund te shtohet fature tjeter postpaid!</p>";
		echo "[ <a href=listafaturav.php?user=$username><-Mbrapa</a> ]<br><br>";
		exit;
	}}
	
	$prej;
	// llogarisim daten prej
	// Nese nuk ka fature 'prej' eshte sipas skadimit
	$query = "select count(*) from fat_faturat where fat_faturat.username ='". $username ."'"; 
	$rezult = mysql_query($query) or die("Ngecje te datat");
	$rez = mysql_fetch_row($rezult);
	
	//Klienti nuk ka fature.
	//Fatura i fillin prej sot nese expiration eshte moti
	//Fatura i fillon prej expiration nese expiration nuk ka kaluar
	if($rez[0] < 1){   
		$qry_exp = "select date(expiration), date(now()) from rm_users where rm_users.username ='". $username ."'"; 
		$rezult_exp = mysql_query($qry_exp) or die ("Ngecje te expiration");
		$rez_exp = mysql_fetch_row($rezult_exp);
			if($rez_exp[0] > $rez_exp[1])
				$prej = $rez_exp[0];
			else
				$prej = $rez_exp[1];
	}

	// nese klienti ka pas fature 3 ditore, e marrim daten prej
	// nese jo, e marrim daten deri
	else {
		$qry_skadimi = "select id, datediff(deri, prej), prej, deri, date(now())
					from fat_faturat where username='$username' order by fat_faturat.id desc limit 1";
		$result_skadimi = mysql_query($qry_skadimi) or die("<br>Ngecje ne query<br>");
		$rez_skadimi = mysql_fetch_row($result_skadimi);
		//echo "<p> $qry_skadimi <p>";
		if($rez_skadimi[1] < 4)
			if($rez_skadimi[3] > $rez_skadimi[4]){ 
				$prej = $rez_skadimi[3];
				$prej = date_create($prej);
				date_add($prej, date_interval_create_from_date_string("-1 days"));
				$prej = date_format($prej, "Y-m-d");
			}
			else {
				$prej = $rez_skadimi[4];
				$prej = date_create($prej);
				date_add($prej, date_interval_create_from_date_string("-1 days"));
				$prej = date_format($prej, "Y-m-d");
			}
		else
			if($rez_skadimi[3] > $rez_skadimi[4])
				$prej = $rez_skadimi[3];
			else
				$prej = $rez_skadimi[4];
	}
	$prej = data("".$prej);
	
	//$query = "select max(date(fat_faturat.deri)), date(now()) from fat_faturat where username ='". $username ."'";			 
	//$result = mysql_query($query) or die("<br>Gabime ne sql 1<br>");
	//while ($res = mysql_fetch_row($result)){
		echo "<form name=forma action=fature_borgj.php?user=$username method=post>";
		?>
		<br><h2>Postapaid racun</h2><br><br><br>
		<table border = 0>
		<tr>
			<td><font face=verdana size=2>Ime:
			<td><input type=hidden name=emri value="<?php echo $username; ?>"><font face=verdana size=2><b><?php echo $username; ?>
		<tr>
			<td><font face=verdana size=2>Usluga:
			<td><?php
					$querypaketaklientit = "select srvid from rm_users where username='".$username."'";
					$resultpaketaklientit = mysql_query($querypaketaklientit) or die('Ngecje te paketa e klientit');
					$paketaklientit = mysql_fetch_row($resultpaketaklientit);
					
					$querypaketa = "select srvid, srvname from rm_services";
					$resultpaketa = mysql_query($querypaketa) or die('Gabime tek paketat');
					
					echo "<select name=paketa id=paketa onchange=\"vlera()\">";
					while($paketat = mysql_fetch_row($resultpaketa)){
						echo "<option value=$paketat[0]";
						if($paketat[0] == $paketaklientit[0])
							echo " selected >".$paketat[1];
						else
							echo ">".$paketat[1];
					}
					echo "</select>"; ?>					
		<tr>
			<td><font face=verdana size=2>Datum:
			<td valign=center><input type=text name=prej value='<?php echo $prej; ?>' readonly=readonly>
		<tr>
			<td valign=top><font face=verdana size=2>Period:
			<td valign=center><select name=periudha id=periudha onchange="vlera()">
													<option value=1>1 mesec</option>
							</select>
		<tr>
			<td valign=top><font face=verdana size=2 >Opis:
			<td><textarea rows="4" name="pershkrimi" cols="30" readonly>Placanje za internet - DUG</textarea>
		<tr>
			<td><font face=verdana size=2>Iznos:
			<td><div id=vlera style="float:left;">
				<?php 
					$qry_qmimi= "select qmimi from fat_qmimet where id=$paketaklientit[0] and periudha=1";
					$rez_qmimi = mysql_query($qry_qmimi) or die("Ngecje te Qmimi");
					$qmimi = mysql_fetch_row($rez_qmimi);
					echo "<input type=text name=qmimi ";
					echo "value ='". number_format($qmimi[0], 2, '.','') ."' readonly=readonly></div>";
				?>
		<tr>
			<td>
			<td><input type=submit name=submit value=Sacuvaj onclick="this.form.submit();this.disabled=true;">&nbsp;<input type=reset name=reset value=Otkazi>
		</table></form>	
		<?php
	//}
	echo "<br>";
    echo "[ <a href=listafaturav.php?user=$username><- Nazad</a> ]<br><br>";
	qkyqu();
}

function ruaj(){
	$emri   = $_POST['emri'];
	$paketa = $_POST['paketa']; 
    $prej   = todate($_POST['prej']);
	$periudha = $_POST['periudha'];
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
	
	//nese veq eshte nje fature e njejt
	$qry_njejt = "select username, prej, pershkrimi from fat_faturat where username='$emri' and prej='$prej' and pershkrimi='$pershkrimi'";
	$rez_njejt = mysql_query($qry_njejt) or die("<p>Gabime te 'njejt' !</p>");
	if(mysql_num_rows($rez_njejt) > 0){
		echo "<p>Fatura e njejt ekziston<p>";
		echo "<p>Fatura nuk u ruajt !</p>";
		return;
	}
	
	// pjesa per rebuild
	$qry_reb = "select acctype, datediff(date(expiration), date(now())), srvid from rm_users where username='$emri'";
	$rez_reb = mysql_query($qry_reb);
	$reb = mysql_fetch_row($rez_reb);
	$ora[0] = '';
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

	/*
    $query = "insert into fat_faturat (username, admin, prej, deri, vlera, pershkrimi, paketa) 
	values('$emri', '$adminid', '$prej', date_add(concat('$prej ', time(now())), INTERVAL $periudha MONTH), $qmimi, '$pershkrimi', $paketa )";
    //echo $query;
    mysql_query($query) or die("Te dhenat nuk u ruajten ");
    $id  = mysql_insert_id();
	echo "<br><br><h3> Fatura nr $id per <u>$emri</u> u ruajt me sukses</h3>";
    
	// Ndryshimi i skadences se klientit
	$query2 = "update rm_users set expiration=date_add(concat('$prej ', time(now())), INTERVAL $periudha MONTH), srvid=$paketa where username='$emri'";
	mysql_query($query2) or die ('Data e skadimit nuk ndryshoi');*/
	$query1 = "insert into fat_faturat (username, admin, prej, deri, vlera, pershkrimi, paketa) 
				values('$emri', '$adminid', '$prej', date_add(concat('$prej ', '$ora[0]'), INTERVAL $periudha MONTH), $qmimi, '$pershkrimi', $paketa )";
	$query2 = "update rm_users set expiration=date_add(concat('$prej ', '$ora[0]'), INTERVAL $periudha MONTH), srvid=$paketa where username='$emri'";
	begin();
	$result1 = mysql_query($query1);
	$id = mysql_insert_id();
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
	
	// bojm rebuild
	if($reb[0]==6 && $reb[1] < 1)
		include 'x_log/reb_functions.php';
	if($reb[0]==0 && $reb[1] <1 )
		include 'x_log/disconnect.php';

	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==41)
		include 'fature_iptv.php';

	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==42)
		include 'fature_iptv.php';

	// vazhdimi i dates nese klienti ka iptv
	if($reb[2]==43)
		include 'fature_iptv.php';

	
	// Klienti nese eshte disable behet enable
	$qry_update = "update rm_users set enableuser=1 where username='$emri'";
	mysql_query($qry_update) or die("Klienti nuk u be enable $qry_update");
	
	echo "<br>";
    echo "<a target=_top href=faturimi.php?user=$emri>[<- Mbrapa]</a>";	
    echo " ";
    echo "<a target=\"_blank\" href=printpdf.php?id=$id>[Printo]</a><br><br>";
	qkyqu();
}
?>
