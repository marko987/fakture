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
echo "<div class=titull>Pagesa e fatures</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    forma();
echo "</div>";
echo "</div>";	
	
function forma(){
	$adminid = $_SESSION['id'];
	$privilegj=22;
	include 'privilegj.php';
	
    $username = $_GET['user'];
    $id = $_GET['id'];
	kyqu();
	
	$query = "select id, username, prej, deri, pershkrimi, vlera, date(now()) from fat_faturat where id=$id"; 
	$rezult = mysql_query($query) or die("Ngecje te datat");
	$rez = mysql_fetch_row($rezult);
	
	echo "<form name=forma action=paguaj_fature.php?user=".$username."&id=".$id." method=post>";
		?>
	[ <a href=listafaturav.php?user=<?php echo $username; ?>><- Mbrapa</a> ]
	<br><h2>Paguajm faturen</h2><br><br>
	<table border = 0>
	<tr>
		<td><font face=verdana size=2>Per klientin:
		<td><?php echo $username; ?>
	<tr>
		<td><font face=verdana size=2>Nr rendor
		<td><?php echo $rez[0]; ?>
	<tr>
		<td><font face=verdana size=2>Data prej:
		<td><?php echo data($rez[2]); ?>
	<tr>
		<td ><font face=verdana size=2>Data deri:
		<td ><?php echo data($rez[3]); ?>
	<tr>
		<td ><font face=verdana size=2 >Pershkrimi:
		<td><?php echo $rez[4]; ?>
	<tr>
		<td><font face=verdana size=2>Data pageses:
		<td><input type=text readonly value=<?php echo data($rez[6]); ?> >
	<tr><td><td>&nbsp;
	<tr>
		<td>
		<td><input type=submit name=submit value=Paguaj>
		</table></form>	
		<?php
	
	echo "<br>";
    echo "[ <a href=listafaturav.php?user=$username><- Mbrapa</a> ]<br><br>";
	qkyqu();
}

function ruaj(){
	$emri   = $_GET['user'];
	$id = $_GET['id']; 
    
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
	
    kyqu();
    $query = "update fat_faturat set data_pag=now(), admin=$adminid, pershkrimi='Parapagim per internet' where id=$id";
    //echo $query;
    mysql_query($query) or die("Te dhenat nuk u ruajten $query!");
    
	echo "<br><br><h3> Fatura nr $id per <u>$emri</u> u pagua me sukses</h3>";
    echo "<br>";
    echo "<a target=_top href=faturimi.php?user=$emri>[<- Mbrapa]</a>";	
    echo " ";
    echo "<a target=\"_blank\" href=printpdf.php?id=$id>[Printo]</a><br><br>";
	qkyqu();
}
?>