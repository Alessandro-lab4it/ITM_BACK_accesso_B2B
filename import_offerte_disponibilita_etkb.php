<?php
require_once('include/parametri_eti.inc.php');

require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/PHPMailer.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/Exception.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

set_time_limit (60000);
$only_off= array();


//$url="http://192.168.55.15:8111";
$url="http://xml.eurotoursitalia.it:8870";



$username='service';
$password='el3dsj3n';



try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die;
}

$sqlDelete = "delete from offerte_disponibilita where data_disponibilita < '".date("Y-m-d")."'";
$stmtDelete = $db->prepare($sqlDelete);
$stmtDelete->execute();



$sql = "SELECT offerte.id_offerta,offerte.struttura,
offerte.psvno_eta as psvno_eta_off
FROM offerte_cliente
LEFT JOIN clienti on clienti.id_cliente = offerte_cliente.id_cliente
JOIN programmazione ON offerte_cliente.id_offerta_cliente = programmazione.id_offerta_cliente
LEFT JOIN offerte ON offerte_cliente.id_offerta = offerte.id_offerta
LEFT JOIN temi_cliente ON temi_cliente.id_tema = offerte_cliente.id_tema
WHERE (programmazione.prenota_dal <= '".date("Y-m-d")."') AND
(programmazione.prenota_al >= '".date("Y-m-d")."') AND
(offerte.mostra = 's') AND
(offerte_cliente.mostra = 's') AND
(offerte_cliente.offerta_riservata <> 's') AND
(temi_cliente.tema_attivo = 's') AND ((offerte_cliente.psvno_eta is not null AND offerte_cliente.psvno_eta != '') OR (offerte.psvno_eta is not null AND offerte.psvno_eta != ''))
GROUP BY offerte.id_offerta";
	

	$stmt = $db->prepare($sql);
	$stmt->execute();
	$offerte = $stmt->fetchAll();

	$message="";
	
	foreach($offerte as $offerta){
	  if(!isset($only_off) || empty($only_off) || in_array($offerta['id_offerta'],$only_off)){
		error_log("ID OFFERTA:".$offerta['id_offerta']);
        if($offerta['psvno_eta_off'] == ""){
            continue;
        }
	  $message.=$offerta['id_offerta']." - ".$offerta['struttura']." SVNO:".$offerta['psvno_eta_off'] ;
		

	  $xmlcontent="<?xml version=\"1.0\" encoding=\"UTF-8\"?>
	  <objectAvailabilityRQ>
	  <objectId>".$offerta['id_offerta']."</objectId>
	  <psvno>".$offerta['psvno_eta_off']."</psvno>	  
	  </objectAvailabilityRQ>";
	  $command="/objectAvailabilityRQ/";

	  

	  $ch = curl_init($url.$command);
	  header('Content-Type: text/xml');

	  curl_setopt($ch, CURLOPT_POST, 1);
	  curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlcontent);
	  curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
	  curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, 'TLSv1');
	  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

	  
	  

	  $output = curl_exec($ch);
	  if(curl_errno($ch)){
		echo "ERROR:".curl_error($ch);
		$message.=" KO CONNESSIONE\n";
	  	print curl_error($ch);
	  }
	  else
	  	curl_close($ch);
		$xml = simplexml_load_string($output);
	
		
		
		


	    if($xml->errorCode == 2){
		  $message.=" KO WS\n";
	      continue;
	    }
	    $db->beginTransaction();

	    $stmtInsert = $db->prepare("insert into offerte_disponibilita (id_offerta, id_stanza_cache, id_disponibilita_cache, data_updated, disponibilita, notti, data_disponibilita, codice_4_etkb, codice_etkb, id_stanza_etkb, massimo_adulti, eta_massima_bambini, massimo_bambini, massimo_occupanti, minimo_occupanti,id_search_object_cache) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, ?) ");
	    $stmtUpdate = $db->prepare("update offerte_disponibilita set
	    data_updated = ?,
	    disponibilita = ?,
	    notti = ?,
	    data_disponibilita = ?,
	    codice_4_etkb = ?,
	    codice_etkb = ?,
	    id_stanza_etkb = ?,
	    massimo_adulti = ?,
	    eta_massima_bambini = ?,
	    massimo_bambini = ?,
	    massimo_occupanti = ?,
	    minimo_occupanti = ?
	    where id_offerta = ? and id_stanza_etkb = ? and notti = ? and data_disponibilita = ? and id_search_object_cache = ?");

	    $deletestmt = $db->prepare("delete from offerte_disponibilita where id_offerta = ? ");

			/*
			and
	    notti = ? and
	    data_disponibilita = ? and
	    id_stanza_etkb = ? and
	    id_search_object_cache = ?
			*/

	    $stmtSelect = $db->prepare("select * from offerte_disponibilita
	    where
	    id_offerta = ? and
	    notti = ? and
	    data_disponibilita = ? and
	    id_stanza_etkb = ? and
	    id_search_object_cache = ?");

	    $deleted_first_loop = false;
		if(!$deleted_first_loop){

			$deletestmt->execute(array(
				$offerta['id_offerta'],
				//  $disponibilita->days,
				//$disponibilita->date_availability,
				//$disponibilita->id_room_type,
				//$disponibilita->id_search_object
			));

			$deleted_first_loop = true;
		}
		$first=false;
		$last=false;
	    foreach($xml->objectAvailability as $disponibilita){
		   	


	      $res = $stmtSelect->execute(array(
	        $disponibilita->id_object,
	        $disponibilita->days,
	        $disponibilita->date_availability,
	        $disponibilita->id_room_type,
	        $disponibilita->id_search_object
	      ));

	      $results = $stmtSelect->fetchAll();

	      $count = count($results);

		  //echo $disponibilita->id_object."\n";

	      //if($count <= 0){
		  if($first==false){
				$first=$disponibilita->date_availability;
		  }
		  $last=$disponibilita->date_availability;

	      $param_array=array(
	          $disponibilita->id_object,
	          $disponibilita->id_numeric_room_type,
	          $disponibilita->id_availability,
	          $disponibilita->updated,
	          $disponibilita->availability,
	          $disponibilita->days,
	          $disponibilita->date_availability,
	          $disponibilita->global_4_code,
	          $disponibilita->global_code,
	          $disponibilita->id_room_type,
	          $disponibilita->maximum_adults,
	          $disponibilita->maximum_age_childs,
	          $disponibilita->maximum_childs,
	          $disponibilita->maximum_occupancy,
	          $disponibilita->minimum_occupancy,
	          $disponibilita->id_search_object
	        );
	        $res = $stmtInsert->execute($param_array);

	        

	        if(!$res){
	          $arr = $stmtInsert->errorInfo();	          
	          //echo var_export($arr,true);
	          die;
	        }
	      /*}else if($count == 1){

	        if($disponibilita->availability!=$results[0]['disponibilita']){
	          $res = $stmtUpdate->execute(array(
	            $disponibilita->updated,
	            $disponibilita->availability,
	            $disponibilita->days,
	            $disponibilita->date_availability,
	            $disponibilita->global_4_code,
	            $disponibilita->global_code,
	            $disponibilita->id_room_type,
	            $disponibilita->maximum_adults,
	            $disponibilita->maximum_age_childs,
	            $disponibilita->maximum_childs,
	            $disponibilita->maximum_occupancy,
	            $disponibilita->minimum_occupancy,
	            $disponibilita->id_object,
	            $disponibilita->id_room_type,
	            $disponibilita->days,
	            $disponibilita->date_availability,
	            $disponibilita->id_search_object
	          ));
	        }

	      }else{
	        //errore
	        error_log("prob con ".$disponibilita->id_object." ".$disponibilita->id_numeric_room_type." ".$disponibilita->id_availability);
	      }*/

	       //sleep(1);
	    }
		if($first==false){
			$message.=" OK NO DISPO\n";
		}else{
			$message.=" OK FROM: ".$first." TO:".$last."\n";
		}
		

	    /*$deletestmt = $db->prepare("delete from offerte_cliente_disponibilita where id_offerta_cliente = ? and
	    id_search_object_cache = 0");

	    $deletestmt->execute(array(
	      $disponibilita->id_object,
	    ));*/

	    $db->commit();
		
	  }
	  
	}
	echo $message;

	$subject="Dispo prodotti ETKB del ".date("d/m/Y" );
	$senderPHPMail = new PHPMailer(true);	
	$senderPHPMail->IsHTML(false);
	$senderPHPMail->From = "applicazioni@eurotoursitalia.it";
	$senderPHPMail->FromName = "Eurotours Italia";            
	$senderPHPMail->Subject = $subject;           	
	//$senderPHPMail->AddAddress("alertserver@lab4it.com");                                
	$senderPHPMail->AddAddress("michele@lab4it.com");                                
	$senderPHPMail->Body = $message;            
	$senderPHPMail->Send();

