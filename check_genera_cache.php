<?php
require_once('include/parametri_eti.inc.php');

require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/PHPMailer.php");
require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/Exception.php");
require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

//error_log("START GENERA CACHE");

set_time_limit (60000);


try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die;
}





$sql = "SELECT *, GROUP_CONCAT(email SEPARATOR ', ') as list_email  from cache_request WHERE completed=0 GROUP BY id_cliente";

//ORDER BY data_caricamento_record


$stmt = $db->prepare($sql);
$stmt->execute();
$cache_request = $stmt->fetchAll();

/*echo var_export($cache_request,true);
die;*/


foreach ($cache_request as $single_cache) {

	

	$id_cliente=$single_cache["id_cliente"];
	$url_generate_cache="";
	
	switch ($id_cliente) {		
		case 10: //Esselunga Servizio Viaggi
			$url_generate_cache="https://servizioviaggi.it/";
			break;
		case 6: //Iper	Vantaggi Travel
			$url_generate_cache="https://ipertravel.it/";
			break;		 	
		case 18: //AVacanze
			$url_generate_cache="https://avacanze.it/";
			break;
		case 35: //iosiplustravel
			$url_generate_cache="https://iosiplustravel.it/";
			break;			
		case 39:
			//$url_generate_cache="https://eurot:viaggiaconnoi@viaggi.nsctst.it/";
			$url_generate_cache="https://viaggi.conad.it/";
			break;
		case 38:
			$url_generate_cache="http://bene.eurotoursitalia.it/";
			break;
		case 37:
			$url_generate_cache="https://scontotraghetti.it/";
			break;
			
														
	}
	
	if($url_generate_cache!=""){
		$message="";		
		//echo $url_generate_cache;
		
		$senderPHPMail = new PHPMailer(true);
		$message.="RICHIESTA GENERAZIONE CACHE DA:".$single_cache["utente_caricamento_record"]." IL ".$single_cache["data_caricamento_record"]."\n";

		$message.=date('d-m-Y H:i:s', time())." INIZIO GENERAZIONE CACHE\n";
		
		$message.=date('d-m-Y H:i:s', time())." STEP 1: CRON OFFERTE\n";
		

		// Creazione di un array di opzioni per il contesto stream
		$context_options = array(
			'ssl' => array(
				// Imposta 'verify_peer' a false per disabilitare la verifica del certificato del server.
				// EQUIVALENTE a --no-check-certificate di wget.
				'verify_peer'       => false,
				'verify_peer_name'  => false, // Disabilita anche la verifica del nome del peer (hostname)

				// Puoi anche disabilitare il controllo degli errori self-signed, se necessario
				// 'allow_self_signed' => true,
			)
		);

		// Crea il contesto stream con le opzioni definite
		$ssl_context = stream_context_create($context_options);

		


		$page = @file_get_contents($url_generate_cache.'cron_offerte_hp.php',false, $ssl_context);
			
		/*$cwd = getcwd();
		$file = "$cwd" .'/tmp/'. "offerte.html";
		$fw = fopen($file, "w");
		fputs($fw,$page, strlen($page));
		fclose($fw);	
		$senderPHPMail->AddAttachment($file);*/

		
		$message.=date('d-m-Y H:i:s', time())." STEP 2: CREAZIONE TABELLE DI CACHE\n";

		
		$page = @file_get_contents($url_generate_cache.'tabelle_cache.php',false, $ssl_context);
		
		
		/*$cwd = getcwd();
		$file = "$cwd" .'/tmp/'. "tabelle.html";
		$fw = fopen($file, "w");
		fputs($fw,$page, strlen($page));
		fclose($fw);	
		$senderPHPMail->AddAttachment($file);*/

		$message.=date('d-m-Y H:i:s', time())." STEP 3: HOME PAGE\n";

		$page = @file_get_contents($url_generate_cache.'index.php?force_cache=true',false, $ssl_context);	
		
		/*$cwd = getcwd();
		$file = "$cwd" .'/tmp/'. "home.html";
		$fw = fopen($file, "w");
		fputs($fw,$page, strlen($page));
		fclose($fw);
		$senderPHPMail->AddAttachment($file);*/
	  
	    	
	  	$message.=date('d-m-Y H:i:s', time())." STEP 4: SECONDO LIVELLO\n";
	  	
		$page = @file_get_contents($url_generate_cache.'tema.php?force_cache=true',false, $ssl_context);	
		
		/*$cwd = getcwd();
		$file = "$cwd" .'/tmp/'. "second.html";
		$fw = fopen($file, "w");
		fputs($fw,$page, strlen($page));
		fclose($fw);	
		$senderPHPMail->AddAttachment($file);*/
	   	$message.=date('d-m-Y H:i:s', time())." FINE\n";		
	   			
		$subject="Generazione cache:".$url_generate_cache;
		
		$senderPHPMail->IsHTML(false);
		
		$senderPHPMail->From = "applicazioni@eurotoursitalia.it";
        $senderPHPMail->FromName = "Pannello Eurotours";            
        $senderPHPMail->Subject = $subject;           

        $list_emails = explode(",", $single_cache["list_email"]); 
        foreach ($list_emails as $list_email) {
        	$senderPHPMail->AddAddress($list_email);
        }                
        $senderPHPMail->AddAddress("alertserver@lab4it.com");
                                        
        $senderPHPMail->Body = $message;            
        $senderPHPMail->Send();


	    /*$mail_sent = @mail($single_cache["list_email"].",alertserver@lab4it.com", $subject, $message);*/
        
	}	
	$sql = "UPDATE cache_request SET completed=1 WHERE completed=0 AND id_cliente=?";
	$stmt = $db->prepare($sql);
	$stmt->execute(array($id_cliente));
}