<?php

/*
Daten nga vvvv-mm-dd 
e kthen ne dd.mm.vvvv
per me e prezentu si date shqipe
*/
function data($diqka){
	if(strlen(trim($diqka))>3){
		$r = explode("-", $diqka);
		$a = "$r[2].$r[1].$r[0]";
        return $a;
	}
    else
        return null;
}

/*
Daten nga dd.mm.vvvv 
e kthen ne vvvv-mm-dd
per me e rujt ne database
*/
function todate($diqka){
	if(strlen(trim($diqka))>3){
	    $r = explode(".", $diqka);
    	$a = "$r[2]-$r[1]-$r[0]";
    	return $a;
    }
    else
    	return null;
}

function kyqu(){
    mysql_connect('localhost', 'radius', 'radius123') or die ('probleme me server');
    mysql_select_db('radius') or die ('probleme me databaze');
}

function qkyqu() {
    mysql_close();
}

function begin(){
	@mysql_query("BEGIN");
}

function commit(){
	@mysql_query("COMMIT");
}

function rollback(){
	@mysql_query("ROLLBACK");
}

function dita($a){
	switch($a){
		case "Monday":
			return "E hene";
			break;
		case "Tuesday":
			return "E marte";
			break;
		case "Wednesday":
			return "E merkure";
			break;
		case "Thursday":
			return "E enjte";
			break;
		case "Friday":
			return "E premte";
			break;
		case "Saturday":
			return "E shtune";
			break;
		case "Sunday":
			return "E diele";
			break;
	}
}
function pastro($a){
	$error = "";
	$paster = "";
	$x = strlen($a);
	for($i=0; $i < $x; $i++){
		$b = substr($a, $i, 1);
		if($b ==";" || $b == "-" || $b==")" || $b=="(" || $b=="\"" || $b=="'" || $b=="%")
			$error .= " nuk pranohet '$b',";
		else
			$paster .= $b;
	}
	if(strlen($error)>0){
		echo "Error: ". $error;
	}
	else
		return $paster;
	}
?>