<?php
require_once('/var/www/ftpeurotours/backoffice.eurotoursitalia.it/include/parametri_eti.inc.php');

/*require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/PHPMailer.php");
require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/Exception.php");
require ($_SERVER['DOCUMENT_ROOT']."/menu/gestione_offerte/gestione/Classes/PHPMailer/SMTP.php");*/

require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/PHPMailer.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/Exception.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

//error_log("START GENERA CACHE");

set_time_limit (60000);

/*
invio_voucher_fornitore
data_invio_fornitore
*/

try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die;
}





//$sql = "SELECT clienti.nome_servizio, codici_promozionali_cliente.* FROM codici_promozionali_cliente JOIN clienti ON clienti.id_cliente=codici_promozionali_cliente.id_cliente  WHERE usato='s' AND unico='s' AND data_utilizzo=? AND codice_promozionale_suffisso!='ABONG' ORDER by codici_promozionali_cliente.id_cliente";
$sql = "SELECT clienti.nome_servizio, codici_promozionali_cliente.* FROM codici_promozionali_cliente JOIN clienti ON clienti.id_cliente=codici_promozionali_cliente.id_cliente  WHERE usato='s' AND unico='s' AND invio_voucher_fornitore='n' AND codice_promozionale_suffisso IN ('PN4','PN5','PN6','PN7','PN8') ORDER by codici_promozionali_cliente.id_cliente";


//PER ESTRAPOLARE I DATI FINO A NOVEMBRE
//$sql = "SELECT clienti.nome_servizio, codici_promozionali_cliente.* FROM codici_promozionali_cliente JOIN clienti ON clienti.id_cliente=codici_promozionali_cliente.id_cliente  WHERE usato='s' AND unico='s' AND data_utilizzo<='2023-11-23' AND codice_promozionale_suffisso IN ('PN4','PN5','PN6') ORDER by codici_promozionali_cliente.id_cliente";


//ORDER BY data_caricamento_record


$stmt = $db->prepare($sql);
//$yesterday=date("Y-m-d", strtotime( '-1 days' ) );
//$stmt->execute(array($yesterday));
$stmt->execute(array());  //Non più per data ma per flag
$result = $stmt->fetchAll();



$yesterday_print=date("d/m/Y", strtotime( '-1 days' ) );
if(count($result)==0){
	$subject="NO";	
}else{
	$subject="YES";	
}
$subject.="[".count($result)."] Promocode ".$yesterday_print;		




$senderPHPMail = new PHPMailer(true);

$message= "Promocode report. Pls see status in subject. Thanks. \n\n";
foreach ($result as $voucher_redeemed) {
	$message.="Code: ".$voucher_redeemed["codice_promozionale"]." Client: ".$voucher_redeemed["nome_servizio"]."\n";
}




$senderPHPMail->IsHTML(false);

$senderPHPMail->From = "applicazioni@eurotoursitalia.it";
$senderPHPMail->FromName = "Eurotours Italia";            
$senderPHPMail->Subject = $subject;           

//$senderPHPMail->AddAddress("IT-Crowd@eurotours.at");                
$senderPHPMail->AddAddress("luca.colombo@eurotoursitalia.it");
$senderPHPMail->AddAddress("ccn@eurotoursitalia.it");
$senderPHPMail->AddAddress("alertserver@lab4it.com");
                                
$senderPHPMail->Body = $message;            
$senderPHPMail->Send();

/*
Procedura per invio VOUCHER A ESSELUNGA VIA FTP

Formato nom del file
TCP.FTSS.AEGSN.GDU01.D30032021.T153130
*/
$date = new DateTime();
$filename="/var/www/ftpeurotours/esselunga/"."TCP.FTSS.AEGSN.GDU01.D".$date->format('dmY').".T".$date->format('His');



//echo $filename;

$fp = fopen($filename, 'w');

$hr="HRAEGSN12928".$date->format('dmy')."001PIN UTILIZZATI AEGSNAEGSN88WEB                     "."\n";
fwrite($fp,$hr);      
$message= "Promocode redeemed \n\n";
$conta=0;
$somma=0;
foreach ($result as $voucher_redeemed) {
	$message="Code: ".$voucher_redeemed["codice_promozionale"]." Client: ".$voucher_redeemed["nome_servizio"]."\n";

	
	if($voucher_redeemed["id_cliente"]==10 && in_array($voucher_redeemed["codice_promozionale_suffisso"],array("PN4","PN5","PN6","PN7","PN8"))){
		
		
		//$valore=$voucher_redeemed["valore"];
		$valore=4;
		if($voucher_redeemed["codice_promozionale_suffisso"]=="PN4"){
			$valore=4;
		}

		if($voucher_redeemed["codice_promozionale_suffisso"]=="PN5"){
			$valore=5;
		}

		if($voucher_redeemed["codice_promozionale_suffisso"]=="PN6"){
			$valore=6;
		}
		if($voucher_redeemed["codice_promozionale_suffisso"]=="PN7"){
			//$valore=7;
			$valore=50;
		}
		if($voucher_redeemed["codice_promozionale_suffisso"]=="PN8"){
			//$valore=8;
			$valore=100;
		}
		
		

		$dateVoucher = new DateTime($voucher_redeemed["data_utilizzo"]);

		//$somma+= $voucher_redeemed["valore"]*100;
		$somma+= $valore*100;

		
		
		$message="  AEGSN88".substr($voucher_redeemed["codice_promozionale_suffisso"],0,3). str_pad($voucher_redeemed["codice_promozionale_progr_suffisso"], 14, "0", STR_PAD_LEFT)."      ".str_pad($valore*100,7,"0", STR_PAD_LEFT)."EU73323              AEGSN            WEB". $dateVoucher->format('Ymd')."0000"."        "."\n";
		fwrite($fp,$message);      
		$conta++;
		//echo $message;      
	}			
}

//"000003"

$fr="EFAEGSN12928".$date->format('dmy'). "001". str_pad($conta, 6, "0", STR_PAD_LEFT) . str_pad($somma,9,"0", STR_PAD_LEFT) . "AEGSNAEGSN88WEB"."\n";
fwrite($fp,$fr);      
fclose($fp);


$fp = fopen("/var/www/ftpeurotours/esselunga/uploadfile.sh", 'w');



/*Env

IP

Port

Produzione

193.203.230.151

5022 (SFTP)

193.203.230.152

5022 (SFTP)

Test

193.203.231.95

20022 (SFTP)
*/

$cmd="sftp -oIdentityFile=/esselunga/esselunga -oPort=5022 AEGSN@193.203.230.151 <<< $'put ".$filename."'\n"; //PRODUZIONE1
//$cmd="sftp -oIdentityFile=/esselunga/esselunga -oPort=5022 AEGSN@193.203.230.152 <<< $'put ".$filename."'\n"; //PRODUZIONE2
//$cmd="sftp -oIdentityFile=/esselunga/esselunga -oPort=20022 AEGSN@193.203.231.95 <<< $'put ".$filename."'\n";  //TEST
fwrite($fp,$cmd);      
fclose($fp);
chmod("/var/www/ftpeurotours/esselunga/uploadfile.sh",0755);

$output=shell_exec('bash /var/www/ftpeurotours/esselunga/uploadfile.sh');
echo $output;


$sql = "UPDATE codici_promozionali_cliente SET data_invio_fornitore=NOW(),invio_voucher_fornitore='s'  WHERE usato='s' AND unico='s' AND invio_voucher_fornitore='n' AND codice_promozionale_suffisso IN ('PN4','PN5','PN6','PN7','PN8')";
$stmt = $db->prepare($sql);
$stmt->execute(array()); 


//SELECT * FROM `codici_promozionali_cliente` WHERE codice_promozionale_suffisso IN ("PN4","PN5","PN6") and usato='s' AND utente_modifica_record IS NOT NULL ORDER BY `id_codice_promozionale` DESC

//UPDATE `codici_promozionali_cliente` SET data_invio_fornitore=NULL,invio_voucher_fornitore='n' WHERE codice_promozionale_suffisso IN ("PN4","PN5","PN6") and usato='s' AND utente_modifica_record IS NOT NULL 
?>	    
	
