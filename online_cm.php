
<?php
	include 'funksionet.php';
	kyqu();
	$qry_onlinecm = "insert into fat_onlinecm(koha, username, `on`)
				select now(), rm_users.username , !isnull(rm_onlinecm.username)
				from rm_users left join rm_onlinecm
				on rm_users.username = rm_onlinecm.username
				where rm_users.enableuser=1
				and rm_users.acctype = 6";
	mysql_query($qry_onlinecm);
	
	$time = time();
	$ora = date("H", $time);
	if($ora="3" || $ora = "03"){
		$qry_delete = "delete from fat_onlinecm where date(koha) < date(DATE_ADD(now(), INTERVAL -21 DAY))";
		mysql_query($qry_delete);
		
		$qry_opt = "optimize table fat_onlinecm";
		mysql_query($qry_opt);
	}
	qkyqu()		
?>