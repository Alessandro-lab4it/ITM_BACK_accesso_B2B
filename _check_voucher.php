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





$sql = "SELECT clienti.nome_servizio, codici_promozionali_cliente.* FROM codici_promozionali_cliente JOIN clienti ON clienti.id_cliente=codici_promozionali_cliente.id_cliente  WHERE usato='s' AND unico='s' AND data_utilizzo=? AND codice_promozionale_suffisso!='ABONG' ORDER by codici_promozionali_cliente.id_cliente";

//ORDER BY data_caricamento_record

$yesterday=date("Y-m-d", strtotime( '-1 days' ) );
$stmt = $db->prepare($sql);
$stmt->execute(array($yesterday));
$result = $stmt->fetchAll();



$yesterday_print=date("d/m/Y", strtotime( '-1 days' ) );
if(count($result)==0){
	$subject="NO";	
}else{
	$subject="YES";	
}
$subject.="[".count($result)."] Promocode ".$yesterday_print;		




$senderPHPMail = new PHPMailer(true);

$message= "Promocode redeemed \n\n";
foreach ($result as $voucher_redeemed) {
	$message.="Code: ".$voucher_redeemed["codice_promozionale"]." Client: ".$voucher_redeemed["nome_servizio"]."\n";
}




$senderPHPMail->IsHTML(false);

$senderPHPMail->From = "applicazioni@eurotoursitalia.it";
$senderPHPMail->FromName = "Eurotours Italia";            
$senderPHPMail->Subject = $subject;           

$senderPHPMail->AddAddress("IT-Crowd@eurotours.at");                
$senderPHPMail->AddAddress("luca.colombo@eurotoursitalia.it");
$senderPHPMail->AddAddress("michela.t@eurotoursitalia.it");
$senderPHPMail->AddAddress("ccn@eurotoursitalia.it");
$senderPHPMail->AddAddress("alertserver@lab4it.com");
                                
$senderPHPMail->Body = $message;            
$senderPHPMail->Send();

?>	    
	
