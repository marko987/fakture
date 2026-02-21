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
<script src=skripta.js></script>
<script src=excelskripta.js></script>
<link rel="stylesheet" type="text/css" href="stili.css">
<script>
function js_dy(){	
	var emri = document.getElementById("emri").value;
	var muajt = document.getElementById("muajt").value;
	if (window.XMLHttpRequest){// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
  	}
	var rez;
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4 && xmlhttp.status==200){
			rez = JSON.parse(xmlhttp.responseText);
		    document.getElementById("pagesa_aktivizimit").value = rez.aktivizimi;
			document.getElementById("txt_kaucion").value=rez.kaucioni;
    	}
  	};
	xmlhttp.open("GET","a_kauc_dhe_aktiv.php?emri="+emri+"&muajt="+muajt, true);
	xmlhttp.send();
}
</script>
</head>
<body>
<div class=thate>
<div class=titull>Registrovanje uredjaja</div>
<?php
if(isset($_POST['submit'])){
	$username = $_GET['user'];
	$emri 	  = $_POST['emri'];
	$kaucion  = $_POST['kaucion'];
	$akt_muajt = $_POST['muajt'];
	$pag_aktiv = $_POST['pagesa_aktivizimit'];
	$seriali   = $_POST['seriali'];
	$pershkrimi= $_POST['pershkrimi'];
	$data_marr = todate($_POST['data_marrjes']);
	$koment    = $_POST['koment'];

	$me_kaucion = 0;
	$me_aktivizim = 0;

	if($kaucion != 0)
		$me_kaucion = 1;
	if($pag_aktiv != 0)
		$me_aktivizim = 1;

	if($emri == -1){
		echo "<p>Nuk eshte zjgedhur pajisja!</p>";
		echo "<p>Ju lutem provone <b><a href=shtopajisje.php?user=$username>perseri</a></b>.</p>";
		return;
	}

	if(isset($_POST['data_marrjes']))
		$qry = "insert into fat_pajisjet(username, emri, seriali, pershkrimi,  data_marrjes, data_pageses, me_kaucion, kaucion, me_aktivizim, aktivizim_muajt, aktivizim_vlera, koment, admin)
			values('$username', '$emri', '$seriali', '$pershkrimi', '$data_marr', date(now()), '$me_kaucion', '$kaucion', '$me_aktivizim', '$akt_muajt', '$pag_aktiv', '$koment', '$adminid')";
	else
		$qry = "insert into fat_pajisjet(username, emri, seriali, pershkrimi,  data_marrjes, data_pageses, me_kaucion, kaucion, me_aktivizim, aktivizim_muajt, aktivizim_vlera, koment, admin)
			values('$username', '$emri', '$seriali', '$pershkrimi', date(now()), date(now()), '$me_kaucion', '$kaucion', '$me_aktivizim', '$akt_muajt', '$pag_aktiv', '$koment', '$adminid')";
	
	mysql_query($qry) or die("<p>Pajisja nuk u ruajt, ".mysql_error()."</p>[ <a href=shtopajisje.php?user=$username >Provone perseri</a> ] 
				ose [ <a href=listafaturav.php?user=$username > <-Kthehu mbrapa</a> ]");
	
	echo "<div align=center><p>Pajisja u regjistrua me sukses</p>";
	echo "<p><img src=images/iconspng/check-64.png width=50 height=50></p>";
	echo "<p>[ <a href=listapajisjev.php?username=$username >Pajisjet</a> ]"; 
	echo " ose [ <a href=listafaturav.php?user=$username >Faturat</a> ]</p>";
}

else {
$username = $_GET['user'];
$privilegj=51;
include 'privilegj.php';

?>
<p>[ <a href="listapajisjev.php?username=<?php echo $username; ?>"><- Nazad</a> ]
<h2>Registrovane uredjaja za <?php echo $username; ?></h2>
<br>
<form action="shtopajisje.php?user=<?php echo $username; ?>" method=post>
<table border=0 style="border-collapse:separate;">
<tr>
	<td>Korisnik:
	<td><font size=2><?php echo $username; ?></font></td>
<tr>
	<td>Ime uredjaja:</td>
	<td><select name="emri" id='emri' onchange="js_dy();">
		<option value='-1'>- Izabrati uredjaj -</option>
		<?php 
			$qry_pajisja = "select emri from fat_llojipajisjev where aktiv=1 order by emri";
			$rez_pajisja = mysql_query($qry_pajisja) or die('<p>Ngecje te pajisjet</p>');
			while($r_p = mysql_fetch_row($rez_pajisja))
				echo "<option value='$r_p[0]'>$r_p[0]</option>";
			?>
			</select>
	</td>
</tr>
<tr>
	<td>Kaucija:</td>
	<td><input type='text' name='kaucion' id="txt_kaucion" value='0' readonly></td>
</tr>
<tr>
	<td>Aktiviran:</td>
	<td><select name='muajt' id="muajt" onchange="js_dy();">
			<option value='1'>1 mesec</option>
			<option value='3'>3 meseca</option>
			<option value='6'>6 meseca</option>
			<option value='12'>12 meseca</option>
		</select>
	</td>
</tr>
<tr>
	<td>Naknada za aktiviranje:</td>
	<td><input type='text' name='pagesa_aktivizimit' value='0' id='pagesa_aktivizimit' readonly></td>
</tr>
<tr>
	<td>Serijski broj:
	<td><input type=text name=seriali>
<tr>
	<td>Opis:
	<td><textarea name='pershkrimi' rows='4' cols='25' placeholder='Opis uredjaja'></textarea>
<tr>
	<td>Datum postavljanja:
	<td ><input type=text name='data_marrjes' class='kalendar' onclick="displayDatePicker('data_marrjes', false, 'dmy', '.');" readonly>
<tr>
	<td>Napomena:
	<td><textarea name='koment' rows='4' cols='25' placeholder="Napomena"></textarea>
<tr>
	<td>
	<td><input type=submit name='submit' value=" Sacuvaj ">
</table>
<?php
echo "[ <a href=listapajisjev.php?username=$username><- Nazad</a> ]";
}
qkyqu();
?>
</div>
</body>