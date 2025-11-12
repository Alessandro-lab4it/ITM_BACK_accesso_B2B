<?php
require_once('include/parametri_eti.inc.php');

set_time_limit (60000);


//servizio viaggi
//$codice = 'b8ac4414ed78205c46eabb63d646f07f';
//$id_cliente = 10;

/*$clienti = array(
	6 =>'a3ae744b30f3f429af59cf52fe0d028a',
	10 =>'b8ac4414ed78205c46eabb63d646f07f',
	18 =>'fd2s44ws28ghbb63fsf46ghTggf07f5N'
);*/

$clienti = array(
	10 =>'b8ac4414ed78205c46eabb63d646f07f'
);

$only_off= array();


//$url="http://192.168.55.15:8111";
$url="http://xml2.eurotoursitalia.it:8870";



$username='service';
$password='el3dsj3n';





try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die;
}


	  

	  $xmlcontent="<?xml version=\"1.0\" encoding=\"UTF-8\"?>
	  <objectAvailabilityRQ>
	  <objectId>104607</objectId>
	  <psvno>9193275</psvno>
	  <clientCode>fd2s44ws28ghbb63fsf46ghTggf07f5N</clientCode>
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
	  print curl_error($ch);}
	  else
	  	curl_close($ch);
	  echo $output;
	    $xml = simplexml_load_string($output);
	    
	    die;
	    if($xml->errorCode == 2){
	      continue;
	    }
	    //$db->beginTransaction();

	    $stmtInsert = $db->prepare("insert into  offerte_cliente_disponibilita_test (id_offerta_cliente, id_stanza_cache, id_disponibilita_cache, data_updated, disponibilita, notti, data_disponibilita, codice_4_etkb, codice_etkb, id_stanza_etkb, massimo_adulti, eta_massima_bambini, massimo_bambini, massimo_occupanti, minimo_occupanti,id_search_object_cache) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, ?) ");
	    $stmtUpdate = $db->prepare("update offerte_cliente_disponibilita_test set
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

	    $deletestmt = $db->prepare("delete from offerte_cliente_disponibilita_test where id_offerta_cliente = ? ");

			/*
			and
	    notti = ? and
	    data_disponibilita = ? and
	    id_stanza_etkb = ? and
	    id_search_object_cache = ?
			*/

	    $stmtSelect = $db->prepare("select * from offerte_cliente_disponibilita_test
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
		  

	      //if($count <= 0){
	        $res = $stmtInsert->execute(array(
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
	        ));
	        /*if(!$res){
	          $arr = $stmtInsert->errorInfo();
	          error_log(var_export($arr,true));
	        }*/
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

	    //$db->commit();

	  //}
