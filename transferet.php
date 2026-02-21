<?php
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
		
	}
	
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];

	kyqu();
?>
<head>
<script type="text/javascript" src="jquery-3.3.1.js"></script>
<script >
function ndryshimi(){
	var a=document.getElementById("koha").value;
    if(a=="data"){
		document.getElementById("data").disabled = false;
    }
	else{
		document.getElementById("data").disabled =true;
	}
}
$(document).ready(function(){
		$('#shpenzimet').click(function(){
			
			//$("#shpenzimet_div").removeClass("hidden")
			

                //$("#dialog").dialog({modal: true, height: 590, width: 1005 });
              window.open("rap_shpenzime.php?id=$admin","Rap_i_shpenzimeve", 'top=80,left=220,width=720, height=480');		
			
		})
		//$("#shpenzimet_div").addClass("hidden")
})
</script>

<style>
#shpenzimet_div{
		
		align:center;
        position:top;
		width:95%;
        height:100%;
		margin-top: 2%;
		margin-left: 2%;
       /* margin-top: 0px; set to a negative number 1/2 of your height*/
       /* margin-left: 0px; set to a negative number 1/2 of your width*/
        border: 1px solid #ccc;
        border:  1px solid black;
        z-index:100;
	}
.hidden { display: none }

#shiriti_lart {

	
}
#close {
	border: 1px solid #ccc;
}
#msg_shirit{
	border: 1px solid #ccc;
}
#content {
	border: 1px solid #ccc;
}

.input_dis{
	width:50%;
	left-margin:0px;
	border: 0px;
	padding:2px;
	background : #e1e1e1;
	caret-color: transparent;
	cursor: default;
}
.input_shuma{
	width:80px;
	left-margin:0px;
	border: 0px;
	padding:2px;
	#background : #e1e1e1;
	caret-color: transparent;
	cursor: default;
text-align: center;
}
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}

.input_dis_sub2{
	width:50%;
	left-margin:0px;
	border: 0px;
	padding:2px;
	background : #e1e1e1;
	caret-color: transparent;
	cursor: default;
	font-weight:900;
}

textarea:focus, input:focus {
    #color: #000000;
}
</style>
</head>
<!-- qetu eshte body -->
<body>
<?php
	$privilegj=111;
		$qry_priv = "select fat_autorizimet.`true` from fat_autorizimet where id_admin=$adminid and id_priv=$privilegj";
		//echo "$qry_priv<br>";
		$rez_priv = mysql_query($qry_priv) or die('Ngecje te privilegjet '. mysql_error());
		$priv = mysql_fetch_row($rez_priv);

		if(mysql_num_rows($rez_priv) == 0 || $priv[0] == 0){
			$cashier=1;
			$aprovo=0;
		}
		else {
			$cashier=0;
			$aprovo=1;
		}

	//exit ("EXIT");
?>

	<form name=forma method="POST" id="froma1" action='raportet.php?cont=transferet'>
	<table border="0">
	<tr>
		<td>Prodavac: </td>
		<td>
			
	<?php
		echo "<select name=shitesi_id>";

		if($cashier==0){
			if(isset($_POST['submit_shitsi'])){
				$shitesi_id = $_POST['shitesi_id'];
				}
			else if(isset($_POST['submit3'])){
				$shitesi_id = $_POST['shitesi_id'];
			}
			else if(isset($_POST['submit2'])){
				$shitesi_id = $_POST['shitesi_id'];
			}
			else {
				$shitesi_id = $adminid;
			}
				
				
			$qrt_shitesi = "select id, username from fat_admin order by username";
			$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
			echo "<option value=0>-Te gjithe-</option>";
			while($rez = mysql_fetch_row($rzt_shitesi)){
				echo "<option value=$rez[0] ";
				if($shitesi_id==$rez[0]) echo " selected ";
				echo "> $rez[1] </option>";
			}
		}
		else {
			if(isset($_POST['submit_shitsi'])){
				$shitesi_id = $_POST['shitesi_id'];
				}
			else if(isset($_POST['submit3'])){
				$shitesi_id = $_POST['shitesi_id'];
			}
			else if(isset($_POST['submit2'])){
				$shitesi_id = $_POST['shitesi_id'];
			}
			else {
					$shitesi_id = $adminid;
			}

			echo "<option value=$adminid ";
				echo " selected ";
			echo "> $admin </option>";
			}
			echo "</select>";
		?>
			
		</td>

	  <td>&nbsp;</td>
	  <td><input type="submit" value="Pretraživanje" name="submit_shitsi">
		</font></td>
	</tr>
</table>
</form>




<font face=verdana size=2>
<?php

//include 'privilegj.php';
?>
<h2>Novac za transfer</h2>
<?php
	

	if(isset($_POST['submit_shitsi'])){
		$shitesi_id = $_POST['shitesi_id'];
		//echo "shitesi: $shitesi_id";
	}
	else {
		if(isset($_POST['submit3'])){}
		else if(isset($_POST['submit2'])){}
		else if(isset($_POST['submitaprovo'])){}
		else {exit();}
		
		}

if(isset($_POST['submitaprovo'])){
		$transfer_id = $_POST['transfer_id'];
		echo "transfer_id: $transfer_id";
		
		
		$aprovo = "update fat_transferet set aprovo_id=$adminid where id=$transfer_id";
		mysql_query($aprovo) or die(mysql_error());
		
		
		
/* 		$ruaj_transferin = "insert into fat_aprovimet(admin) values($shitesi_id)";
		mysql_query($ruaj_transferin) or die("<p>gabim 02</p>$ruaj_transferin" .  mysql_error()); */
	
	
exit();
}
		
if(isset($_POST['submit3'])){
	
	echo "<table class=raport border=1>";
		echo "<tr>";
			echo "<th>Nr";
			echo "<th>Shitesi";
			echo "<th>Prej";
			echo "<th>Deri";
			echo "<th>Shitje";
			echo "<th>Kaucione";
			echo "<th>Kthim Kaucione";
			echo "<th>Shpenzime";
			echo "<th>Total";
			echo "<th>Shuma per transfer";
			echo "<th>Statusi";
			echo "<th>Aprovuar";


	
/* 		$shitesi = $_POST['shitesi'];
		$shitesi_id = $_POST['shitesi_id'];
		$fat_id_prej = $_POST['fat_id_prej'];
		$fat_id_deri = $_POST['fat_id_deri'];
		$fat_id_deri = $_POST['fat_id_deri'];
		$fat_id_deri = $_POST['fat_id_deri'];
		$shitje = $_POST['shitje'];
		
		$kaucion = $_POST['kaucion'];
		$kaucion_kthe = $_POST['kaucion_kthe'];
		$shpenzim = $_POST['shpenzim'];
		$total = $_POST['total'];
		$shuma_per_transfer = $_POST['shuma_per_transfer']; */
		
		$shitesi = $_POST['shitesi'];
		$shitesi_id = $_POST['shitesi_id'];
		$fat_id_prej = $_POST['fat_id_prej'];
		$fat_id_deri = $_POST['fat_id_deri'];
		$shpenzim_id_prej = $_POST['shpenzim_id_prej'];
		$shpenzim_id_deri = $_POST['shpenzim_id_deri'];
		$kaucion_id_prej =$_POST['kaucion_id_prej'];
		$kaucion_id_deri =$_POST['kaucion_id_deri'];
		$kaucion_id_kthim_prej = $_POST['kaucion_id_kthim_prej'];
		$kaucion_id_kthim_deri = $_POST['kaucion_id_kthim_deri'];
		if (!is_numeric($kaucion_id_kthim_deri))$kaucion_id_kthim_deri=0;
		$shitje = $_POST['shitje'];
		
		$kaucion = $_POST['kaucion'];
		$kaucion_kthe = $_POST['kaucion_kthe'];
		$shpenzim = $_POST['shpenzim'];
		$total = $_POST['total'];
		$shuma_per_transfer = $_POST['shuma_per_transfer'];
		
		

		
		
		echo "<tr border=0><td><td><td><td><td><td><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail>";
		echo "</table>";
				echo "
				shitesi: $shitesi <br>
				shitesi_id: $shitesi_id <br>
				Shitje: $shitje <br>
				Kaucion: $kaucion <br>
				kthim kaucion: $kaucion_kthe <br>
				shpenzim: $shpenzim <br>
				total: $total <br>
				shuma_per_transfer: $shuma_per_transfer <br>
				faturat: $fat_id_prej - $fat_id_deri <br>
				shpenzim: $shpenzim_id_prej - $shpenzim_id_deri, <br>
				kaucion id: $kaucion_id_prej - $kaucion_id_deri <br>
				kaucione kthim: $kaucion_id_kthim_prej - $kaucion_id_kthim_deri <br>";
		
		
		$mbetja=0;
		if($shuma_per_transfer<$total){
			$mbetja=$total-$shuma_per_transfer;
		echo "Mbetja per transferin e radhes: $mbetja";
		echo "<tr class=rend align=center>";
		}
		
		
		
	
	$qry1 = "insert into fat_transferet(admin, fat_id_prej, fat_id_deri, shpenzim_id_prej, shpenzim_id_deri, kaucion_id_prej, kaucion_id_deri, 
				kaucion_id_kthim_prej, kaucion_id_kthim_deri, shuma_e_transferuar, mbetja, transfered)
			values($shitesi_id, $fat_id_prej, $fat_id_deri, $shpenzim_id_prej, $shpenzim_id_deri, $kaucion_id_prej, $kaucion_id_deri, 
				$kaucion_id_kthim_prej, $kaucion_id_kthim_deri, $shuma_per_transfer, $mbetja, '1')";
	mysql_query($qry1) or die("<p>gabim 02</p>$qry1" .  mysql_error());
	
	exit("<br><br>");
	echo "<td class=raport colspan=12>";
	echo "<h3>Te dhenat u ruajten</h3>";
 	echo "<tr class=rend align=center>";
	echo "<td class=raport colspan=12>";
	echo "<h4>Shitesi: $shitesi, fat_prej: $fat_id_prej, fat_deri: $fat_id_deri, shuma: $shitje </h4>"; 
	
		echo "<tr border=0><td><td><td><td><td><td><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail>";
		echo "</table>";
	
	sleep(1);
}
			


if(isset($_POST['submit2'])){
	echo "<table class=raport border=1>";
		echo "<tr>";
			echo "<th>Nr";
			echo "<th>Shitesi";
			echo "<th>Shitje";
			echo "<th>Kaucione";
			echo "<th>Kthim Kaucione";
			echo "<th>Shpenzime";
			echo "<th>Total";
			echo "<th>Shuma per transfer";
			echo "<th>";
	
	//echo "submit";
		
		$shitesi = $_POST['shitesi'];
		$shitesi_id = $_POST['shitesi_id'];
		$fat_id_prej = $_POST['fat_id_prej'];
		$fat_id_deri = $_POST['fat_id_deri'];
		$shpenzim_id_prej = $_POST['shpenzim_id_prej'];
		$shpenzim_id_deri = $_POST['shpenzim_id_deri'];
		$kaucion_id_prej =$_POST['kaucion_id_prej'];
		$kaucion_id_deri =$_POST['kaucion_id_deri'];
		$kaucion_id_kthim_prej = $_POST['kaucion_id_kthim_prej'];
		//$kaucion_id_kthim_deri = $_POST['kaucion_id_kthim_deri'];
		$shitje = $_POST['shitje'];
		
		$kaucion = $_POST['kaucion'];
		$kaucion_kthe = $_POST['kaucion_kthe'];
		$shpenzim = $_POST['shpenzim'];
		$total = $_POST['total'];
		$shuma_per_transfer = $_POST['shuma_per_transfer'];
		
		$kaucion_id_kthim_deri = mysql_result(mysql_query("SELECT id_kthim FROM fat_pajisjet where pranoi=$shitesi_id and id_kthim>0 order by id_kthim DESC LIMIT 1"),0);
		$kaucion_id_kthim_deri++;
		//exit("First Transfer : $kaucion_id_kthim_deri");
		$last_transfer = mysql_result(mysql_query("SELECT aprovo_id FROM fat_transferet where admin=$shitesi_id and transfered='1' order by id DESC LIMIT 1"),0);
		
		if (is_numeric($last_transfer)) {
			if($last_transfer==0){
				echo "<tr border=0><td><td><td><td><td><td><td><td><td>";
				echo "</table>";
				exit ("<h2 align=center style='color:red'  >Transferi i kalauar nuk eshte aprovuar ende.</h2>");
			}
		}
		else {
			exit("First Transfer");
		}
		
		
/* 		exit("	
				faturat: $fat_id_prej - $fat_id_deri <br>
				shpenzim: $shpenzim_id_prej - $shpenzim_id_deri, <br>
				kaucion id: $kaucion_id_prej - $kaucion_id_deri <br>
				kaucione kthim: $kaucion_id_kthim_prej - $kaucion_id_kthim_deri <br>"); */
		
		
			echo"<form name=transferet action=raportet.php?cont=transferet method=post>";
			$shitesi = mysql_result(mysql_query("SELECT username FROM fat_admin where id=$shitesi_id LIMIT 1"),0);
			echo "<tr class=rend align=center>";
			if($shuma_per_transfer>$total){
				echo"</form>";
				
				echo "<tr border=0><td><td><td><td><td><td><td><td><td>";
				echo "</table>";
				//exit("<td class=raport>Shuma per transfer eshte me e madhe se totali i arkes</td>");
				exit ("<h2 align=center style='color:red'  >Shuma per transfer eshte me e madhe se totali i arkes</h2>");
			}			
			if($shuma_per_transfer<=0){
				echo"</form>";
				
				echo "<tr border=0><td><td><td><td><td><td><td><td><td>";
				echo "</table>";
				//exit("<td class=raport>Shuma per transfer eshte me e madhe se totali i arkes</td>");
				exit ("<h2 align=center style='color:red'  >Shuma per transfer me e vogel se 1</h2>");
			}
			
			echo "<td class=raport>--";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=shitesi_id value=$shitesi_id >$shitesi</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=shitje value=$shitje >$shitje</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=kaucion value=$kaucion >$kaucion</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=kaucion_kthe value=$kaucion_kthe >$kaucion_kthe</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=shpenzim value=$shpenzim >$shpenzim</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=total value=$total >$total</input>";
			echo "<td class=raport><input hidden readonly class=input_dis_sub2 type=text name=shuma_per_transfer value=$shuma_per_transfer ><b>$shuma_per_transfer</b></input>";
			
			echo "<input hidden readonly $fat_id_prej class=input_dis type=text name=fat_id_prej  value=$fat_id_prej ></input>";
			echo "<input hidden readonly $fat_id_deri class=input_dis type=text name=fat_id_deri  value=$fat_id_deri ></input>";			
			
			echo "<input hidden readonly $shpenzim_id_prej class=input_dis type=text name=shpenzim_id_prej  value=$shpenzim_id_prej ></input>";
			echo "<input hidden readonly $shpenzim_id_deri class=input_dis type=text name=shpenzim_id_deri  value=$shpenzim_id_deri ></input>";
			
			echo "<input hidden readonly $kaucion_id_prej class=input_dis type=text name=kaucion_id_prej  value=$kaucion_id_prej ></input>";
			echo "<input hidden readonly $kaucion_id_deri class=input_dis type=text name=kaucion_id_deri  value=$kaucion_id_deri ></input>";
			
			
			echo "<input hidden readonly $kaucion_id_kthim_prej class=input_dis type=text name=kaucion_id_kthim_prej  value=$kaucion_id_kthim_prej ></input>";
			echo "<input hidden readonly $kaucion_id_kthim_deri class=input_dis type=text name=kaucion_id_kthim_deri  value=$kaucion_id_kthim_deri ></input>";

			
			echo "<td class=raport>";
			echo "<input type=submit name=submit3 value='Ruaj'>";
			echo"</form>";
			echo "<tr border=0><td><td><td><td><td><td><td><td><td>";
			echo "</table>";
			echo "<h2 align=center style='color:red'  >Ju lutem verifikoni shenimet per transfer</h2>";
	
		exit();
}
else {
	
}

echo "<table class=raport border=1>";
		echo "<tr>";
			echo "<th>Broj";
			echo "<th>Prodavac";
			echo "<th>Od";
			echo "<th>Do";
			echo "<th>Vreme prenosa";
			echo "<th>Prodaja";
			echo "<th>Kaucija";
			echo "<th>Povratak kaucije";
			echo "<th>Troskovi";
			echo "<th>Ostalo";
			echo "<th>Ukupno";
			echo "<th>Iznos";
			echo "<th>Odobreno";
			echo "<th>Status";
			echo "<th>Odobren";


	$shitje = 0;
	$shpenzim = 0;
	$kaucion = 0;
	$kaucion_kthe = 0;
	$total=0;

	if( $shitesi_id==0 ){
		include 'raport_i_transfereve.php';
		exit();
	}
	//////////////////////////		Pjesa per shitje - fatura
	$last_transfer = mysql_result(mysql_query("SELECT id FROM fat_transferet where admin=$shitesi_id and transfered='1' order by id DESC LIMIT 1"),0);
	$fat_id_prej = mysql_result(mysql_query("SELECT fat_id_deri FROM fat_transferet where admin=$shitesi_id and transfered='1' and id=$last_transfer LIMIT 1"),0);
	
	
	// Ne rast se shitesi ska as nje transfer
	 if (is_numeric($last_transfer)) {
		 $first_transfer=0;
		 $fat_id_prej++;
		 $fat_id_deri = mysql_result(mysql_query("SELECT id FROM fat_faturat where admin=$shitesi_id and data_pag IS NOT NULL order by id DESC LIMIT 1"),0);
	 }
	 else {
		
		$qry = "insert into fat_transferet 
		(admin, fat_id_prej, fat_id_deri, shpenzim_id_prej, shpenzim_id_deri, 
		kaucion_id_prej, kaucion_id_deri, kaucion_id_kthim_prej, kaucion_id_kthim_deri, transfered)
		values($shitesi_id, 0, 0, 0, 0, 0, 0, 0, 0, 1)";
		mysql_query($qry) or die(mysql_error());
		
		$last_transfer = mysql_result(mysql_query("SELECT id FROM fat_transferet where admin=$shitesi_id and transfered='1' order by id DESC LIMIT 1"),0);
		

		
		$fat_id_prej = mysql_result(mysql_query("SELECT id FROM fat_faturat where admin=$shitesi_id order by id LIMIT 1"),0);
		if (!is_numeric($fat_id_prej))$fat_id_prej=0;
		$fat_id_deri = mysql_result(mysql_query("SELECT id FROM fat_faturat where admin=$shitesi_id and data_pag IS NOT NULL order by id DESC LIMIT 1"),0);
		$first_transfer=0;
	 }
	
	//exit("last transfer:  $last_transfer");
 	$query2 = "select vlera from fat_faturat where fat_faturat.admin=$shitesi_id and id>=$fat_id_prej and data_pag IS NOT NULL";
			//$result2 = mysql_query($query2) or die("gabime te 01 <br>$query2<br>" .  mysql_error());
			$result2 = mysql_query($query2) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
			$result2_row = mysql_num_rows($result2);
			while ($rez2 = mysql_fetch_row($result2)){
				$shitje = $shitje + $rez2[0];
		}
	
	
	$mbetja = mysql_result(mysql_query("SELECT mbetja FROM fat_transferet where id=$last_transfer LIMIT 1"),0);
		
		
	
	
	//////////////////////////		Pjesa per shpenzime
	$shpenzim_id_prej = mysql_result(mysql_query("SELECT shpenzim_id_deri FROM fat_transferet where admin=$shitesi_id and transfered='1' and id=$last_transfer LIMIT 1"),0);
	if (is_numeric($shpenzim_id_prej)) { }
	 else {		$shpenzim_id_prej=0;	 }
	 
	$shpenzim_id_deri = mysql_result(mysql_query("SELECT id FROM fat_shpenzime where admin=$shitesi_id order by id DESC LIMIT 1"),0);
	if (is_numeric($shpenzim_id_deri)) { }
	 else {		$shpenzim_id_deri=$shpenzim_id_prej + 1 ;	 }
	
	
	$query_sh = "select vlera from fat_shpenzime where fat_shpenzime.admin=$shitesi_id and id>$shpenzim_id_prej";
	$result_sh = mysql_query($query_sh) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature" .  mysql_error());
	$result_sh_row = mysql_num_rows($result_sh);
	while ($rez2_sh = mysql_fetch_row($result_sh)){
		$shpenzim = $shpenzim + $rez2_sh[0];
	} 	
	
	
	//////////////////////////		Pjesa per kaucione
	$kaucion_id_prej = mysql_result(mysql_query("SELECT kaucion_id_deri FROM fat_transferet where admin=$shitesi_id and transfered='1' and id=$last_transfer LIMIT 1"),0);
	 if (is_numeric($kaucion_id_prej)) {}
	 else {		$kaucion_id_prej=0;	 }
	$kaucion_id_deri = mysql_result(mysql_query("SELECT id FROM fat_pajisjet where admin=$shitesi_id order by id DESC LIMIT 1"),0);
	if (is_numeric($kaucion_id_deri)) { }
	 else {		$kaucion_id_deri=$kaucion_id_prej + 1 ;	 }
	
	$query_kaucion = "select kaucion, id from fat_pajisjet where fat_pajisjet.admin=$shitesi_id and id>$kaucion_id_prej";
	$result2_k = mysql_query($query_kaucion) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
	$result2_k_row = mysql_num_rows($result2_k);
	while ($rez2_k = mysql_fetch_row($result2_k)){
		$kaucion = $kaucion + $rez2_k[0];
		//echo "<br>id:  $rez2_k[1]";
	}
	
	
	//////////////////////////		Pjesa per kthim te kaucione
	// Per id te kaucioneve
	$kaucion_id_kthim_prej = mysql_result(mysql_query("SELECT kaucion_id_kthim_deri FROM fat_transferet where admin=$shitesi_id and transfered='1' and id=$last_transfer LIMIT 1"),0);
	if (is_numeric($kaucion_id_kthim_prej)) {}
	else {		$kaucion_id_kthim_prej=0;	 }
	
	
	
	
	$kaucion_id_kthim_deri = mysql_result(mysql_query("SELECT id_kthim FROM fat_pajisjet where pranoi=$shitesi_id and id_kthim>0 order by id DESC LIMIT 1"),0);
	
	if (is_numeric($kaucion_id_kthim_deri)) {}
	else {	$kaucion_id_kthim_deri = $kaucion_id_kthim_prej+1;	 }
	
	$query_kthim_kaucion = "select kaucion_kthim, id, username from fat_pajisjet where fat_pajisjet.pranoi=$shitesi_id and id_kthim>=$kaucion_id_kthim_prej";
	$result2_kthim = mysql_query($query_kthim_kaucion) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
	$result2_kthim_row = mysql_num_rows($result2_kthim);
	while ($rez2_k = mysql_fetch_row($result2_kthim)){
		$kaucion_kthe = $kaucion_kthe + $rez2_k[0];
		//echo "$rez2_k[2]<br>";
	}

	//exit("kaucion kthim id prej  : $kaucion_id_kthim_prej<br>kaucion kthim id : $kaucion_id_kthim_deri");
			
	$total = $shitje + $kaucion - $kaucion_kthe - $shpenzim + $mbetja;
	//$field_total = round($total,0,PHP_ROUND_HALF_DOWN);
	$field_total = (floor($total));
	$shenimet = "ID\tShitesi\tPrej\tDeri\tKoha e Transferimit\tShuma e transferuar\tTransferuar nga\n";
	
	if ($first_transfer==0){
			if(isset($_POST['submit2'])){} else{
			echo"<form name=transferet action=raportet.php?cont=transferet method=post>";
			$shitesi = mysql_result(mysql_query("SELECT username FROM fat_admin where id=$shitesi_id LIMIT 1"),0);
			echo "<tr class=rend align=center>";
			echo "<td class=raport>--";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=shitesi_id value=$shitesi_id >$shitesi</input>";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=fat_id_prej value=$fat_id_prej >$fat_id_prej</input>";
			echo "<td class=raport><input hidden readonly $shitje class=input_dis type=text name=fat_id_deri  value=$fat_id_deri >$fat_id_deri</input>";
			echo "<td class=raport>--";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=shitje value=$shitje >$shitje</input>";
			echo "<td class=raport><input hidden readonly $kaucion class=input_dis type=text name=kaucion  value=$kaucion ><b>$kaucion</b></input>";
			echo "<td class=raport><input hidden readonly $kaucion_kthe class=input_dis type=text name=kaucion_kthe  value=$kaucion_kthe ><b>$kaucion_kthe</b></input>";
			echo "<td class=raport onclick=\"window.open('rap_shpenzime.php?admin=$shitesi&id=$shitesi_id', 'Rap_i_shpenzimeve', 'top=80,left=220,width=720, height=480' )\" title=\"Kliko per te pare listen e shpenzimeve.\" ><input hidden readonly $shpenzim class=input_dis type=text name=shpenzim  value=$shpenzim ><b>$shpenzim</b></input>";
			//"rap_shpenzime.php?id=$admin","Rap_i_shpenzimeve", 'top=80,left=220,width=720, height=480'
			//echo "<td class=raport id=shpenzimet title=\"Lista e shpenzimeve ne perpunim.\" ><input hidden readonly $shpenzim class=input_dis type=text name=shpenzim  value=$shpenzim ><b>$shpenzim</b></input>";
			echo "<td class=raport><input hidden readonly $mbetja class=input_dis type=text name=mbetja  value=$shpenzim ><b>$mbetja</b></input>";
			echo "<td class=raport><input hidden readonly $total class=input_dis type=text name=total  value=$total ><b>$total</b></input>";
			echo "<input hidden readonly $shpenzim_id_prej class=input_dis type=text name=shpenzim_id_prej  value=$shpenzim_id_prej ></input>";
			echo "<input hidden readonly $shpenzim_id_deri class=input_dis type=text name=shpenzim_id_deri  value=$shpenzim_id_deri ></input>";
			
			echo "<input hidden readonly $kaucion_id_prej class=input_dis type=text name=kaucion_id_prej  value=$kaucion_id_prej ></input>";
			echo "<input hidden readonly $kaucion_id_deri class=input_dis type=text name=kaucion_id_deri  value=$kaucion_id_deri ></input>";
			
			
			echo "<input hidden readonly $kaucion_id_kthim_prej class=input_dis type=text name=kaucion_id_kthim_prej  value=$kaucion_id_kthim_prej ></input>";
			echo "<input hidden readonly $kaucion_id_kthim_deri class=input_dis type=text name=kaucion_id_kthim_deri  value=$kaucion_id_kthim_deri ></input>";

			
			echo "<td class=raport><input class=input_shuma name=shuma_per_transfer value=$field_total type=number step=any></input>";
			
			echo "<td class=raport>";
			echo "<td class=raport bgcolor=#1BC800><b>Open</b>";
			echo "<td class=raport>";
			echo "<input type=submit name=submit2 value='Transfero'>";
			//echo "<td class=raport>";
			
			
			echo"</form>";
			}
	}
	$last_mb = 0;
	$query = "select fat_transferet.id, fat_transferet.admin, fat_transferet.koha_transferit, 
				fat_transferet.fat_id_prej, fat_transferet.fat_id_deri, 
				fat_transferet.shuma_e_transferuar, fat_transferet.transfer_by_admin, fat_admin.username, fat_transferet.transfered, fat_transferet.aprovo_id, 
				fat_transferet.shpenzim_id_prej, fat_transferet.shpenzim_id_deri, fat_transferet.kaucion_id_prej, fat_transferet.kaucion_id_deri, 
				fat_transferet.kaucion_id_kthim_prej, fat_transferet.kaucion_id_kthim_deri, fat_transferet.mbetja
				from fat_transferet left join fat_admin on fat_transferet.admin = fat_admin.id  
				where fat_transferet.admin=$shitesi_id and fat_transferet.transfered='1' order by id DESC limit 10";
	$result = mysql_query($query) or die("gabime te 02<br>$query<br>" .  mysql_error());
	while ($rez = mysql_fetch_row($result)){
		$transfer_by = mysql_result(mysql_query("SELECT username FROM fat_admin where id=$rez[9] LIMIT 1"),0);
		
		
		if($first_transfer==1){
			$koha_e_transferit ="-";
			$transfer_id="-";
			//$shitesi = $rez[7];
			$prej = $fat_id_prej;
			$deri = $fat_id_deri;
			
		}
		else {
			$transfer_id=$rez[0];
			//$shitesi = $rez[7];
			$prej = $rez[3];
			$deri = $rez[4];
			$koha_e_transferit =$rez[2];
			
			// shpenzim
			$sh_id_prej = $rez[10];
			$sh_id_deri = $rez[11];
			// kaucion
			$kc_id_prej = $rez[12];
			$kc_id_deri = $rez[13];
			// Kaucion kthim
			$kc_kthim_id_prej = $rez[14];
			$kc_kthim_id_deri = $rez[15];
			
			$rp_mbetja = $rez[16];
			
		}
		
		$transfered_sum = $rez[5];
		
		
		if (!is_numeric($sh_id_prej))$sh_id_prej=0;
		if (!is_numeric($sh_id_deri))$sh_id_deri=0;
		if (!is_numeric($kc_id_prej))$kc_id_prej=0;
		if (!is_numeric($kc_id_deri))$kc_id_deri=0;
		if (!is_numeric($kc_kthim_id_prej))$kc_kthim_id_prej=0;
		if (!is_numeric($kc_kthim_id_deri))$kc_kthim_id_deri=0;
			
		$apruvuar_nga = $rez[9];
		
			// Shitje
			$shitje_rap = 0;
		 	$query2 = "select vlera from fat_faturat where fat_faturat.admin=$shitesi_id and id>=$prej and id<=$deri and data_pag IS NOT NULL";
			$result2 = mysql_query($query2) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
			$result2_row = mysql_num_rows($result2);
			while ($rez2 = mysql_fetch_row($result2)){
				$shitje_rap = $shitje_rap + $rez2[0];
			}
			// Shpenzime
			$shpenzime_rap=0;
			//exit("sh_id_prej $sh_id_prej  - sh_id_deri $sh_id_deri" );
			$query_sh = 'select vlera from fat_shpenzime where id >'. $sh_id_prej.' and id <='.$sh_id_deri.' and admin='.$shitesi_id;
			$result_sh = mysql_query($query_sh) or die("<br>Gabime 07 <br>" .  mysql_error() . "<br>" . $query_sh);
			$result_sh_row = mysql_num_rows($result_sh);
			while ($rez2_sh = mysql_fetch_row($result_sh)){
				$shpenzime_rap = $shpenzime_rap + $rez2_sh[0];
			}
			// Kaucion
			$kaucion_rap = 0;
			$query_kaucion = "select kaucion, id from fat_pajisjet where fat_pajisjet.admin=$shitesi_id and id>$kc_id_prej and id<=$kc_id_deri";
			$result2_k = mysql_query($query_kaucion) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
			$result2_k_row = mysql_num_rows($result2_k);
			while ($rez2_k = mysql_fetch_row($result2_k)){
				$kaucion_rap = $kaucion_rap + $rez2_k[0];
			}
			// Kthim Kaucion
			$kaucion_kthe_rap=0;
			$query_kthim_kaucion = "select kaucion_kthim, id, username from fat_pajisjet where fat_pajisjet.pranoi=$shitesi_id and id_kthim>=$kc_kthim_id_prej and id_kthim<$kc_kthim_id_deri";
			$result2_kthim = mysql_query($query_kthim_kaucion) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
			$result2_kthim_row = mysql_num_rows($result2_kthim);
			while ($rez2_k = mysql_fetch_row($result2_kthim)){
				$kaucion_kthe_rap = $kaucion_kthe_rap + $rez2_k[0];
			}
		
		//$shenimet .= "$transfer_id\t$shitesi\t$prej\t$deri\t$koha_e_transferit\t$transfer_by\t$rez[6]\n";
		
		$last_mb =  $shitje_rap + $kaucion_rap - $kaucion_kthe_rap - $shpenzime_rap - $transfered_sum;
		
			echo "<tr class=rend align=center>";
			echo "<td class=raport>$transfer_id - $first_rap";
			echo "<td class=raport>$shitesi";
			echo "<td class=raport>$prej";
			echo "<td class=raport>$deri";
			echo "<td class=raport>$koha_e_transferit";
			
		if($rez[8]==0) {
			echo "<td class=raport><b>$shitje </b>";
			echo "<td class=raport><b>- </b>";
			echo "<td class=raport><b>- </b>";
			echo "<td class=raport><b>- </b>";
			echo "<td class=raport><b>- </b>";
			echo "<td class=raport><b>- </b>";
			echo "<td class=raport>$transfer_by";
			echo "<td class=raport><b>Open</b>";
			echo "<td class=raport><b>Open</b>";
		}
		else {
			// transferet e perfunduara
			//echo "<td class=raport><b>$rez[5] <br>$shitje_rap  <br> $prej - $deri</b>";
			echo "<td class=raport><b>$shitje_rap</b>";
			echo "<td class=raport><b>$kaucion_rap</b>";
			echo "<td class=raport><b>$kaucion_kthe_rap </b>";
			//echo "<td class=raport title=\"Lista e shpenzimeve ne perpunim.\"><b> $shpenzime_rap</b>";$sh_id_prej = $rez[10]; $sh_id_deri = $rez[11];
			
			echo "<td class=raport onclick=\"window.open('rap_shpenzime2.php?admin=$shitesi&id=$shitesi_id&sh_id_prej=$sh_id_prej&sh_id_deri=$sh_id_deri', 'Rap_i_shpenzimeve', 'top=80,left=220,width=720, height=480' )\" title=\"Kliko per te pare listen e shpenzimeve.\" >
			<input hidden readonly $shpenzim class=input_dis type=text name=shpenzim  value=$shpenzim ><b>$shpenzime_rap</b></input>";
			//echo "<td class=raport><b>$rp_mbetja - $last_mb </b>";
			echo "<td class=raport \" title=\"Mbetja ne perpunim.\" ><b>- </b>";
			echo "<td class=raport ><b>- </b>";
			echo "<td class=raport><b>$transfered_sum </b>";
			echo "<td class=raport>$transfer_by";
			echo "<td class=raport bgcolor=#1BC800><b>Transfered</b>";
			
			if($apruvuar_nga>0){
				echo "<td class=raport bgcolor=#1BC800><b>Aprovuar</b>";
				}
			else {
				if($aprovo==1){
					
					// Pjesa per aprovim
					echo "<td class=raport>";
					echo"<form name=transferet action=raportet.php?cont=transferet method=post>";
					echo "<input hidden readonly $transfer_id class=input_dis type=text name=transfer_id  value=$transfer_id ></input>";
					echo "<input type=submit name=submitaprovo value='Aprovo'>";
					echo"</form>";
				}
				else {
					echo "<td class=raport bgcolor=#AB3E26 style='color:white'><b>Ne Pritje</b>";

					}
				}
		}
		echo "<tr border=0><td><td><td><td><td><td><td><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail><td class=detail>";
		$last_mb = 0;
	}
	echo "</table>";
	//echo "<tr border=0><td><td><td><td><td><td class=detail>Gjithsejt:<td class=detail>$shitje";

	qkyqu();
	?>
	
	<form action=toexcel.php method=post>
	<input type=hidden name=shenimet value="<?php echo $shenimet; ?>">
	<!--<input type=submit name=submit value="Ruaje si excel">-->
	</form>
	<div id="shpenzimet_div" class="hidden">
	<div id="shiriti_lart">
		
	<div id="close">
		<p>X</p>
	</div>
	<div id="msg_shirit">
		<p>Lista e shpenzimeve</p>
	</div>
	</div>
	<div id=content>
		content
	</div>
	</div>
	<!-- <a onclick="ToExcel(tabela)">Shiko ne Excel</a> (vetem ne IE) -->