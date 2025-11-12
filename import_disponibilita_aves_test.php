<?php
require_once('include/parametri_eti.inc.php');


function dateDifference($date_1 , $date_2 , $differenceFormat = '%a' )
{
    $datetime1 = date_create($date_1);
    $datetime2 = date_create($date_2);

    $interval = date_diff($datetime1, $datetime2);

    return $interval->format($differenceFormat);

}

set_time_limit (60000);

if(stripos($_SERVER['SERVER_NAME'],"lab4it.local")!==false){
	$path_include_aves = "/home/lab4it/progetti_web/aves.lab4it.local/sito/";
}else{
 	$path_include_aves = "/var/www/ftpeurotours/aves.eurotoursitalia.it/";
}

require_once($path_include_aves."include/parametri.php");
require_once($path_include_aves."include/functions.php");
require_once($path_include_aves."include/connection.php");


if(stripos($_SERVER['SERVER_NAME'],"lab4it.local")!==false){
	$url = "http://avesnet08.datagest.it:8080/eurotours.az1.test/interop/booking/v2/soap";
}else{
	$url = "http://avesnet08.datagest.it:8080/eurotours.az1.prod/interop/booking/v2/soap";
}
//$url = "http://avesnet08.datagest.it:8080/eurotours.az1.test/interop/booking/v2/soap";
//$url = "http://avesnet08.datagest.it:8080/eurotours.az1.test/interop/booking/v2/soap/mex?wsdl";




$rq = new Request($url,$HostID,$Xtoken);
$errorImport = new ErrorImport();
$aves = new Aves($url,$HostID,$Xtoken,$db,$errorImport);
$result = $aves->isServerError();
if(!$result){
	 echo "Connessione eseguita senza problemi.";
}
else {
    echo "Connessione KO:".$result;
	die;
}


echo "START CICLO CLIENTI";


$clienti = array(
	10 =>'b8ac4414ed78205c46eabb63d646f07f',
	6 =>'a3ae744b30f3f429af59cf52fe0d028a',
	
	18 =>'fd2s44ws28ghbb63fsf46ghTggf07f5N',
	35 =>'3fca23eba2e80ded00dbe8fe8690518179fd463d',
	36 =>'FRsTJs8HQYt6aEQ3nJrkbeRYC3orrSss3RN'
);

$only_off= array();

//$url="http://xml2.eurotoursitalia.it:8870";

//$username='service';
//$password='el3dsj3n';

try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
	echo "CONNESSIONE DB FALLITA";
    die;
}

/* Elimino tutte le disponibilità minori di oggi*/
$deletestmt = $db->prepare("delete from offerte_cliente_disponibilita where data_disponibilita < CURDATE() and portale_prenotazione=1");
$deletestmt->execute(array());

foreach($clienti as $id_cliente => $codice){


	echo "CLIENTE:".$id_cliente."<br>";
	$sql = "SELECT programmazione.prenota_dal,programmazione.prenota_al,offerte_cliente.id_offerta_cliente,
	offerte.codice_prenotazione,MAX(periodi_date_offerte.al) as data_ultima_offerta
	FROM offerte_cliente
	LEFT JOIN clienti on clienti.id_cliente = offerte_cliente.id_cliente
	JOIN programmazione ON offerte_cliente.id_offerta_cliente = programmazione.id_offerta_cliente
	LEFT JOIN offerte ON offerte_cliente.id_offerta = offerte.id_offerta
	LEFT JOIN temi_cliente ON temi_cliente.id_tema = offerte_cliente.id_tema
	LEFT JOIN periodi_date_offerte ON periodi_date_offerte.id_offerta = offerte.id_offerta
	WHERE offerte.id_offerta = 14826 and (clienti.id_cliente = :id_cliente) AND
	(programmazione.prenota_dal <= '".date("Y-m-d")."') AND
	(programmazione.prenota_al >= '".date("Y-m-d")."') AND
	(offerte.mostra = 's') AND
	(offerte_cliente.mostra = 's') AND
	(offerte_cliente.offerta_riservata <> 's') AND
	(temi_cliente.tema_attivo = 's') AND
	(offerte.portale_prenotazione=1) AND
	((offerte.codice_prenotazione is not null AND offerte.codice_prenotazione != ''))
	GROUP BY offerte_cliente.id_offerta_cliente";
	//

	$stmt = $db->prepare($sql);
	$stmt->execute(array($id_cliente));
	$offerte = $stmt->fetchAll();
	//var_dump($offerte);
	foreach($offerte as $offerta){

	  	echo "Codice:".$offerta["codice_prenotazione"];

	  	//var_dump();die;

	  	//$db->beginTransaction();

	  	$sql_insert="insert into offerte_cliente_disponibilita (
	    id_offerta_cliente,
	    data_updated,
	    disponibilita,
	    notti,
	    data_disponibilita,
	    codice_etkb,
	    id_stanza_etkb,
	    massimo_adulti,
	    eta_massima_bambini,
	    massimo_bambini,
	    massimo_occupanti,
	    minimo_occupanti,
	    minimo_adulti,
	    posti_base,
	    extra_occupation1,
	    extra_occupation1AGE,
	    extra_occupation2,
	    extra_occupation2AGE ,
	    portale_prenotazione) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
	    $stmtInsert = $db->prepare($sql_insert);

	    $deletestmt = $db->prepare("delete from offerte_cliente_disponibilita where id_offerta_cliente = ? ");

		$deletestmt->execute(array(
			$offerta['id_offerta_cliente'],
		));

	  	$start_date = date("Y-m-d");
	  	if ($offerta["prenota_dal"]>$start_date){
	  		$start_date=$offerta["prenota_dal"];
	  	}



	  	$num_days=dateDifference($start_date,$offerta["data_ultima_offerta"]);
		$result = $aves->GetServiceAvalibilities($offerta["codice_prenotazione"],$start_date,$num_days);

		//echo $start_date." DAYS:".$num_days."<br>";
		echo var_export($result,true);



		foreach ($result as $single_result) {

			if(strcmp($single_result->SearchServiceAvailabilityRS->RsStatus["Status"],"OK")!=0){
				continue;
			}
			$service_lists=$single_result->SearchServiceAvailabilityRS->ServiceList;



			foreach ($service_lists as $single_service_list) {
				foreach ($single_service_list->Service as $single_service) {



					$sub_service_lists=$single_service->SubServiceList;
					foreach ($sub_service_lists as $list_sub_service) {



						foreach ($list_sub_service->SubService as $single_sub_service) {

							//echo "Single sub service:".$single_sub_service["Code"]."\n<br>";


							foreach ($single_sub_service->DateList as $single_DateList) {



								foreach ($single_DateList->DateInfo as $single_DateInfo) {

									  echo "ID_OFF_CLI:".$offerta['id_offerta_cliente']." DATE:".$single_DateInfo["Start"]." Q.TY:".$single_DateInfo->Qty." RQ:".$single_DateInfo->isRequestStatus." CODE:".$single_sub_service["Code"];

										$param_array=array(
							          $offerta['id_offerta_cliente'],
							          date("Y-m-d G:i"),
							          $single_DateInfo->isRequestStatus ? 19: (string)$single_DateInfo->Qty,
							          dateDifference($single_DateInfo["Start"],$single_DateInfo["End"]),
							          (string)$single_DateInfo["Start"],
							          $offerta['codice_prenotazione'],
							          (string)$single_sub_service["Code"],
							          (string)$single_sub_service->OccupationDetail["MaxOccupation"],
							          17,
							          (int)$single_sub_service->OccupationDetail["MinOccupation"]-(int)$single_sub_service->OccupationDetail["MinAdtOccupation"],
							          (int)$single_sub_service->OccupationDetail["MaxOccupation"],
							          (int)$single_sub_service->OccupationDetail["MinOccupation"],
							          (int)$single_sub_service->OccupationDetail["MinAdtOccupation"],
							          (int)$single_sub_service->OccupationDetail["StdOccupation"],
							          (int)$single_sub_service->OccupationDetail["ExtraOccupation1"],
									  (int)$single_sub_service->OccupationDetail["ExtraOccupation1AGE"],
									  (int)$single_sub_service->OccupationDetail["ExtraOccupation2"],
									  (int)$single_sub_service->OccupationDetail["ExtraOccupation2AGE"],
									  1
							        );

									  $res = $stmtInsert->execute($param_array);
									echo "RES:".var_export($res,true)."<br>";

									if($res==false){

										echo "QUERY:".$sql_insert."<br>";;
										echo "ARRAY:".var_export($param_array,true)."<br>";
										
										
									}else{
										echo "QUERY:".$sql_insert."<br>";;
										echo "ARRAY:".var_export($param_array,true)."<br>";

									}
								}
							}
						}
					}
				}
			}
		}
	    //$db->commit();
		die;
	  }

}
