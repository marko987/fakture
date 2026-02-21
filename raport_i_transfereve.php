<?php
//echo "</table>";
$nr=0;
	$sub_shitje=0;
	$sub_kaucione=0;
	$sub_kthim_kaucione=0;
	$sub_shpenzime=0;
	$sub_mbetje=0;
	$sub_total=0;
$qrt_shitesi = "select id, username from fat_admin order by username";
$rzt_shitesi = mysql_query($qrt_shitesi) or die('Ngecje te shitesat');
	while($rez = mysql_fetch_row($rzt_shitesi)){
		//echo "<br> $rez[1]";
		$shitje = 0;
		$shpenzim = 0;
		$kaucion = 0;
		$kaucion_kthe = 0;
		$total=0;
		$shitesi_id=$rez[0];
		
		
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
		$fat_id_deri = mysql_result(mysql_query("SELECT id FROM fat_faturat where admin=$shitesi_id and data_pag IS NOT NULL order by id DESC LIMIT 1"),0);
		$first_transfer=0;
	 }
	
	//exit("last transfer:  $last_transfer");
 	$query2 = "select vlera from fat_faturat where fat_faturat.admin=$shitesi_id and id>=$fat_id_prej and data_pag IS NOT NULL";
			//$result2 = mysql_query($query2) or die("gabime te 01 <br>$query2<br>" .  mysql_error());
			$result2 = mysql_query($query2) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature $shitesi_id");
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
	//exit("kaucion kthim id : $kaucion_id_kthim_deri");
	if (is_numeric($kaucion_id_kthim_deri)) {}
	else {	$kaucion_id_kthim_deri = $kaucion_id_kthim_prej+1;	 }
	
	$query_kthim_kaucion = "select kaucion_kthim, id from fat_pajisjet where fat_pajisjet.pranoi=$shitesi_id and id_kthim>=$kaucion_id_kthim_prej";
	$result2_kthim = mysql_query($query_kthim_kaucion) or die("<br>Gabime 01 <br>Shitesi nuk ka asnje fature");
	$result2_kthim_row = mysql_num_rows($result2_kthim);
	while ($rez2_k = mysql_fetch_row($result2_kthim)){
		$kaucion_kthe = $kaucion_kthe + $rez2_k[0];
		//echo "$rez2_k[1]";
	}

	
			
	$total = $shitje + $kaucion - $kaucion_kthe - $shpenzim + $mbetja;
	$field_total = round($total,0,PHP_ROUND_HALF_DOWN);
		
		
		if ($shitje != 0 || $kaucion !=0 || $kaucion_kthe !=0 || $shpenzim !=0 || $mbetja !=0 || $total !=0){
			
			$sub_shitje=$sub_shitje+$shitje;
			$sub_kaucione=$sub_kaucione+$kaucion;
			$sub_kthim_kaucione=$sub_kthim_kaucione+$kaucion_kthe;
			$sub_shpenzime=$sub_shpenzime+$shpenzim;
			$sub_mbetje=$sub_mbetje+$mbetja;
			$sub_total=$sub_total+$total;
		
		//if (0 == 0){
			$nr++;
			echo"<form name=transferet action=raportet.php?cont=transferet method=post>";
			$shitesi = mysql_result(mysql_query("SELECT username FROM fat_admin where id=$shitesi_id LIMIT 1"),0);
			echo "<tr class=rend align=center>";
			echo "<td class=raport>$nr";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=shitesi_id value=$shitesi_id >$shitesi</input>";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=fat_id_prej value=$fat_id_prej >$fat_id_prej</input>";
			echo "<td class=raport><input hidden readonly $shitje class=input_dis type=text name=fat_id_deri  value=$fat_id_deri >$fat_id_deri</input>";
			echo "<td class=raport>--";
			echo "<td class=raport><input hidden readonly class=input_dis type=text name=shitje value=$shitje >$shitje</input>";
			echo "<td class=raport><input hidden readonly $kaucion class=input_dis type=text name=kaucion  value=$kaucion ><b>$kaucion</b></input>";
			echo "<td class=raport><input hidden readonly $kaucion_kthe class=input_dis type=text name=kaucion_kthe  value=$kaucion_kthe ><b>$kaucion_kthe</b></input>";
			echo "<td class=raport onclick=\"window.open('rap_shpenzime.php?admin=$shitesi&id=$shitesi_id', 'Rap_i_shpenzimeve', 'top=80,left=220,width=720, height=480' )\" title=\"Lista e shpenzimeve.\" ><input hidden readonly $shpenzim class=input_dis type=text name=shpenzim  value=$shpenzim ><b>$shpenzim</b></input>";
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

			
			echo "<td class=raport><input class=input_shuma name=shuma_per_transfer value=$field_total type=number></input>";
			
			echo "<td class=raport>";
			echo "<td class=raport bgcolor=#1BC800><b>Open</b>";
			echo "<td class=raport>";
			echo "<input type=submit name=submit2 value='Transfero'>";
			//echo "<td class=raport>";
			
			
			echo"</form>";
		}
		
	}
	echo "<tr class=rend align=center>";
	echo "<td class=raport colspan=5><h3>Total";
	echo "<td class=raport><h3>$sub_shitje";
	echo "<td class=raport><h3>$sub_kaucione";
	echo "<td class=raport><h3>$sub_kthim_kaucione";
	echo "<td class=raport onclick=\"window.open('rap_shpenzime.php?admin=te gjitha&id=0', 'Rap_i_shpenzimeve', 'top=80,left=220,width=720, height=480' )\" title=\"Te gjitha shpenzimet.\" ><h3>$sub_shpenzime";
	echo "<td class=raport><h3>$sub_mbetje";
	echo "<td class=raport><h3>$sub_total";
	echo "<td colspan=4 align=center>";
	//echo "<td class=raport colspan=4>";
echo "</table>";
?>