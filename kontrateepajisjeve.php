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
	$pdf->Write(5, "                                UGOVOR O IZNAJMLJIVANJU OPREME\n\n");
	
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
	$pdf->Write(5, "Ovlasceno lice u daljem tekstu COMNET-A SH.P.K. 
	jedinica Net&Games Partes:\n");
	$pdf->SetFont("Arial", "", 9);
	$pdf->Write(5, "    COMNET-A SH.P.K\n    FISKALNI BROJ:600867537\n    Adresa: Partes, Kosovo\n\n");
	
	$pdf->SetFont("Arial", "B", 10);
	$pdf->SetXY($x+110, $y);
	$pdf->MultiCell(70, 5, "Podaci o klientu", '0');
	
	$pdf->SetXY($x+110, $y+5);
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Write(5, "Ime i prezime: ");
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
	$pdf->Write(5, "TACKE SPORAZUMA:");
	$pdf->SetFont('Arial', "", 9);
	
	$text="Tacka 1
Klient se slaze da ce za potrebe usluge koriscenja koje pruza COMNET-A SH.P.K. jedinica Net&Games Partes navedena oprema biti ispravna.

Tacka 2
Oprema je i ostaje u vlasnistvu COMNET-A SH.P.K. jedinica Net&Games Partes i klijent je koristi do koristi usluge COMNET-A SH.P.K. jedinica Net&Games Partes.

Tacka 3
U bilo kom slucaju ako PROVAJDER to zatrazi, klient je duzan da opremu vrati u roku do 14 dana u ispravnom stanju ili u slucaju prekida koriscenja usluge COMNET-A SH.P.K. jedinica Net&Games Partes klinet je duzan da opremu vrati u roku od 24h.

Neni 4
Pergjegjes per mirembajtjen e ketyre paisjeve eshte vetem COMNET dhe personat e autorizuar nga COMNET dhe qdo nderhyrje e paautorizuar, intervenim, demtim, djegie nga energjia elektrike, demtime fizike, humbje, vjedhje, do kompenzohet nga depozita e sigurise apo do te paguhet sipas qmimores.

Neni 5
Ne rast te refuzimit te kompenzimit per arsyet e cekura ne Neni 4, COMNET mund te ndjeke penalisht Klientin.

Neni 6
Klienti nuk ka te drejte tia jap paisjen paleve te treta ne shfrytezim, pa njoftim dhe aprovim paraprak nga Ofruesi.

Neni 7
Verejtje: Pagesa e aktivizimit nuk kthehet.

Kjo kontrate vlen prej ".data($rez[2])." deri me ".data($rez[3])." dhe eshte neshkruar me ".data($rez[4]).".";
	$pdf->Write(5, $text);
	//$pdf->Ln();
	
	$qry_pajisjet = "select emri, seriali, me_kaucion, Kaucion, me_aktivizim, aktivizim_vlera from fat_pajisjet where kontrata=$id";
	$rez_pajisjet = mysql_query($qry_pajisjet) or die('ngecje te pajisjet '.mysql_error());
	qkyqu();
	$pdf->Ln();
	$pdf->Write(5, "Pajisjet ne shfrytezim:\n");
	$x = $pdf->GetX();
	$z = $x;
	$y = $pdf->GetY();
	$pdf->SetXY($x, $y);

	$pdf->SetFont('Arial', 'B' ,9);
	$pdf->MultiCell(40, 5, "Emri Pajisjes", '1');
	$x += 40;
	$pdf->SetXY($x, $y);
	$pdf->MultiCell(30, 5, " Shifra ", '1');
	$x += 30;
	$pdf->SetXY($x, $y);
	$pdf->MultiCell(30, 5, " Aktivizm ", '1');
	$x += 30;
	$pdf->SetXY($x, $y);
	$pdf->MultiCell(30, 5, " Kaucion ", '1');

	$pdf->SetFont('Arial', '' ,9);
	$totala = 0;
	$totalc = 0;
	while($p = mysql_fetch_row($rez_pajisjet)){
		$x = $z;
		$y += 5;
		$pdf->SetXY($x, $y);
		$pdf->MultiCell(40, 5, $p[0], '1');
		$x += 40;
		$pdf->SetXY($x, $y);
		$pdf->MultiCell(30, 5, $p[1], '1');
		$x += 30;
		$pdf->SetXY($x, $y);
		if($p[4]==0){
			$p[4]=' / ';
			$p[5]=' / ';
		}
		else{
			$p[4]=$p[5];
			$totala += $p[5];
		}
		$pdf->MultiCell(30, 5, $p[4], '1');
		$x += 30;
		$pdf->SetXY($x, $y);
		if($p[2]==0)
			$p[3] = ' / ';
		else{
			$p[2] = $p[3];
			$totalc += $p[3];
		}
		$pdf->MultiCell(30, 5, $p[3], '1');	
	}
	$pdf->SetFont('Arial', 'B' ,9);
	$y += 5;
	$x = $z;
	$pdf->SetXY($x, $y);
	$pdf->MultiCell(60, 5, '', '0');
	$pdf->SetXY($x+40, $y);
	$pdf->MultiCell(30, 5, "Totalet:", '1');
	$pdf->SetXY($x+70, $y);
	$pdf->MultiCell(30, 5, number_format($totala, 2). " eur", '1');
	$pdf->SetXY($x+100, $y);
	$pdf->MultiCell(30, 5, number_format($totalc, 2). " eur", '1');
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