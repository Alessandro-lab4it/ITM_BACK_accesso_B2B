<?php
require_once('../include/parametri_eti.inc.php');

set_time_limit (60000);


try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
 
    die;
}

$filename="/var/www/ftpeurotours/backoffice.eurotoursitalia.it/utili/EB_CONC2022-VIAGGIO.txt";


$file_open = fopen($filename,"r");
$row=0;
while (($line = fgets($file_open)) !== false) {
    
        echo "LINE:".$line;
        
        $id_cliente=10;
        

        $valido_dal = "2022-04-22";
        $valido_al = "2023-12-31";

        

        $stmtInsert = $db->prepare("INSERT INTO codici_promozionali_cliente
        (id_cliente, 
         codice_promozionale, 
         codice_promozionale_suffisso, 
         codice_promozionale_progr_suffisso, 
         data_validita_dal, 
         data_validita_al, 
         valido, 
         descrizione_codice_promozionale, 
         tipo_codice, 
         valore, 
         valore_minimo_carrello, 
         unico,          
         usabile_carrello_etkb, 
         usabile_carrello_eti, 
         usabile_portale_traghetti, 
         voucher_moby, 
         voucher_tirrenia, 
         portale_traghetti_compagnie) VALUES (
             ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
        )");
        //VALORE SCONTO ;MINIMO SPESA ;PREFISSO ;RANDOM ;CODICE CONCATENATO FINALE 
        $res = $stmtInsert->execute(array(
	        $id_cliente,
            $line,
            "ESVOU",
            "",
            $valido_dal,
            $valido_al, 
            's',
            'Voucher Esselunga 1000',
            'value',
            1000,
            0,
            's',
            's',
            's',
            'n',
            'n',
            'n',
            ''	        
	      ));
          
    
    $row++;
    //if($row==1) die;
    
}
	  
	  

	    
	    



	      

	      
