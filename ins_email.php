<?php

 //require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 	require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");



	$row = 1;
	$conta_ins=0;
	$conta_scart=0;
	if (($handle = fopen("valori.csv", "r")) !== FALSE) {
	    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
	        $num = count($data);
	        //echo "<p> $num fields in line $row: <br /></p>\n";
	        $row++;
	        for ($c=0; $c < $num; $c++) {
	        		echo $data[$c] . "<br />\n";
	        		/*if($c==0){
	        				$ip_address=$data[$c];
									$location = file_get_contents('http://freegeoip.net/json/'.$ip_address);
									//print_r();
									var_dump(json_decode($location));        			
	        		}*/
							if($c==1){
									$indirizzo_email=$data[$c];
									$sql_query_record = sprintf("SELECT * FROM  iscrizioni_newsletters WHERE  attivo='s' and id_cliente=18 and indirizzo_email LIKE %s",$db->qstr($indirizzo_email));
									$rs_query_record = $db->Execute($sql_query_record); //&$db
									$row=$rs_query_record->FetchRow();
									
									if($row){
										$conta_scart=$conta_scart+1;
									}else{
										$conta_ins=	$conta_ins+1;		
									
									$sql_ins_record = sprintf("INSERT INTO iscrizioni_newsletters 
									(indirizzo_email,data_iscrizione, data_conferma_iscrizione,id_cliente,attivo,invia_newsletter,sede ) VALUES (%s,%s,%s,%d,%s,%s,%s)",
									  $db->qstr($indirizzo_email),
										$db->qstr(date("Y-m-d H:i:s")),
										$db->qstr(date("Y-m-d H:i:s")),
										18, 
										$db->qstr('s'),
										$db->qstr('s'),
										$db->qstr('Lombardia')
										);
									echo $sql_ins_record;
									$rs_ins_record = $db->Execute($sql_ins_record); //&$db
									}							
							}
	        }
					//if($row==25)die;
	    }
	    fclose($handle);
	}
	echo "INS:".$conta_ins. " SCART:".$conta_scart;







	
 
 
 
?>