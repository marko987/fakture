<?php
	mysql_connect('10.2.2.200', 'iptv', '0012mysqlC0mn3t') or die ('probleme me server');
    mysql_select_db('radius') or die ('probleme me databaze');

function elire2($ip_pool){
	//gjejm rangun e ip-ve te ippool ne radius
	$qry_pool = "select fromip, toip from rm_ippools where id=$ip_pool";
	$rez_pool = mysql_query($qry_pool) or die('ngecje te poolat '.mysql_error());
	$pool = mysql_fetch_row($rez_pool);

	//Gjejme te gjitha ip-jat dhe i 
	// fusim ne nje arreje
	$qry_ip = "select staticipcm from rm_users where acctype=6 and staticipcm is not null";
	$rez_ip = mysql_query($qry_ip) or die ('Ngecje te ip cm');
	$ips   = array();
	$nr_ip = 0;
	while($ipcm = mysql_fetch_row($rez_ip))
	{
		$ips[$nr_ip] = $ipcm[0];
		$nr_ip++;
	}
	
	$rangu = ip_range2($pool[0], $pool[1]);
	$count_busy = count($ips);

	for($i=0; $i < count($rangu); $i++){
		if(!eshte_ne2($rangu[$i], $ips))
			return $rangu[$i];
		//else
			//return $rangu[$i];
	}
}

function ip_range2($from, $to) {
	$start = ip2long($from);
	$end = ip2long($to);
	$range = range($start, $end);
	return array_map('long2ip', $range);
}

function eshte_ne2($ip, $array)
{
	$eshte = false;
	$count = count($array);
	for($e = 0; $e < $count; $e++)
	{
		if($ip == $array[$e])
		{
			$eshte = true;
			return $eshte;
		}
		else
			$eshte = false;
	}
	return $eshte;
}
?>