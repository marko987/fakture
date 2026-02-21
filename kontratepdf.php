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
	$pdf->SetXY($x, $y+40);
	$pdf->SetFont('Arial', '' ,9);
	$text = "Comnet Sh.p.k - Ferizaj,\nMe tutje ne tekst: SHITESI, dhe \n$rez[10] $rez[11] \n".
			"Me tutje ne tekst: Bleresi, lidhin:";
	$pdf->MultiCell(50, 5, $text, '0');

	$pdf->SetXY($x+130, $y+40);
	$data = DateTime::createFromFormat("Y-m-d", $rez[2]);
	$text2= "Numri i kontrates: ____ /".$data->format("Y")." \nData e kontrates: ".data($rez[4]);
	$pdf -> MultiCell(50, 5, $text2, '0');

	$pdf->Ln();
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont('Arial', '' ,14);
	$pdf->Write(5, "                                      KONTRATE PER SHERBIME");
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Write(5, "                                                                     Neni 1 (Objekti i Kontrates)\n");
	$pdf->Write(5, "1.1  Objekt i kesaj kontrate eshte ofrimi i sherbimeve sipas kerkeses se blersit.\n\n");
	$pdf->Write(5, "                                                                  Neni 2 (Kohezgjatja e Kontrates)\n");
	$pdf->Write(5, "2.1 Kohezgjatja e kesaj kontrate eshte 1 (nje) vjeqare\ndhe fillon nga data ".data($rez[2]));
	$pdf->Ln();
	$pdf->Write(5, "                                                             Neni 3 (Qmimet dhe menyra e pageses)\n");
	$text = "3.1 Pagesa do te behet sipas marreveshjes me Bleresin,
			3.2 Shuma e pageses per pakon e zgjedhur nga klienti eshte: $rez[12] euro
			3.3 Pagesa do te behet ne te gatshme ose permes llogarise bankare:
			Teb Bank : 20-13-0000068104-07 \n";
	$pdf->Write(5, $text);
	$text = "                                                                Neni 4 (Nderprerja e Kontrates)
4.1 Palet rezervojne te drejten e nderprerjes se kesaj kontrate me lajmerim paraprak me shkrim, 30 dite me pare.
4.2 Palet mund ta nderpresin kete kontrate pa paralajmerim paraprak, ne rast te shkeljeve te ndonjerit prej kushteve te cekura ne kontrate.

					                                               Neni 5 (Ligji ne fuqi dhe zgjidhja e mosmarreveshjeve)
5.1 Kjo kontrate udhehiqet nga ligjet e aplikueshme ne Kosove. Per qeshtjet qe nuk jane parapare ne kete Kontrate, te aplikueshme jane dispozitat e Ligjit per marredheniet e detyrimeve, i aplikueshem ne Kosove.
5.2 Ne rast te mosmarreveshjeve qe lindin nga kjo kontrate, ato do te zgjidhen me bisedime mes paleve. Nese kjo nuk eshte e mundur, atehere kompetente eshte gjykata kompetente ne Ferizaj.

					                                                             Neni 6 (Dispozita permbyllese)
6.1 Kjo kontrate perben marreveshjen ne teresi ne mes te Paleve dhe zevendeson te gjitha marreveshjet e meparshme qofte gojore apo me shkrim rreth subjektit te kesaj kontrate.
6.2 Qfaredo ndryshimi apo plotesim i cilido nga kushteve te kesaj kontrate nuk do te behet pa pajtim paraprak me shkrim te Paleve. Ndryshimet behen me Anekse te kesaj kontrate.
6.3 Kjo Kontrate eshte perpiluar ne dy (2) kopje identike, nga nje per secilen Pale.
	
				                                                                  PALET KONTRAKTUESE\n\n";
	$pdf->Write(5, $text);
	$pdf->Write(5, "________________________                                                                                                   ________________________\n");
	$pdf->Write(5, "          ComNet Sh.p.k                                                                                                                                 Bleresi");
	$pdf->AddPage();
	
	/*
	* Faqja e dyte
	*/
	$pdf->SetFont('Arial', 'B' ,10);
	$pdf->Write(5, "Kontrate per huazim te pajisjeve\n\n");
	$pdf->Write(5, "Personi i autorizuar ne tekstin ne vijim ComNet:\n");
	$pdf->SetFont("Arial", "", 9);
	$pdf->Write(5, "    ComNet SH.P.K\n    NRF:600286350\n    Adresa: Ferizaj, Kosove\n\n");
	$pdf->SetFont('Arial', 'B' ,10);
	$pdf->Write(5,"Te dhenat e klientit:\n");
	$pdf->SetFont('Arial', '' ,9);
	$pdf->Write(5, "____________________________________________________________________________________________________\n");
	$pdf->Write(5, "Emri dhe mbiemri:
		_______________________
		Adresa
		_______________________
		Data: __________________\n");
	$text = "Produkti: Depozit-STB DVB-C:
			Nr.Serik: 
			____________________
			Vlera:______EUR";
	$pdf->SetXY(130, 60);
	$pdf->MultiCell(50,5, $text, '0');
	$pdf->Ln();
	$pdf->Write(5, "____________________________________________________________________________________________________\n");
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
Ne qfaredo rrethane nese i kerkohet, Klienti obligohet qe brenda 14 diteve te kthej paisjet ne gjendje te regullt pune ose ne rast te nderprerjes te shfrytezimit te sherbimeve te Ofruesit dhe COMNET ti ktheje ato brenda 24 oreve.

Neni 5
Pergjegjes per mirembajtjen e ketyre paisjeve eshte vetem COMNET dhe personat e autorizuar nga COMNET dhe qdo nderhyrje e paautorizuar, intervenim, demtim, djegie nga energjia elektrike, demtime fizike, humbje, vjedhje, do kompenzohet nga depozita e sigurise apo do te paguhet sipas qmimores.


Neni 6
Ne rast te refuzimit te kompenzimit per arsyet e cekura ne Neni 5, Artmotion dhe Comnet mund te ndjeke penalisht Klientin.


Neni 7
Klienti nuk ka te drejte tia jap paisjen paleve te treta ne shfrytezim, pa njoftim dhe aprovim paraprak nga Ofruesi.


Data: __________



____________________                                                                              ___________________________
COMNET                                                                                                       Klienti ";
$pdf->Write(5, $text);
	$pdf->Output();
	return;
?>