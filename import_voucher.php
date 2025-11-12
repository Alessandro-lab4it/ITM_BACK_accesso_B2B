<?php
//require_once('include/parametri_eti.inc.php');

$db_hostname = "mysql.eurotoursitalia.it";
$db_username = "serverinsert";
$db_password = "39d|jR(2ls0A=2nV#bRfPl4";
$db_database = "gestione_offerte";


//Seul server
$db_hostname = "localhost";
$db_username = "dbeurotours";
$db_password = "30+ejn(Q0dK=MsF2GsIl[zn";
$db_database = "gestione_offerte";

set_time_limit (60000);


try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);    
} catch (PDOException $e) {
    die;
}

/*$elenco_voucher="3RKSAVRW45
3U54WE64E7
39K9H72RWG
";



$elenco=explode("\n",$elenco_voucher);
foreach($elenco as $index=>$elem){*/

function crypto_rand_secure($min, $max)
{
    $range = $max - $min;
    if ($range < 1) return $min; // not so random...
    $log = ceil(log($range, 2));
    $bytes = (int) ($log / 8) + 1; // length in bytes
    $bits = (int) $log + 1; // length in bits
    $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
    do {
        $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
        $rnd = $rnd & $filter; // discard irrelevant bits
    } while ($rnd > $range);
    return $min + $rnd;
}

function getRandomString($length)
{
    $token = "";
    $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";    
    $codeAlphabet.= "0123456789";
    $max = strlen($codeAlphabet); // edited

    for ($i=0; $i < $length; $i++) {
        $token .= $codeAlphabet[crypto_rand_secure(0, $max-1)];
    }

    return $token;
}

for($i=1;$i<=200010;$i++){
        

        
		

        do {
            $randomString=getRandomString(6);
            $elem="BT50".$randomString."ALL26";
            $stmtCheck = $db->prepare("SELECT * FROM codici_promozionali_cliente WHERE codice_promozionale=?");
            $res = $stmtCheck->execute(array($elem));
            
            
            $rows= $stmtCheck->fetchAll();
            
            if (count($rows) == 0) break;
        } while (1);

        echo $i.").".$elem."\n";
        
        

        $id_codice_promozionale = "";
        $id_portale_prenotazione = "";
        $id_produttore = 0;
        $id_offerta = 0;
        $id_macrotema = 0;
        $id_selezione = 0;
        $id_evento = 0;
        $id_trasporto = 0;
        $check_trasporto = 1;
        $valido = "s";
        $data_utilizzo = NULL;
        $data_validita_dal = "2024-08-01";
        $data_validita_al = "2026-10-31";
        $travel_date_from = NULL;
        $travel_date_to = NULL;
        $days_before_booking = "";
        $orario_attivo_dal = "";
        $orario_attivo_al = "";
        $list_days = [1, 2, 3, 4, 5, 6, 7];
        $id_cliente = 38;
        $codice_promozionale = trim($elem);
        $codice_promozionale_suffisso = "BT50ALL26";
        $codice_promozionale_progr_suffisso = $i;
        $codice_tessera = "";
        $nome = "";
        $cognome = "";
        $usato = "n";
        $email = "";
        $descrizione_codice_promozionale = "bTRAVEL Scadenza 31-12-2026";
        $tipo_codice = "value";
        $modalita_riscossione = "1"; //1 per csocnto 2 per incasso (servizioviaggi)
        $codice_gestionale = "";    //W per esselunga
        $valore = 50;
        $valore_minimo_carrello = 250;
        $unico = 's';
        $book_ref = "";

        $usabile_carrello_etkb = 's';
        $usabile_carrello_eti = 's';
        $usabile_portale_traghetti = 'n';
        $portale_traghetti_compagnie = '0,1,2,3,4,5';
        $voucher_moby = 'n';
        $voucher_tirrenia = 'n';
        $invio_voucher_fornitore = 'n';

        $invio_voucher_fornitore = 'n';
        $data_invio_fornitore = NULL;
        $elenco_temi="";
        $staff="n";

        
        
        
        


        $stmtInsert = $db->prepare("insert into codici_promozionali_cliente
        (data_caricamento_record,
        utente_caricamento_record,
        utente_modifica_record,
        id_cliente,
        id_portale_prenotazione,
        id_produttore,
        id_offerta,
        id_macrotema,
        id_selezione,
        id_evento,
        id_trasporto,
        check_trasporto,
        codice_promozionale,
        codice_promozionale_suffisso,
        codice_promozionale_progr_suffisso,
        codice_tessera,
        nome,
        cognome,
        usato,
        data_utilizzo,
        data_validita_dal,
        data_validita_al,
        travel_date_from,
        travel_date_to,
        days_before_booking,
        orario_attivo_dal,
        orario_attivo_al,
        list_days,
        valido,
        email,
        descrizione_codice_promozionale,
        tipo_codice,
        valore,
        valore_minimo_carrello,
        unico,
        book_ref,
        usabile_carrello_etkb,
        usabile_carrello_eti,
        usabile_portale_traghetti,
        voucher_moby,
        voucher_tirrenia,
        portale_traghetti_compagnie,
        modalita_riscossione,
        codice_gestionale,
        invio_voucher_fornitore,
        data_invio_fornitore,
        staff,
        elenco_temi
        ) values
        (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $res = $stmtInsert->execute(array(
	        
                date("Y-m-d H:i:s"),
                "SYSTEM",
                "SYSTEM",
                $id_cliente,
                $id_portale_prenotazione,
                $id_produttore,
                $id_offerta,
                $id_macrotema,
                $id_selezione,
                $id_evento,
                $id_trasporto,
                $check_trasporto,
                $codice_promozionale,
                $codice_promozionale_suffisso,
                $codice_promozionale_progr_suffisso,
                $codice_tessera,
                $nome,
                $cognome,
                $usato,
                $data_utilizzo,
                $data_validita_dal,
                $data_validita_al,
                $travel_date_from,
                $travel_date_to,                
                
                $days_before_booking,
                $orario_attivo_dal,
                $orario_attivo_al,
                implode(",", $list_days),
                $valido,
                $email,
                $descrizione_codice_promozionale,
                $tipo_codice,
                $valore,
                $valore_minimo_carrello,
                $unico,
                $book_ref,
                $usabile_carrello_etkb,
                $usabile_carrello_eti,
                $usabile_portale_traghetti,
                $voucher_moby,
                $voucher_tirrenia,
                $portale_traghetti_compagnie,
                $modalita_riscossione,
                $codice_gestionale,
                $invio_voucher_fornitore,
                $data_invio_fornitore,
                $staff,
                $elenco_temi              
	      ));
          
}

	  
	  

	    
	    



	      

	      
