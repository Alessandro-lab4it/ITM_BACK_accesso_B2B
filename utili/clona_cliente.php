<?php



function ExecuteParamQuery($db,$query,$bind_param,$typeArray){
		

		$stmt = $db->prepare($query);
		foreach ($bind_param as $key => $value) {
				$stmt->bindParam($key, $bind_param[$key], $typeArray[$key]);
		}
		if ($stmt->execute()){

		}else{
			echo "errore: <br>";
			var_dump($query);
			echo "<br>";
			var_dump($bind_param);
			echo "<br>";
			var_dump($typeArray);
			echo "<br>";
			$stmt->debugDumpParams();
			die;
		}
		$rows=$stmt->fetchAll();
		return $rows;

}




 
$db_hostname = "mysql.eurotoursitalia.it";
$db_username = "serverinsert";
$db_password = "39d|jR(2ls0A=2nV#bRfPl4";
$db_database = "gestione_offerte";


 

 try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {		
    echo "ERRORE 1".var_export($e,true);
    die;
}







$query = "SELECT offerte.id_offerta,
offerte.struttura,
offerte.id_macrotema,
offerte.seo_url,
offerte.seo_enabled,
offerte.seo_title,
offerte_cliente.servizio_top,
offerte_cliente.psvno_eta,
offerte_cliente.psvno_list,
categorie.descrizione_categoria,
tipologie.descrizione_tipologia,
localita.descrizione_localita,
province.descrizione_provincia,
regioni.descrizione_regione,
stati.descrizione_stato,
macrotemi.titolo_tema as mt,
temi_cliente.titolo_tema,
booking_portal.descrizione,
offerte.codice_prenotazione,
offerte.psvno_eta,
offerte.season,
programmazione.prenota_dal,
programmazione.prenota_al,
offerte.buchbar_contratto_dal,
offerte.buchbar_contratto_al,
offerte.aggiorna_tabella_prezzi,
offerte.aggiorna_scheda,
offerte.mostra,
offerte.stato_mostra_no,
offerte.tipo_scheda,
produttori.descrizione_produttore,
offerte.pay_off,
offerte.utente_caricamento_record,
offerte.data_caricamento_record,
offerte.data_modifica_record,
offerte.utente_modifica_record,
clienti.intestazione,
selezioni.id_selezione,
offerte.selezioni,
selezioni.descrizione_selezione,
offerte.accendi_se_presente_deal,
offerte.inibisci_accensione_automatica_temi
FROM
offerte_cliente
LEFT JOIN offerte ON offerte.id_offerta = offerte_cliente.id_offerta
LEFT JOIN programmazione ON programmazione.id_offerta_cliente = offerte_cliente.id_offerta_cliente
LEFT JOIN temi_cliente ON temi_cliente.id_tema = offerte_cliente.id_tema
LEFT JOIN booking_portal ON booking_portal.id_portale_prenotazione = offerte.portale_prenotazione
LEFT JOIN localita ON localita.id_localita = offerte.id_localita
LEFT JOIN produttori ON produttori.id_produttore = offerte.id_produttore
LEFT JOIN clienti ON clienti.id_cliente = temi_cliente.id_cliente
LEFT JOIN stati ON localita.id_stato = stati.id_stato
LEFT JOIN regioni ON localita.id_regione = regioni.id_regione
LEFT JOIN province ON localita.id_provincia = province.id_provincia
LEFT JOIN categorie ON offerte.id_categoria = categorie.id_categoria
LEFt JOIN tipologie ON offerte.id_tipologia  =tipologie.id_tipologia
LEFT JOIN macrotemi ON offerte.id_macrotema = macrotemi.id_macrotema
LEFT JOIN selezioni ON offerte.selezioni = selezioni.id_selezione
WHERE
    programmazione.prenota_dal <= NOW() AND programmazione.prenota_al >= NOW() AND offerte.mostra = 's' AND offerte_cliente.mostra = 's' AND clienti.id_cliente = 10

ORDER BY
offerte.struttura ASC";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI OFFERTE CLIENTE SERVIZIO VIAGGI:".count($rows);
$non_trovate=0;
foreach($rows as $row){

    

    $bind_param=array();
    $type_param=array();
    $query_singola="SELECT * from offerte_cliente WHERE id_offerta=".$row["id_offerta"]." AND id_cliente=39";
    $attive=ExecuteParamQuery($db,$query_singola,$bind_param,$type_param);
    if(count($attive)==0){
        echo "ID OFFERTA:".$row["id_offerta"]." NON TROVATA\n";

        $id_cliente=39;
        $query = "select temi_cliente.id_tema, temi_cliente.id_cliente,temi_cliente.titolo_tema,clienti.intestazione  from temi_cliente 
                      left join temi_cliente_macrotemi ON temi_cliente.id_tema = temi_cliente_macrotemi.id_tema
                      left join clienti ON temi_cliente.id_cliente = clienti.id_cliente
                      where tema_attivo='s' and tema_finto='n' and temi_cliente.id_cliente=:id_cliente and id_macrotema=:id_macrotema";

          $bind_param = array(
            ":id_cliente" => $id_cliente,
            ":id_macrotema" => $row["id_macrotema"]
          );
          $type_param = array(
            ":id_cliente" => PDO::PARAM_INT,
            ":id_macrotema" => PDO::PARAM_INT
          );

        $temi_cliente = ExecuteParamQuery($db,$query, $bind_param, $type_param);
        if (count($temi_cliente) > 0) {
            $id_tema = $temi_cliente[0]["id_tema"];

            echo "TEMA:".$id_tema;
            $bind_param = array(
                ":id_offerta" => $row["id_offerta"],
                ":id_tema" => $id_tema,
                ":seo_url_cli" => $row["seo_url"],
                ":seo_enabled_cli" => $row["seo_enabled"],
                ":seo_title_cli" => $row["seo_title"],
                ":servizio_top"=>$row["servizio_top"],
                ":psvno_eta"=>$row["psvno_eta"],
                ":psvno_list"=>$row["psvno_list"],
                ":id_cliente" => $id_cliente
              );
              $type_param = array(
                ":id_offerta" => PDO::PARAM_INT,
                ":id_tema" => PDO::PARAM_INT,
                ":seo_url_cli" => PDO::PARAM_STR,
                ":seo_enabled_cli" => PDO::PARAM_STR,
                ":seo_title_cli" => PDO::PARAM_STR,
                ":servizio_top"=>PDO::PARAM_STR,
                ":psvno_eta"=>PDO::PARAM_STR,
                ":psvno_list"=>PDO::PARAM_STR,
                ":id_cliente" => PDO::PARAM_INT
              );
      
              $query = "INSERT INTO offerte_cliente (id_cliente,id_offerta,mostra,id_tema,seo_url_cli,seo_enabled_cli,seo_title_cli,psvno_eta,psvno_list,servizio_top) VALUES (:id_cliente,:id_offerta,'s',:id_tema,:seo_url_cli,:seo_enabled_cli,:seo_title_cli,:psvno_eta,:psvno_list,:servizio_top)";
              ExecuteParamQuery($db,$query, $bind_param, $type_param);        
              $id_offerta_cliente = $db->lastInsertId();

              $bind_param = array(
                "prenota_dal"=>$row["prenota_dal"],
                "prenota_al" => $row["prenota_al"],
                ":id_offerta_cliente" => $id_offerta_cliente
              );
              $type_param = array(
                "prenota_dal"=>PDO::PARAM_STR,                
                "prenota_al" => PDO::PARAM_STR,
                ":id_offerta_cliente" => PDO::PARAM_INT
              );
              $query = "INSERT INTO programmazione (prenota_dal,prenota_al,scadenza_fine_mese,mostra_scadenza,id_offerta_cliente) VALUES (:prenota_dal,:prenota_al,'s','s',:id_offerta_cliente)";
              ExecuteParamQuery($db,$query, $bind_param, $type_param);
              echo "OFF CLIENTE:".$id_offerta_cliente;
              
        } else {
            echo "TEMA NON TROVATO";
            
        }
        $non_trovate++;
    }else{

    }
        
}
echo "NON TROVATE:".$non_trovate;

