<head> <link rel="stylesheet" type="text/css" href="stili.css"> <script language="JavaScript" src=js_logoff.js></script> </head> <div 
style="background-color:#00FFFF; overflow-y:scroll; overflow-x:hidden;"> <table border=1 class=raport>
	<tr>
	<tr>
		<th width='18'>Username</th>
		<th><b>Emri & Mbiemri</b></th>
		<th>Adresa </th>
		<th>CM MAC</th>
		<th>Data e Skadimit</th>
		<th>Skad.</th>
	</tr>
	<?php
	include 'funksionet.php';
	kyqu();
			
		  $qry_listaa = "select username, firstname, lastname, address, maccm, date(expiration), enableuser, acctype, 
datediff(date(rm_users.expiration), date(now()))
					from rm_users
					where enableuser = 1 and acctype = 6 order by username";
		  $rez_listaa = mysql_query($qry_listaa) or die("<p>Ngecje te listaa</p> ".mysql_error());
		  while($listaa = mysql_fetch_row($rez_listaa)){
		
		  echo "<tr class=rend height=27>";
		
			
		  if($listaa[8]<=1)
		  {
			echo "<td class=raport width=180 bgcolor=yellow background=image/raport_bg.jpg><b>".$listaa[0];
			echo "</td>";
		  }
		  else
		  {
			echo "<td class=raport width=180 background=image/raport_bg.jpg><b>".$listaa[0];
			echo "</td>";
		  }
			
			//Firstname & Lastname
			echo "<td class=raport width=220 background=image/raport_bg.jpg><b>".$listaa[1]. " &nbsp;" .$listaa[2] ;
			echo "</td>";
			
			//Adressa
			echo "<td width=220 class=raport background=image/raport_bg.jpg><b>".$listaa[3];
			echo "</td>";
			
			//CM-MAC
			echo "<td class=raport width=220 align=center background=image/raport_bg.jpg><b>".$listaa[4];
			echo "</td>";
			
			//Data e skadimit
			echo "<td class=raport width=150 align=center background=image/raport_bg.jpg><b>".$listaa[5];
			echo "</td>";
		
			//expiration
			echo "<td class=raport width=150 align=center background=image/raport_bg.jpg><b>".$listaa[8];
			echo "</td>";
		
			
		  }
	qkyqu();
	?> </table> </div> </div>
