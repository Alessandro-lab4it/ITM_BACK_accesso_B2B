<?php
ini_set('max_execution_time', 0); //0=NOLIMIT
ini_set('memory_limit', '-1');

function ExecuteParamQuery($query,$bind_param,$typeArray){
		global $db;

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




 if(stripos($_SERVER['HTTP_HOST'],"lab4it.local")!==false){
 	$db_hostname = "localhost";
 	//$db_hostname = "192.168.55.16;port=4040";
	//$db_hostname = "192.168.55.16";
 	$db_username = "root";
 	$db_password = "BFE468ujm";
 	$db_database = "gestione_offerte";
 }else{
	$db_hostname = "localhost";
	$db_username = "dbeurotours";
	$db_password = "30+ejn(Q0dK=MsF2GsIl[zn";
	$db_database = "gestione_offerte";
 }

 try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
		require_once($path_include."include/manutenzione.php");
    die;
}
$id_clienti=[7];

/*
$id_cliente=10; //Servizio viaggi
$id_cliente=36; //Carrefour viaggi
$id_cliente=35; //Iosiplustravel
$id_cliente=6; //Vantaggi Travel
$id_cliente=18; //AVacanze
*/
//$id_cliente=7; //Offerte

//MARE
/*
$id_tema=104; //Servizio viaggi
$id_tema=891; //Carrefour viaggi
$id_tema=825; //Iosiplustravel
$id_tema=80; //Vantaggi Travel
$id_tema=169; //AVacanze
$id_tema=1171; //Offerte
*/
//PACCHETTI VACANZE
/*$id_tema=115; //Servizio viaggi
$id_tema=896; //Carrefour viaggi
$id_tema=827; //Iosiplustravel
$id_tema=91; //Vantaggi Travel
$id_tema=174; //AVacanze*/
//$id_tema=1171; //Offerte non c'e' il pacchetti vacanze

//$portale_prenotazione=2;  //Nicolaus
//$portale_prenotazione=3;  //Opentur


/*$bind_param=array(":portale_prenotazione"=>$portale_prenotazione);
$type_param=array(":portale_prenotazione"=>PDO::PARAM_INT                                                                    );
$query = "select * from offerte where portale_prenotazione=:portale_prenotazione";
$rows=ExecuteParamQuery($query,$bind_param,$type_param);*/


$bind_param=array();
$type_param=array();
$query = "select offerte.*,MIN(periodi_date_offerte.dal) as prima_data,MAX(periodi_date_offerte.al) as ultima_data 
from offerte 
LEFT JOIN periodi_date_offerte ON periodi_date_offerte.id_offerta=offerte.id_offerta
where portale_prenotazione IN (5) GROUP BY offerte.id_offerta";

/*SELECT offerte.id_offerta,struttura,


GROUP_CONCAT(DISTINCT(trasporti.nome_trasporto) SEPARATOR ',') as elenco_trasporti

FROM `offerte` 
LEFT JOIN periodi_date_offerte ON periodi_date_offerte.id_offerta=offerte.id_offerta
LEFT JOIN trasporti_offerta ON trasporti_offerta.id_offerta=offerte.id_offerta
LEFT JOIN trasporti ON trasporti.id_trasporto=trasporti_offerta.id_trasporto
WHERE 1 GROUP BY id_offerta order by struttura*/
$rows=ExecuteParamQuery($query,$bind_param,$type_param);


foreach($id_clienti as $id_cliente){
    

        $id_tema=1260;



        echo date("h:i:s") . "\n"; 
        echo "<table border='1'>";
        echo "<tbody>";

        foreach ($rows as $row) {						
                
                echo "<tr>";

                echo "<td >";
                echo $row['id_offerta'];
                echo "</td>";
                echo "<td >";
                echo $row['struttura'];
                echo "</td>";
                echo "<td >";
                echo $row['mostra'];
                echo "</td>";

                $bind_param=array(
                                    ":id_offerta"=>$row["id_offerta"],
                                    ":id_cliente"=>$id_cliente,
                                    ":id_tema"=>$id_tema
                                );
                $type_param=array(
                                ":id_offerta"=>PDO::PARAM_INT,
                                ":id_cliente"=>PDO::PARAM_INT,                                                                    
                                ":id_tema"=>PDO::PARAM_INT                                                                    
                                
                            );
                $query = "select * from offerte_cliente where id_offerta=:id_offerta AND id_cliente=:id_cliente AND id_tema=:id_tema";
                $offerte_cliente=ExecuteParamQuery($query,$bind_param,$type_param);
                
                if(count($offerte_cliente)>0){
                    $offerta_cliente=reset($offerte_cliente);
                    
                    $bind_param=array(
                        ":id_offerta_cliente"=>$offerta_cliente["id_offerta_cliente"],
                        ":seo_url_cli"=>$row["seo_url"],
                        ":seo_enabled_cli"=>$row["seo_enabled"],
                        //":seo_title_cli"=>$row["seo_title"],
                        ":id_tema"=>$id_tema
                    );
                    $type_param=array(
                        ":id_offerta_cliente"=>PDO::PARAM_INT,
                        ":seo_url_cli"=>PDO::PARAM_STR,
                        ":seo_enabled_cli"=>PDO::PARAM_STR,
                        //":seo_title_cli"=>PDO::PARAM_STR,
                        ":id_tema"=>PDO::PARAM_INT                                                                                            
                    );
                    //,seo_title_cli=:seo_title_cli
                    $query = "update offerte_cliente SET mostra='s',id_tema=:id_tema,seo_url_cli=:seo_url_cli,seo_enabled_cli=:seo_enabled_cli WHERE id_offerta_cliente=:id_offerta_cliente";
                    ExecuteParamQuery($query,$bind_param,$type_param);
                    $id_offerta_cliente=$offerta_cliente["id_offerta_cliente"];

                }else{
                    $bind_param=array(
                        ":id_offerta"=>$row["id_offerta"],
                        ":id_tema"=>$id_tema,
                        ":seo_url_cli"=>$row["seo_url"],
                        ":seo_enabled_cli"=>$row["seo_enabled"],
                        ":seo_title_cli"=>$row["seo_title"],
                        ":id_cliente"=>$id_cliente
                    );
                    $type_param=array(
                        ":id_offerta"=>PDO::PARAM_INT,
                        ":id_tema"=>PDO::PARAM_INT,
                        ":seo_url_cli"=>PDO::PARAM_STR,
                        ":seo_enabled_cli"=>PDO::PARAM_STR,
                        ":seo_title_cli"=>PDO::PARAM_STR,
                        ":id_cliente"=>PDO::PARAM_INT
                    );
                    
                    $query = "INSERT INTO offerte_cliente (id_cliente,id_offerta,mostra,id_tema,seo_url_cli,seo_enabled_cli,seo_title_cli) VALUES (:id_cliente,:id_offerta,'s',:id_tema,:seo_url_cli,:seo_enabled_cli,:seo_title_cli)";
                    ExecuteParamQuery($query,$bind_param,$type_param);
                    $id_offerta_cliente = $db->lastInsertId();
                    
                }
                echo "<td >"; 
                echo $id_offerta_cliente;
                echo "</td >";
                echo "<td >"; 
                echo $id_tema;
                echo "</td >";
                echo "<td >";
                echo $row["ultima_data"];
                echo "</td >";
                echo "<td >";
                echo $row["seo_url"];
                echo "</td >";

                
                $bind_param=array(
                    ":id_offerta_cliente"=>$id_offerta_cliente                
                );
                $type_param=array(
                    ":id_offerta_cliente"=>PDO::PARAM_INT                
                );
                $query = "select * from programmazione where id_offerta_cliente=:id_offerta_cliente";
                $prgs=ExecuteParamQuery($query,$bind_param,$type_param);
                if(count($prgs)>0){

                    $prg=reset($prgs);
                    $bind_param=array(
                        //"prenota_dal"=>$row["prima_data"],
                        "prenota_al"=>$row["ultima_data"],
                        ":id_programmazione"=>$prg["id_programmazione"]                
                    );
                    $type_param=array(
                        //"prenota_dal"=>PDO::PARAM_STR,                
                        "prenota_al"=>PDO::PARAM_STR,                
                        ":id_programmazione"=>PDO::PARAM_INT                
                    );
                    
                    $query = "update programmazione SET prenota_dal=NOW(),prenota_al=:prenota_al,scadenza_fine_mese='s',mostra_scadenza='s' WHERE id_programmazione=:id_programmazione";
                    
                    ExecuteParamQuery($query,$bind_param,$type_param);            
                }else{

                    if($row["ultima_data"]!=""){

                    $bind_param=array(
                        //"prenota_dal"=>$row["prima_data"],
                        "prenota_al"=>$row["ultima_data"],
                        ":id_offerta_cliente"=>$id_offerta_cliente                
                    );
                    $type_param=array(
                        //"prenota_dal"=>PDO::PARAM_STR,                
                        "prenota_al"=>PDO::PARAM_STR,                
                        ":id_offerta_cliente"=>PDO::PARAM_INT                
                    );
                    $query = "INSERT INTO programmazione (prenota_dal,prenota_al,scadenza_fine_mese,mostra_scadenza,id_offerta_cliente) VALUES (NOW(),:prenota_al,'s','s',:id_offerta_cliente)";
                    ExecuteParamQuery($query,$bind_param,$type_param);
		    }
                }

                
                
                echo "</tr>";		
                        
        }

        echo "</tbody>";
        echo "</table>";
        echo date("h:i:s") . "\n"; 

} //id_cliente
