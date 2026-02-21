<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	} 
	
	$manager = $_SESSION['emri'];
	include 'funksionet.php';
	kyqu();
	
	if (isset($_POST['submit']))
	ruaj();
	
	mysql_select_db('radius');
	$id = $_GET['id'];
    $query = "select * from faturat where id=$id";
    $result = mysql_query($query) or die("<br>Gabime ne sql<br>$query");
	$res = mysql_fetch_row($result);
	qkyqu();

	$privilegj=25;
	include 'privilegj.php';
?>
<head>
</script>
<script language="JavaScript" src=skripta.js>
</script>
<link rel="stylesheet" type="text/css" href="stili.css" />
</head>
<body bgcolor="#CCCCFF">

<p><b><font size="4" face="Verdana">Edito Faturen:</font></b></p>
<form action=editofature.php?<?php echo "id=".$id; ?> method=post>
<table border="0" id="table1">
	<tr>
		<td><font face="Verdana" size="2">Emri:</font></td>
		<td><input type=hidden name=emri value="<?php echo $res[0]; ?>">
        <font face="Verdana" size="2"> <b><?php echo $res[0]; ?></td>
	</tr>
	<tr>
		<td><font face="Verdana" size="2">Nr. Rendor</font></td>
		<td><input type=hidden name=rendor value="<?php echo $res[1]; ?>">
        <font face="Verdana" size="2"> <b><?php echo $res[1]; ?></td>
	</tr>
	<tr>
		<td><font face="Verdana" size="2">Data prej:</font></td>
		<td><input type="text" name="dataprej" size="20" value="<?php echo data($res[2]); ?>">
		<a onclick="displayDatePicker('dataprej', false, 'dmy', '.');" >
	<img src=images/calendar.JPG width="19" height="18"></a></td>
	</tr>
<tr>
		<td><font face="Verdana" size="2">Data deri:</font></td>
		<td><input type="text" name="dataderi" size="20" value="<?php echo data($res[3]); ?>">
 		<a onclick="displayDatePicker('dataderi', false, 'dmy', '.');" >
	<img src=images/calendar.JPG width="19" height="18"></a></td>
	</tr>
	<tr>
		<td><font face="Verdana" size="2">Data pageses:</font></td>
		
                <td><input type="text" name="datapageses" size="20" <?php 
         if(strlen(trim($res[4]))>0)
           echo "value=\"".data($res[4])."\"";
           else
           echo "value=\"\""; ?> >
	<a onclick="displayDatePicker('datapageses', false, 'dmy', '.');" >
	<img src=images/calendar.JPG width="19" height="18"></a></td>
	</tr>
	
	<tr>
		<td><font face="Verdana" size="2">Date e skadimit:</font></td>
		<td><input type="checkbox" name="vazhdo" value="No" />
		<font face="Verdana" size="2">
		Data e mesiperme duhet ta ndal internetin
</td>
	<tr>
		<td><font face="Verdana" size="2">Pershkrimi:</font></td>
		<td><textarea rows="3" name="pershkrimi" cols="25"><?php echo $res[5]; ?></textarea></td>
	</tr>
	<tr>
		<td><font face="Verdana" size="2">Statusi:</font></td>
		<td><select size="1" name="statusi">
	<option value=<?php echo "Aktiv"; if($res[6]=="Aktiv") echo " selected"; ?>>Aktiv</option>
	<option value=<?php echo "Pauz"; if($res[6]=="Pauze") echo " selected"; ?>>Pauze</option>
	<option value=<?php echo "Gratis"; if($res[6]=="Gratis") echo " selected"; ?>>Gratis</option>
	<option value=<?php echo "Kompenzim"; if($res[6]=="Kompenzim") echo " selected"; ?>>Kompenzim</option>
	<option value=<?php echo "Arkiv"; if($res[6]=="Arkiv") echo " selected"; ?>>Arkiv</option></td>
	</tr>
	<tr>
		<td><font face="Verdana" size="2">Vlera:</font></td>
		<td><input type="text" name="vlera" size="20" value="<?php echo $res[7]; ?>"></td>
	</tr>
	<tr><td>&nbsp;<td>
	<tr><td colspan=2><font face="Verdana" size="2"><b>Ndrrimi i paketes - shpejtesise
	<tr>
	<td><font face="Verdana" size="2">Ndrro paketen:
	<td><select size="1" name="paketa">
	            <option value=0 selected>Jo</option>
             	<option value=1>Po</option>
    <tr>
	<td><font face="Verdana" size="2">Paketa:
	<td>
	<select size="1" name="servisi">
	<?php $query2 = "select rm_services.srvname, rm_services.srvid ".
                    "from rm_services where enableservice=1";
    $rezultati=mysql_query($query2) or die("gabime te paketa");
    
    // kqyre cilen paket e ka klienti
    $query3 = "select srvid from rm_users where username=\"$res[0]\"";
    $rezultati3 = mysql_query($query3) or die ("gabime ne sql3");
    $rez3 = mysql_fetch_row($rezultati3);
    
    while($rez = mysql_fetch_row($rezultati)){ ?>
    <option value=<?php echo "\"$rez[1]\"";
                   if($rez[1]==$rez3[0])
                      echo " selected";
                   echo ">$rez[0]</option>";
    } ?>
    
	<tr>
		<td>&nbsp;</td>
		<td><input type="submit" value="Ruaj" name="submit">
		<input type="reset" value="Reset" name="pastro"></td>
	</tr>
</table> <br><font face=verdana size=2>
[<a href=userdetails.php?user=<?php echo $res[0]; ?>><- Mbrapa</a>]
[<a target="_blank" href=printinvoice.php?id=<?php echo $res[1]; ?>>Printo</a>]</font>
</form>
<?php
function ruaj(){
//if (isset($_POST['submit'])){
   $username   = $_POST['emri'];
   $id         = $_POST['rendor'];
   $dprej      = todate($_POST['dataprej']);
   $dderi = todate($_POST['dataderi']);

   if (isset($_POST['datapageses']))
	$dpageses   = todate($_POST['datapageses']);
   else
   $dpageses = NULL;
   
   $pershkrimi = $_POST['pershkrimi'];
   $statusi    = $_POST['statusi'];
   $vlera      = $_POST['vlera'];
   
   $vazhdo     = $_POST['vazhdo'];
   
   $paketa     = $_POST['paketa'];
   $servisi    = $_POST['servisi'];
   
   kyqu();
   // ruaj ndryshimet e fatures
   if (isset($_POST['datapageses']) && strlen(trim($_POST['datapageses']))>0)
   $query_update = "update faturat set prej='".$dprej."', deri='".$dderi."', data_pageses='".$dpageses."', ".
                   "pershkrimi ='".$pershkrimi."', statusi=\"$statusi\", vlera=$vlera ".
                   "where id=$id";
   else
   $query_update = "update faturat set prej='".$dprej."', deri='".$dderi."', data_pageses=NULL, ".
                   "pershkrimi ='".$pershkrimi."', statusi=\"$statusi\", vlera=$vlera ".
                   "where id=$id";
   mysql_query($query_update) or die("Ndyrshimi ne fature ishte i pa mundur: <br>$query_update");
   
   // vendosja daten e skadences
   if(isset($_POST['vazhdo']) && $_POST['vazhdo'] != "Jo"){
       //$data_update = $dderi. ' 01:00:00';
       $query_vazhdo = "update rm_users set expiration=concat(DATE_ADD(\"$dderi\", INTERVAL 3 DAY), \" 01:00:00\") where username=\"$username\"";
       mysql_query($query_vazhdo) or die("data e skadences nuk u ndryshua $query_vazhdo");
   }

   // ndrroja shpejtesin dmth paketen
   if($paketa == "1"){
       $query_paketa = "update rm_users set srvid=$servisi where username=\"$username\"";
       mysql_query($query_paketa) or die("Paketa nuk u ndrrua $query_paketa");
   }
   qkyqu();
}
?>
</body>
