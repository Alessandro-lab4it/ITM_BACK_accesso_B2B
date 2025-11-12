<?php
//require_once('include/parametri_eti.inc.php');

$db_hostname = "mysql.eurotoursitalia.it";
$db_username = "serverinsert";
$db_password = "39d|jR(2ls0A=2nV#bRfPl4";
$db_database = "gestione_offerte";

set_time_limit (60000);


try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);    
} catch (PDOException $e) {
    die;
}

/*$elenco_voucher="CCN279G45DP513U
CCN27A9T1TDT9ZV
CCN27F4S443EVPA
CCN27X43C1F8DAQ
CCN27HUKFMBKUK9
CCN2787RTS1T416
CCN27KLEGUDMBFX
CCN27KVHQQBNVB5
CCN279G92QF4M86
CCN27AUF345A629
CCN27587BPMTMUP
CCN27EBTC6MXHG6
CCN27BLK7ARPX24
CCN276RHRS52NAK
CCN27HAXLZ57TZ4
CCN27RSBKA9BX7S
CCN274ACZFKTSRN
CCN27GHBB5GPQ6Q
CCN271NSM4QELDK
CCN276QMRS5QKAU
CCN27XSHVLF6QUG
CCN27SSQMK1ST7T
CCN27FN8NBC5CUS
CCN27FERAU3ZDBC
CCN27XKTVBGPPXV
CCN279RH31AF7DP
CCN279UCFE1KPA4
CCN27CCF7US483A
CCN27SUXGMMC6PS
CCN27QAD64TNXN4
CCN27NPV6K7S1X1
CCN27L9VCZQDTFA
CCN27V43VN26EGZ
CCN27EXCU1RZD92
CCN27SBPL41PDEU
CCN274Z6XR97XSA
CCN27TD72G5Z7QX
CCN27RNHT91E812
CCN27GL9F43PX6F
CCN27MAFQAA5SS4
CCN27DKHSNF7PXZ
CCN27TFQ9U769B5
CCN27SP2P8LKMSR
CCN27NRXP9GRVBP
CCN27U9K156EMLT
CCN27HG95A15DVU
CCN27A6DVM8GNX1
CCN27FL222ZN8MD
CCN272TK3UFUH62
CCN27CNRU916GK5";*/


$elenco_voucher="CCNTEST1X123456
CCNTEST2X123456
CCNTEST3X123456";

$elenco=explode("\n",$elenco_voucher);

echo count($elenco)."\n";


foreach($elenco as $index=>$elem){
    

    $codice = str_replace("\r", "", $elem);
    $codice = str_replace("\n", "", $codice);

    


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
        $data_validita_dal = "2025-10-20";
        $data_validita_al = "2027-12-31";
        $travel_date_from = NULL;
        $travel_date_to = NULL;
        $days_before_booking = "";
        $orario_attivo_dal = "";
        $orario_attivo_al = "";
        $list_days = [1, 2, 3, 4, 5, 6, 7];
        $id_cliente = 39;
        $codice_promozionale = trim($codice);
        $codice_promozionale_suffisso = "CCN27";
        $codice_promozionale_progr_suffisso = $index;
        $codice_tessera = "";
        $nome = "";
        $cognome = "";
        $usato = "n";
        $email = "";
        $descrizione_codice_promozionale = "Voucher Concorso CCN Spesa e Vinci 1 - Vacanze, Hotel, Traghetti";
        $tipo_codice = "value";
        $modalita_riscossione = "2"; 
        $codice_gestionale = "X";    
        $valore = 1;
        $valore_minimo_carrello = 0;
        $unico = 's';
        $book_ref = "";

        $usabile_carrello_etkb = 's';
        $usabile_carrello_eti = 's';
        $usabile_portale_traghetti = 's';
        $portale_traghetti_compagnie = '0,1,2,3,4,5';
        $voucher_moby = 'n';
        $voucher_tirrenia = 'n';
        $invio_voucher_fornitore = 'n';

        $invio_voucher_fornitore = 'n';
        $data_invio_fornitore = NULL;
        $elenco_temi="";
        $staff="n";
        $codice_filiale_gestionale="COCO";
        $descrizione_online="Voucher Concorso CCN Spesa e Vinci 1";

        
        
        
        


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
        elenco_temi,
        codice_filiale_gestionale,
        descrizione_online,
        matura_retro_commissioni,
        id_tipologia_codice_promozionale
        ) values
        (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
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
                $elenco_temi,
                $codice_filiale_gestionale,
                $descrizione_online,
                'n',
                0              
	      ));

          
    
        
          
}

	  
	  

	    
	    



	      

	      
