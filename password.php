<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
    include 'funksionet.php';
    kyqu(); 
?>
<head>
<link rel="stylesheet" type="text/css" href="stili.css">
</head>
<body>
<?php
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	$shifra1  = $_POST['shifra1'];
	$shifra2  = $_POST['shifra2'];
		
	if ($shifra1 != $shifra2){
		echo "<p>Shifrat sekrete nuk perputhen<p>";
		echo "[ <a href=password.php?user=$username>Provoje perseri</a> ] ose shko te ";
		echo " [ <a target=_top href=faturimi.php?user=$username>Faturimi</a> ]";
		exit;
	}

	$query = "update rm_users set password=md5('".$shifra1."') where username='$username'";
	mysql_query($query) or die("<p> ndryshimet nuk u bene !</p>[ <a href=password.php?user=$username>Provoje perseri</a> ] 
								ose shko te [ <a target=_top href=faturimi.php?user=$username>Faturimi</a> ]");
								
	$qry_check = "select count(*) from radcheck where username='$username'";
	$rez_check = mysql_query($qry_check) or die("<p>ngecje pa adrese</p>");
	$check = mysql_fetch_row($rez_check);
	
	if($check[0] > 0){
		$qry_check1 = "update radcheck set value='$shifra1' where username='$username' and attribute='Cleartext-Password'";
		mysql_query($qry_check1) or die ("<p>Ngecje te azhurimi i passwordid</p>");
	}
	else {
		$qry_check = "INSERT INTO `radcheck`(`username`, `attribute`, `op`, `value`) VALUES ('$username', 'Cleartext-Password', ':=', 'shifra1')";
		mysql_query($qry_check) or die("<p>Ngecje te azhurimi i passwordid</p>");
	}

	echo "<div align=center><p>Passowrdi i $username u ruajt me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a target=_top href=faturimi.php?user=$username><-Mbrapa</a> ]</div>";
}
else {	
	$username = $_GET['user'];
	$privilegj = 12;
	include('privilegj.php');
	
	$qry_lloji = "select rm_users.acctype from rm_users where username='$username'";
	$rez_lloji = mysql_query($qry_lloji) or die("<p>Ngecje te lloji! </p>".mysql_error());
	$lloji = mysql_fetch_row($rez_lloji);
	
	echo "<div class=thate><div class=titull>Promena lozinke</div>";
	if($lloji[0] != 0){
		echo "<p>Ndryshimi i passwordit behet vetem per klientat e wirelesit!<p>";
		return;
	}
?>
<h3>Zamena lozinke za <?php echo $username; ?></h3>
<form action=password.php?user=<?php echo $username; ?> method=post>
<table border=0>
<tr>
	<td align=right class=raport class=raport>Lozinka:
	<td><input type=password name=shifra1>
<tr>
	<td align=right class=raport class=raport>Potvrda lozinke:
	<td><input type=password name=shifra2>
<tr>
	<td>
	<td><input type=submit name=submit value=Sacuvaj>
</table>
<p>[ <a target=_top href=faturimi.php?user=<?php echo $username;?>><- Nazad</a> ]</p>
<?php } 
qkyqu();
?>
</div>
</body>