<?php


    mysql_connect('localhost', 'radius', 'radius123') or die ('probleme me server');
    mysql_select_db('radius') or die ('probleme me databaze');
	
	
	

	$qry_user = "select maccm, username, datediff(date(expiration), date(now())), enableuser from rm_users where srvid='46'";
	$rez_user = mysql_query($qry_user) or die("<p>Ngecje te stream</p> ".mysql_error());
			while($user = mysql_fetch_row($rez_user)){
				
				
			
			if($user[3]==0){
			
			
			mysql_connect('172.27.0.100', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server te Portalit kontakto agon.dr@comnet-ks.com');
			mysql_select_db('stalker_db') or die ('probleme me databaze te Portalit');

			$qry1 = "update users set status='1' where mac='$user[0]'";
			mysql_query($qry1) or die("<p>Nuk iu vazhdua data ne Portal!. lajmro: agon.dr@comnet-ks.com</a>.".mysql_error());
			
			echo"$user[0]   =  $user[1]  <b>disabled</b><br>  ";
			
			
			}
			
			elseif($user[3]==1 && $user[2] <= 0){


			mysql_connect('172.27.0.100', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server te Portalit kontakto agon.dr@comnet-ks.com');
			mysql_select_db('stalker_db') or die ('probleme me databaze te Portalit');

			$qry1 = "update users set status='1' where mac='$user[0]'";
			mysql_query($qry1) or die("<p>Nuk iu vazhdua data ne Portal!. lajmro: agon.dr@comnet-ks.com</a>.".mysql_error());
			echo"$user[0]   =  $user[1]  <b>Expired</b><br>  ";
			
			}
			

			
			
			
}
						
?>