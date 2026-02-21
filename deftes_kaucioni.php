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
    $query = "select fat_pajisjet.id, fat_pajisjet.username, fat_pajisjet.admin, date(fat_pajisjet.data_kthimit),
			 fat_pajisjet.kaucion_kthim, fat_pajisjet.emri, fat_pajisjet.seriali, rm_users.firstname, rm_users.lastname, 
			 rm_users.company, rm_users.mobile, rm_users.address, 
			 fat_admin.emri, fat_admin.mbiemri
			 from fat_pajisjet
			 left join rm_users on fat_pajisjet.username = rm_users.username
			 left join fat_admin on fat_pajisjet.pranoi = fat_admin.id
             where fat_pajisjet.id=$id";
    $rezult = mysql_query($query) or die('gabime ne sql '.mysql_error());
    $rez = mysql_fetch_row($rezult);
	qkyqu();
	
	$pdf->Image('images/comnetllogo2.png',15,10,50,15);
	$pdf->SetFont('Arial','B',15);
	$pdf->Cell(60, 7, '', 0);
    $pdf->Cell(90, 7, 'Deftese Per Kthim Te Pajisjes', 0);
	$text="Nr. rend. $rez[0]";
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Cell(40, 7, $text, 0);
	$pdf->Ln();
	$pdf->Ln();
	
	$klienti = "Klienti: $rez[7] $rez[8] \n".
			   "Adresa: $rez[11] \n".
			   "Mobil: $rez[10] \n".
			   "Kompania: $rez[9] \n";
			   
	$pdf->SetFont('Arial', '' ,9);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->MultiCell(50, 5, $klienti, 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	$pdf->SetFont('Arial','',11);	
	//$titujt = array('Pajisja', 'Seriali','Data Kthimit', 'Vlera e Kthyer');
    $pdf->Cell(40,7,'Pajisja qe u kthye',1);
	$pdf->Cell(40,7,'Seriali',1);
	$pdf->Cell(40,7,'Data Kthimit',1);
	$pdf->Cell(50,7,'Vlera qe i kthehet klientit',1);
	$pdf->Ln();
	$pdf->SetFont('Courier','',10);	
	$rez[3] = data($rez[3]);
	$pdf->Cell(40, 7, $rez[5], 1);
	$pdf->Cell(40, 7, $rez[6], 1);
	$pdf->Cell(40, 7, $rez[3], 1);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->Cell(50, 7, $rez[4]. " EURO", 1);
	$pdf->SetXY($x+100, $y);
	//$pdf->Cell(30, 7, $rez[7], 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	// Pjesa e fundit
	$pdf->SetFont('Arial','B',11);
	$pdf->Cell(40,7,'Pagoi:',0);
	$pdf->Cell(100,7,'',0);
	$pdf->Cell(40,7,'Pranoi:',0);
	$pdf->Ln();
	$pdf->SetFont('Arial','I',11);
	$pdf->Cell(40,7,$rez[12].' '.$rez[13],0);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->Line($x-40, $y+7, $x, $y+7);
		
	$pdf->Cell(100,7,'',0);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
		
	$pdf->Line($x, $y+7, $x+40, $y+7);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial','I',9);
	$pdf->Cell(180,6,'                   Verejtje: Ne rast reklamimi lutem na kontaktoni ne numrat e telefonit 044 120 445 dhe 045 684 558',1);
	
	$pdf->Output();
	return;
?>