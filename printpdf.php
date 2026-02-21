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
    
    $query = "select fat_faturat.id, fat_faturat.username, fat_faturat.admin, date(fat_faturat.prej), date(fat_faturat.deri), date(fat_faturat.data_pag),
			 fat_faturat.pershkrimi, fat_faturat.vlera, fat_faturat.borgjimbetur, fat_faturat.paketa, rm_users.firstname, rm_users.lastname, 
			 rm_users.company, rm_users.mobile, rm_users.address, rm_users.staticipcpe, rm_users.taxid, rm_services.srvname,
			 fat_admin.emri, fat_admin.mbiemri
			 from fat_faturat
			 left join rm_users on fat_faturat.username = rm_users.username
			 left join rm_services on fat_faturat.paketa = rm_services.srvid
			 left join fat_admin on fat_faturat.admin = fat_admin.id
             where fat_faturat.id=$id";
    $rezult = mysql_query($query) or die('gabime ne sql');
    $rez = mysql_fetch_row($rezult);
	qkyqu();
	
	$pdf->Image('images/comnetllogo2.png',15,10,50,15);
	$pdf->SetFont('Arial','B',15);
	$pdf->Cell(70, 7, '', 0);
    $pdf->Cell(70, 7, 'Racun za internet', 0);
	//$text="Nr. rend. $rez[0]";
	$pdf->SetFont('Arial', '' ,9);
	//$pdf->Cell(40, 7, $text, 0);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	$klienti = "Korisnik: $rez[10] $rez[11] \n".
			   "Adresa: $rez[14] \n".
			   "Telefon: $rez[13] \n".
			   "Preduzece: $rez[12] \n".
			   "TVSH: $rez[16]";
			   
	$pako = "Usluga: $rez[17] \n";
			//"IP: $rez[15]";
	$pdf->SetFont('Arial', '' ,9);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->MultiCell(50, 5, $klienti, 1);
	$pdf->SetXY($x+140, $y);
	$pdf->MultiCell(40, 5, $pako, 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
		
	$pdf->SetFont('Arial','',11);	
	$titujt = array('Od', 'Do','Opis', 'Iznos');
    $pdf->Cell(25,7,'Od',1);
	$pdf->Cell(25,7,'Do',1);
	$pdf->Cell(100,7,'Opis',1);
	$pdf->Cell(30,7,'Iznos',1);
	$pdf->Ln();
	
	$pdf->SetFont('Courier','',10);	
	$rez[3] = data($rez[3]);
	$rez[4] = data($rez[4]);
	$pdf->Cell(25, 7, $rez[3], 1);
	$pdf->Cell(25, 7, $rez[4], 1);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->MultiCell(100, 7, $rez[6], 1); // uplata za internet
	$pdf->SetXY($x+100, $y);
	$pdf->Cell(30, 7, $rez[7], 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	// Pjesa e fundit
	$pdf->SetFont('Arial','B',11);
	$pdf->Cell(40,7,'Racun izdao:',0);
	$pdf->Cell(100,7,'',0);
	$pdf->Cell(40,7,'Racun primio:',0);
	$pdf->Ln();
	$pdf->Cell(40,7,'________________________',0);
	$pdf->Cell(100,7,'',0);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetFont('Arial','I',11);
	$pdf->Cell(40,7,$rez[18].' '.$rez[19],0);
	$pdf->Line($x, $y+7, $x+40, $y+7);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial','I',9);
	$pdf->Cell(180, 6, '                                                  Obavestenje: Sve informacije mozete dobiti na broj 045/534-706', 1);
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Cell(180, 2, '- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -' .
			' - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -', 0);

	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$x = 147;
	$pdf->Image('images/comnetllogo2.png',15,$x,50,15);
	$pdf->SetFont('Arial','B',15);
	$pdf->Cell(70, 7, '', 0);
    $pdf->Cell(70, 7, 'Racun za internet', 0);
	//$text="Nr. rend. $rez[0]";
	$pdf->SetFont('Arial', '' ,9);
	//$pdf->Cell(40, 7, $text, 0);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	$klienti = "Korisnik: $rez[10] $rez[11] \n".
			   "Adresa: $rez[14] \n".
			   "Telefon: $rez[13] \n".
			   "Preduzece: $rez[12] \n".
			   "TVSH: $rez[16]";
			   
	$pako = "Pako: $rez[17] \n";
			//"IP: $rez[15]";
	$pdf->SetFont('Arial', '' ,9);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->MultiCell(50, 5, $klienti, 1);
	$pdf->SetXY($x+140, $y);
	$pdf->MultiCell(40, 5, $pako, 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
		
	$pdf->SetFont('Arial','',11);	
	$titujt = array('Od', 'Do','Opis', 'Iznos');
    $pdf->Cell(25,7,'Od',1);
	$pdf->Cell(25,7,'Do',1);
	$pdf->Cell(100,7,'Opis',1);
	$pdf->Cell(30,7,'Iznos',1);
	$pdf->Ln();
	$pdf->SetFont('Courier','',10);	
	
	$pdf->Cell(25, 7, $rez[3], 1);
	$pdf->Cell(25, 7, $rez[4], 1);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->MultiCell(100, 7, $rez[6], 1); // uplata za internet
	$pdf->SetXY($x+100, $y);
	$pdf->Cell(30, 7, $rez[7], 1);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	
	// Pjesa e fundit
	$pdf->SetFont('Arial','B',11);
	$pdf->Cell(40,7,'Racun izdao:',0);
	$pdf->Cell(100,7,'',0);
	$pdf->Cell(40,7,'Racun primio:',0);
	$pdf->Ln();
	$pdf->Cell(40,7,'________________________',0);
	$pdf->Cell(100,7,'',0);
	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetFont('Arial','I',11);
	$pdf->Cell(40,7,$rez[18].' '.$rez[19],0);
	$pdf->Line($x, $y+7, $x+40, $y+7);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial','I',9);
	$pdf->Cell(180, 6, '                                                  Obavestenje: Sve informacije mozete dobiti na broj 045/534-706', 1);
	
	$pdf->Ln();
	$pdf->Ln();

	$pdf->Output();
	return;
?>