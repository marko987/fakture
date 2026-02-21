<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];

?>
<?php	 
	require('fpdf.php');
	$pdf = new FPDF();
	$pdf->SetMargins(15.0,15.0, 15.0);
	//$pdf->SetLineWidth(0);
	$pdf->AddPage('P', 'a4');
	include 'funksionet.php';
	$id = $_GET['id'];
    kyqu();
    $query = "select fat_kontratat.id, fat_kontratat.klienti, fat_kontratat.prej, fat_kontratat.deri, fat_kontratat.data_nenshkrimit, 
			fat_admin.username, fat_kontratat.pajisja, fat_kontratat.seriali, fat_kontratat.vazhdim, fat_kontratat.koment,  
			rm_users.firstname, rm_users.lastname, fat_kontratat.vlera, rm_users.address 
			from fat_kontratat 
			left join fat_admin on fat_kontratat.admin = fat_admin.id 
			left join rm_users on fat_kontratat.klienti = rm_users.username 
			where fat_kontratat.id=$id";
    $rezult = mysql_query($query) or die('gabime ne sql 1');
    $rez = mysql_fetch_row($rezult);
	$pdf->Image('images/comnetllogo.png',55,10,100,30);
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetXY($x, $y+10);
	$pdf->SetFont('Arial', '' ,9);
	$text = "";
	$pdf->MultiCell(50, 5, $text, '0');
	$pdf->Ln();
	
	$pdf->SetFont('Arial', '' ,14);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Write(5, "                                KONTRATE PER HUAZIM TE PAJISJEVE\n\n");
	
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetXY(170, 15);
	$pdf->SetFont('Arial', '' ,9);
	$data = DateTime::createFromFormat("Y-m-d", $rez[2]);
	$text2= "Nr.: $rez[0] / ".$data->format("Y")." \nData: ".data($rez[4]);
	$pdf -> MultiCell(50, 5, $text2, '0');
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial', 'B' ,10);
	$pdf->Ln();
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->Write(5, "Personi i autorizuar ne tekstin ne vijim ComNet:\n");
	$pdf->SetFont("Arial", "", 9);
	$pdf->Write(5, "    ComNet SH.P.K\n    NRF:600286350\n    Adresa: Ferizaj, Kosove\n\n");
	
	$pdf->SetFont("Arial", "B", 10);
	$pdf->SetXY($x+110, $y);
	$pdf->MultiCell(70, 5, "Te dhenat e klientit", '0');
	
	$pdf->SetXY($x+110, $y+5);
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Write(5, "Emri dhe mbiemri: ");
	$pdf->SetFont("Arial", "I", 9);
	$pdf->Write(5, $rez[10] ." ".$rez[11]);
	
	$pdf->SetXY($x+110, $y+10);
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Write(5, "Adresa: ");
	$pdf->SetFont("Arial", "I", 9);
	$pdf->Write(5, $rez[13]);
	$pdf->SetFont("Arial", "", 9);

	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial', "B", 10);
	$pdf->Write(5, "Pikat e marrveshjes\n");
	$pdf->SetFont('Arial', "", 9);
	$text="Neni 1
Klienti eshte pajtuar qe per nevojat e shfrytezimit te sherbimeve te ofruara nga ComNet te merr ne shfrytezim paisjet e cekura me larte ne gjendje te regullt pune dhe ne mirebesim.

Neni 2
Paisjet jane dhe mbesin prone e COMNET dhe Klienti i ka ne shfrytezim perderisa merr ose shfrytezon sherbimet e COMNET.

Neni 3
Ne qfaredo rrethane nese i kerkohet, Klienti obligohet qe brenda 14 diteve te kthej paisjet ne gjendje te regullt pune ose ne rast te nderprerjes te shfrytezimit te sherbimeve te Ofruesit ti ktheje ato brenda 24 oreve.

Neni 4
Pergjegjes per mirembajtjen e ketyre paisjeve eshte vetem COMNET dhe personat e autorizuar nga COMNET dhe qdo nderhyrje e paautorizuar, intervenim, demtim, djegie nga energjia elektrike, demtime fizike, humbje, vjedhje, do kompenzohet nga depozita e sigurise apo do te paguhet sipas qmimores.

Neni 5
Ne rast te refuzimit te kompenzimit per arsyet e cekura ne Neni 4, Artmotion dhe ComNet mund te ndjeke penalisht Klientin.

Neni 6
Klienti nuk ka te drejte tia jap paisjen paleve te treta ne shfrytezim, pa njoftim dhe aprovim paraprak nga Ofruesi.

Kjo kontrate vlen prej ".data($rez[2])." deri me ".data($rez[3])." dhe eshte neshkruar me ".data($rez[4]).".";
	$pdf->Write(5, $text);
	$pdf->Ln();
	
	$qry_pajisjet = "select emri, seriali, kaucion from fat_pajisjet where kontrata=$id";
	$rez_pajisjet = mysql_query($qry_pajisjet) or die('ngecje te pajisjet');
	qkyqu();
	$pdf->Ln();
	$pdf->Write(5, "Pajisjet ne shfrytezim:\n");
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetXY($x, $y);
	$pdf->SetFont('Arial', 'B' ,9);
	$pdf->MultiCell(50, 5, "Emri Pajisjes", '1');
	$pdf->SetXY($x+50, $y);
	$pdf->MultiCell(40, 5, " Shifra ", '1');
	$pdf->SetXY($x+90, $y);
	$pdf->MultiCell(30, 5, " Kaucion ", '1');
	$pdf->SetFont('Arial', '' ,9);
	$total = 0;
	while($p = mysql_fetch_row($rez_pajisjet)){
		$y += 5;
		$pdf->SetXY($x, $y);
		$pdf->MultiCell(50, 5, $p[0], '1');
		$pdf->SetXY($x+50, $y);
		$pdf->MultiCell(40, 5, $p[1], '1');
		$pdf->SetXY($x+90, $y);
		if(strlen($p[2]) < 1)
			$p[2] = "0.00";
		$total += $p[2];
		$pdf->MultiCell(30, 5, $p[2]. " eur", '1');
	}
	$pdf->SetFont('Arial', 'B' ,9);
	$y += 5;
	$pdf->SetXY($x, $y);
	$pdf->MultiCell(50, 5, '', '1');
	$pdf->SetXY($x+50, $y);
	$pdf->MultiCell(40, 5, "Total:", '1');
	$pdf->SetXY($x+90, $y);
	$pdf->MultiCell(30, 5, number_format($total, 2). " eur", '1');
	$pdf->SetFont('Arial', '' ,9);
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$text2 =
"____________________                                                                                    ___________________________
COMNET                                                                                                             Klienti ";
$pdf->Write(5, $text2);
	$pdf->Ln();
	$pdf->SetFont('Arial', "", 7);
	$pdf->Output();
	return;
?>