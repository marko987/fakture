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
			rm_users.firstname, rm_users.lastname, fat_kontratat.vlera 
			from fat_kontratat 
			left join fat_admin on fat_kontratat.admin = fat_admin.id 
			left join rm_users on fat_kontratat.klienti = rm_users.username 
			where fat_kontratat.id=$id";
    $rezult = mysql_query($query) or die('gabime ne sql 1');
    $rez = mysql_fetch_row($rezult);
	qkyqu();
	
	$pdf->Image('images/netgames2.png',55,10,100,30);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();

	$x = $pdf->GetX();
	$y = $pdf->GetY();
	$pdf->SetXY($x, $y+40);
	$pdf->SetFont('Arial', '' ,9);
	$text = "COMNET-A SH.P.K, jedinica Net&Games - Parteš,\nu daljem tekstu: PROVAJDER, i \n$rez[10] $rez[11] \n".
			"U daljem tekstu: KORISNIK:";
	$pdf->MultiCell(50, 5, $text, '0');

	$pdf->SetXY($x+130, $y+40);
	$data = DateTime::createFromFormat("Y-m-d", $rez[2]);
	$text2= "Broj ugovora: $rez[0] / ".$data->format("Y")." \Datum ugovora: ".data($rez[4]);
	$pdf -> MultiCell(50, 5, $text2, '0');

	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial', '' ,14);
	$pdf->Write(5, "                              UGOVOR O PRUŽANJU INTERNET USLUGA");
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Write(5, "                                                                     Clan 1 (Predmet ugovora)\n");
	$pdf->Write(5, "1.1  Predmet ovog ugovora je pružanje usluge na zahtev korisnika.\n\n");
	$pdf->Write(5, "                                                                     Clan 2 (Trajanje ugovora)\n");
	$pdf->Write(5, "2.1 Trajanje ovog ugovora je dvanaest (12)meseci, pocevši od ".data($rez[2]));
	$pdf->Ln();
	$pdf->Write(5, "                                                                     Clan 3 (Cena i nacin placanja)\n");
	$text = "3.1 Placanje ce se izvršiti u dogovoru sa korisnikom,
			3.2 Iznos uplate za izabrani paket kod korisnika je: $rez[12] euro
			3.3 Placanje ce se vršiti u gotovini ili preko bankovnog racuna:
			IME BANKE : RACUN \n";
	$pdf->Write(5, $text);
	$text = "                                                                            Clan 4 (Raskid Ugovora)
4.1 Svaka ugovorna strana može raskinuti ovaj Ugovor, a o raskidu mora pismeno obavestiti drugu ugovornu stranu najkasnije u roku od 15 dana pre nameravanog dana raskida.


					                                                     Clan 5 (Važeci zakon i rešavanje sporova)
5.1 Ovaj ugovor je regulisan važecim zakonom na Kosovu. 
5.2 Ugovorene strane su saglasne da sve eventualne sporove po ovom Ugovoru rešavaju sporazumno, a ukoliko to nije moguce, spor rešava nadležan sud u Gnjilanu.

					                                                             Clan 6 (Završne odredbe)
6.1 PROVAJDER ne odgovara za štetu koju KORISNIK pretrpi usled dejstva više sile (poplava, požar, strujni udar, vremenska nepogoda I dr.) ili drugih uzroka koji su van kontrole PROVAJDERA.
6.2 PROVAJDER I KORISNIK su dužni da se u izvršavanju medusobnih prava I obaveza, koja proizilaze iz medusobnih odnosa, u svemu pridržavaju usvojenih propisa i zakona u ovoj oblasti.
U slucaju promene zakona PROVAJDER zadržava pravo da, u skladu sa izmenjenim uslovima poslovanja, vrši izmene i dopune uslova ovog Ugovora, o cemu ce na odgovarajuci nacin obavestiti KORISNIKA.
6.3 Ovaj Ugovor je sacinjen u 2 (slovima: dva) istovetna primerka, od kojih svaka ugovorna strana zadržava 1 (slovima: jedan) primerak.

	
				                                                                  MP\n\n";
	$pdf->Write(5, $text);
	$pdf->Write(5, "________________________                                                                                                   ________________________\n");
	$pdf->Write(5, "          Net&Games                                                                                                                                 Korisnik");
	
	$pdf->Output();
	return;
?>