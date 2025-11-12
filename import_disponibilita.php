<?php
require_once('include/parametri_eti.inc.php');

set_time_limit (60000);


//servizio viaggi
//$codice = 'b8ac4414ed78205c46eabb63d646f07f';
//$id_cliente = 10;

$clienti = array(
	10 =>'b8ac4414ed78205c46eabb63d646f07f',
	6 =>'a3ae744b30f3f429af59cf52fe0d028a',
	
	18 =>'fd2s44ws28ghbb63fsf46ghTggf07f5N',
	35 =>'3fca23eba2e80ded00dbe8fe8690518179fd463d',
	36 =>'FRsTJs8HQYt6aEQ3nJrkbeRYC3orrSss3RN'
);



$only_off= array();


//$url="http://192.168.55.15:8111";
//$url="http://xml2.eurotoursitalia.it:8870";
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

$sqlDelete = "delete from offerte_cliente_disponibilita where data_disponibilita < '".date("Y-m-d")."'";
$stmtDelete = $db->prepare($sqlDelete);
$stmtDelete->execute();

foreach($clienti as $id_cliente => $codice){

	$sql = "SELECT offerte_cliente.id_offerta_cliente,
	offerte_cliente.psvno_eta as psvno_eta_cli,
	offerte.psvno_eta as psvno_eta_off
	FROM offerte_cliente
	LEFT JOIN clienti on clienti.id_cliente = offerte_cliente.id_cliente
	JOIN programmazione ON offerte_cliente.id_offerta_cliente = programmazione.id_offerta_cliente
	LEFT JOIN offerte ON offerte_cliente.id_offerta = offerte.id_offerta
	LEFT JOIN temi_cliente ON temi_cliente.id_tema = offerte_cliente.id_tema
	WHERE (clienti.id_cliente = :id_cliente) AND
	(programmazione.prenota_dal <= '".date("Y-m-d")."') AND
	(programmazione.prenota_al >= '".date("Y-m-d")."') AND
	(offerte.mostra = 's') AND
	(offerte_cliente.mostra = 's') AND
	(offerte_cliente.offerta_riservata <> 's') AND
	(temi_cliente.tema_attivo = 's') AND ((offerte_cliente.psvno_eta is not null AND offerte_cliente.psvno_eta != '') OR (offerte.psvno_eta is not null AND offerte.psvno_eta != ''))
	GROUP BY offerte_cliente.id_offerta_cliente";
	//and offerte_cliente.id_offerta_cliente = 82042

	$stmt = $db->prepare($sql);
	$stmt->execute(array($id_cliente));
	$offerte = $stmt->fetchAll();

	foreach($offerte as $offerta){
	  if(!isset($only_off) || empty($only_off) || in_array($offerta['id_offerta_cliente'],$only_off)){
	  if($offerta['psvno_eta_cli'] == "" && $offerta['psvno_eta_off'] == ""){
	    continue;
	  }

	  $xmlcontent="<?xml version=\"1.0\" encoding=\"UTF-8\"?>
	  <objectAvailabilityRQ>
	  <objectId>".$offerta['id_offerta_cliente']."</objectId>
	  <psvno>".($offerta['psvno_eta_cli'] ? $offerta['psvno_eta_cli'] : ($offerta['psvno_eta_off'] ? $offerta['psvno_eta_off'] : ""))."</psvno>
	  <clientCode>".$codice."</clientCode>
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
	  if(curl_errno($ch))
	  	print curl_error($ch);
	  else
	  	curl_close($ch);
	    $xml = simplexml_load_string($output);


	    if($xml->errorCode == 2){
	      continue;
	    }
	    $db->beginTransaction();

	    $stmtInsert = $db->prepare("insert into  offerte_cliente_disponibilita (id_offerta_cliente, id_stanza_cache, id_disponibilita_cache, data_updated, disponibilita, notti, data_disponibilita, codice_4_etkb, codice_etkb, id_stanza_etkb, massimo_adulti, eta_massima_bambini, massimo_bambini, massimo_occupanti, minimo_occupanti,id_search_object_cache) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, ?) ");
	    $stmtUpdate = $db->prepare("update offerte_cliente_disponibilita set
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
	    where id_offerta_cliente = ? and id_stanza_etkb = ? and notti = ? and data_disponibilita = ? and id_search_object_cache = ?");

	    $deletestmt = $db->prepare("delete from offerte_cliente_disponibilita where id_offerta_cliente = ? ");

			/*
			and
	    notti = ? and
	    data_disponibilita = ? and
	    id_stanza_etkb = ? and
	    id_search_object_cache = ?
			*/

	    $stmtSelect = $db->prepare("select * from offerte_cliente_disponibilita
	    where
	    id_offerta_cliente = ? and
	    notti = ? and
	    data_disponibilita = ? and
	    id_stanza_etkb = ? and
	    id_search_object_cache = ?");

	    $deleted_first_loop = false;
		if(!$deleted_first_loop){

			$deletestmt->execute(array(
				$offerta['id_offerta_cliente'],
				//  $disponibilita->days,
				//$disponibilita->date_availability,
				//$disponibilita->id_room_type,
				//$disponibilita->id_search_object
			));

			$deleted_first_loop = true;
		}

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
	          echo var_export($arr,true);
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

	    /*$deletestmt = $db->prepare("delete from offerte_cliente_disponibilita where id_offerta_cliente = ? and
	    id_search_object_cache = 0");

	    $deletestmt->execute(array(
	      $disponibilita->id_object,
	    ));*/

	    $db->commit();
		
	  }
	  
	}
	
}
