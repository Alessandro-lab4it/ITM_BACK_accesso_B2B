<?php
require_once('menu/gestione_offerte/gestione/booking_traghetti/include/db_conn.inc');



set_time_limit (60000);


/*$directory_ticket_corsica = './menu/gestione_offerte/gestione/booking_traghetti/tickets/corsicasardinia/';
$directory_ticket = './menu/gestione_offerte/gestione/booking_traghetti/tickets/';*/

$directory_ticket_corsica = '/var/www/ftpeurotours/traghetti.eurotoursitalia.it/tickets/allegati/';
$directory_ticket = '/var/www/ftpeurotours/traghetti.eurotoursitalia.it/tickets/';


$ticket_file_list = array_diff(scandir($directory_ticket_corsica), array('..', '.'));
/*

tick2958776.60424686.pdf

Nome file sardinia:

tick<numero biglietto>.<numero progressivo non identificato>.pdf
Il biglietto è:
<numero biglietto>.0

*/

foreach ($ticket_file_list as $key => $value) {

	if(strpos($value,"tick")!==false){
		$ticket=str_replace("tick","",$value);
		$explode_ticket=explode(".",$ticket);
		$ticket_ref=$explode_ticket[0].".0";

		$sql = "SELECT * from ticket WHERE rif_biglietto_andata = :rif_biglietto_andata OR rif_biglietto_ritorno = :rif_biglietto_ritorno";
		$rows=ExecuteParamQueryTraghetti($sql,array(":rif_biglietto_andata"=>$ticket_ref,
											":rif_biglietto_ritorno"=>$ticket_ref ),
									  array(":rif_biglietto_andata"=>PDO::PARAM_STR,
									  		":rif_biglietto_ritorno"=> PDO::PARAM_STR
									));
		if(count($rows)>0){
			$row=reset($rows);
			echo "TROVATA PRENOTAZIONE:".$ticket_ref." TICKET:".$row["ticket_id"]. "\n<br>";
			copy($directory_ticket_corsica.$value,$directory_ticket."VOUCHER_".$ticket_ref.".pdf" );
		}else{
			echo "NON TROVATA PRENOTAZIONE:".$ticket_ref."\n<br>";
			copy($directory_ticket_corsica.$value,$directory_ticket."VOUCHER_".$ticket_ref.".pdf" );
			/*COPIA LO STESSO PER TEST*/
		}

	}else{
		echo "KO:".$value."\n<br>";
	}
	unlink($directory_ticket_corsica.$value);
}

?>

