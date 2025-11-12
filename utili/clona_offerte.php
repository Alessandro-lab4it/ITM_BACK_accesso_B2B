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



$filename="elenco.csv";

$first=true;
$file_open = fopen($filename,"r");
$row=0;
while (($line = fgets($file_open)) !== false) {
    
    if($first){
        $first=false;
    }else{
        $dati=explode(";",$line);
        echo "OFF1:".$dati[0];
        echo " OFF2:".$dati[1]."\n";
        

        $query = "select * from offerte WHERE id_offerta=:id_offerta";
        $bind_param=array(":id_offerta"=>$dati[1]);
        $type_param=array(":id_offerta"=>PDO::PARAM_INT);

        $rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);
        if(count($rows)>0){
            $offerta=reset($rows);



            $query_update = "UPDATE offerte SET utente_modifica_record=:utente_modifica_record, 
            utente_ultima_revisione=:utente_ultima_revisione,
            data_ultima_revisione=NOW(),
            revisionata=1,  
            servizi_struttura=:servizi_struttura,
            servizi_camera=:servizi_camera,
            servizi_appartamento=:servizi_appartamento,
            promozioni=:promozioni,
            selezioni=:selezioni,
            qualita_prodotto=:qualita_prodotto,
            id_valle_riviera=:id_valle_riviera,
            des_struttura=:des_struttura,
            pay_off=:pay_off,
            titolo_social=:titolo_social
            WHERE id_offerta=:id_offerta";

            $bind_param=array(
                ":utente_modifica_record"=>'SYSTEM',
                ":utente_ultima_revisione"=>'SYSTEM',
                ":servizi_struttura"=>$offerta["servizi_struttura"],
                ":servizi_camera"=>$offerta["servizi_camera"],
                ":servizi_appartamento"=>$offerta["servizi_appartamento"],
                ":promozioni"=>$offerta["promozioni"],
                ":selezioni"=>$offerta["selezioni"],
                ":qualita_prodotto"=>$offerta["qualita_prodotto"],
                ":id_valle_riviera"=>$offerta["id_valle_riviera"],
                ":des_struttura"=>$offerta["des_struttura"],
                ":pay_off"=>$offerta["pay_off"],
                ":titolo_social"=>$offerta["titolo_social"],
                ":id_offerta"=>$dati[0]
            );
            $type_param=array(
                ":utente_modifica_record"=>PDO::PARAM_STR,
                ":utente_ultima_revisione"=>PDO::PARAM_STR,
                ":servizi_struttura"=>PDO::PARAM_STR,
                ":servizi_camera"=>PDO::PARAM_STR,
                ":servizi_appartamento"=>PDO::PARAM_STR,
                ":promozioni"=>PDO::PARAM_STR,
                ":selezioni"=>PDO::PARAM_STR,
                ":qualita_prodotto"=>PDO::PARAM_STR,
                ":id_valle_riviera"=>PDO::PARAM_STR,
                ":des_struttura"=>PDO::PARAM_STR,
                ":pay_off"=>PDO::PARAM_STR,
                ":titolo_social"=>PDO::PARAM_STR,
                ":id_offerta"=>PDO::PARAM_INT
            );
            
            ExecuteParamQuery($db,$query_update,$bind_param,$type_param);
            
            
        }

        

        
            
            
        
    }
}




