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
	$username= $_GET['user'];
	$qry_datat = "select max(fat_kontratat.deri) from fat_kontratat where klienti='$username'
					and fat_kontratat.lloji = 1
					union
					select max(fat_kontratat.deri) from fat_kontratat where klienti='$username'
					and fat_kontratat.lloji = 2";
	$rez_datat = mysql_query($qry_datat) or die('Ngecje te datat ');
	$i = 1;
	$data;
	while($datat = mysql_fetch_row($rez_datat)){
		$data[$i] = $datat[0];
		$i++;
	}
?>
<!-- shtimi i nje fature te re -->
<head>
<link rel="stylesheet" type="text/css" href="stili.css" />
<script language="JavaScript" src=skripta.js></script>
<script>
function kontratat(){
	var e = document.getElementById('lloji').value;
	if(e==1){
		document.getElementById('pajisjet').style.display='none';
		document.getElementById('prej').value = '<?php echo data($data[1]); ?>';
	}
	if(e==2){
		document.getElementById('pajisjet').style.display='block';
		document.getElementById('prej').value = '<?php echo data($data[2]); ?>';
	}
}
</script>
</head>

<body style="padding:0;" onload="kontratat();">
<?php
echo "<div class=thate>";
echo "<div class=titull>Novi Ugovor</div>";
echo "<div style=\"padding-left:10\">";
if(isset($_POST['submit']))
    ruaj();
else
    shto_kontrate();
echo "</div>";
echo "</div>";	
	
function shto_kontrate(){
	$adminid = $_SESSION['id'];
	$privilegj=14;
	include 'privilegj.php';
    $username = $_GET['user'];
		
    echo "[ <a href=listakontratave.php?user=$username>Ugovori</a> ] ";
	echo "[ Novi Ugovor ] ";
	echo "[ <a href=listafaturav.php?user=$username >Racuni</a> ]<br><br>";
?>
	<br>
	<h2>Novi Ugovor</h2><br>
	<form action=shtokontrate.php?user=<?php echo $username; ?> method=post>
	<table border=0>
	<tr>
		<td>Tip:
		<td><select name=lloji id=lloji style="font-face:verdana; font-size:14;" onchange="kontratat();">
			<option value=1>Ugovor Internet</option>
			<option value=2>Ugovor za opremu</option>
			</select>
		<td rowspan=9 valign=top width=400>
		<div id=pajisjet style="display:none;">
		<b>Izaberi uredjaj koji ide sa ovim ugovorom</b><br><br>
		<table border=0>
		<?php 
			$qry_pajisjet = "select id, emri, seriali from fat_pajisjet where username='$username' and kontrata is null";
			$rez_pajisjet = mysql_query($qry_pajisjet) or die("<p>Ngecje te pajisjet </p>".mysql_error());
			while($pajisjet = mysql_fetch_array($rez_pajisjet)){
				echo "<tr>";
				echo "<td><input type=checkbox name=pajisje[] value=".$pajisjet['id'].">";
				echo "<td>".$pajisjet['emri'];
				echo "<td>".$pajisjet['seriali'];
			}
		?>
		</table>
		</div>
	<tr>
		<td>Korisnik:
		<td><?php echo $username; ?>
	<?php /*
		$qry_prej = "select max(fat_kontratat.deri) from fat_kontratat where klienti='$username'";
		$rez_prej = mysql_query($qry_prej) or die('Ngexje te perzgjedhja');
		$rez_deri = mysql_fetch_row($rez_prej); */
	?>
	<tr>
		<td>Od:
		<td align=left><input type=text name=prej id=prej class=kalendar value="<?php echo data($data[1]); ?>" readonly onclick="displayDatePicker('prej', false, 'dmy', '.');">
	<tr>
		<td>Do:
		<td>Ugovor na 12 meseci
	<tr>
		<td>Datum potpisa:
		<td><input type=text class=kalendar name=nenshkrimi readonly onclick="displayDatePicker('nenshkrimi', false, 'dmy', '.');">
	<tr>
		<td>Nastavak:
		<td><Select name=vazhdim>
					<option value='0'selected> NE </option>
					<option value='1'> DA </option>
	<tr>
		<td>Napomena:
		<td><textarea name=koment cols=25 rows=5></textarea>
	<tr>
		<td>&nbsp;<td><input type=submit name=submit Value=" Sacuvaj ">
	</table>
	</form>
	[ <a href=listafaturav.php?user=<?php echo $username; ?>><- Nazad</a> ]<br><br>
		
<?php }
function ruaj(){
	$username= $_GET['user'];
	$lloji   = $_POST['lloji'];
    $prej    = todate($_POST['prej']);
	$nenshkrimi= todate($_POST['nenshkrimi']);
    $vazhdim = $_POST['vazhdim'];
    $koment  = $_POST['koment'];
	
	$adminid = $_SESSION['id'];
	
    kyqu();
    $query = "insert into fat_kontratat (klienti, lloji, prej, deri, data_nenshkrimit, admin, vazhdim, koment) 
	values('$username', '$lloji', '$prej', date_add('$prej ', INTERVAL 1 YEAR), '$nenshkrimi', $adminid, $vazhdim, '$koment')";
    //echo $query;
    mysql_query($query) or die("Te dhenat nuk u ruajten !");
    $id  = mysql_insert_id();
	echo "<div align=center><br><p><font face=verdana size=2> Ugovor broj $id za <u>$username</u> je uspesno sacuvan!</font></p>";
	echo "<br><br><img src=images/iconspng/check-64.png width=50 height=50><br><br></div>";
 	
	if($lloji == 2) {
		$pajisje = $_POST['pajisje'];
		
		$qry1 = "update fat_pajisjet set kontrata=null where kontrata=$id";
		mysql_query($qry1) or die("<p>Ngecje te kontratat</p>");
		
		foreach($pajisje as $a){
			$qry = "update fat_pajisjet set kontrata=$id where id=$a";
			mysql_query($qry) or die("<p>Ngecje te pajisjet 2</p>");
		}		
	}
    echo "<br>";
    echo "<a href=listakontratave.php?user=$username>[<- Nazad]</a>";	
    echo " ";
	echo "[ <a href=listafaturav.php?user=$username >Racuni</a> ]<br><br>";
}
qkyqu();
?>