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


$query = "SELECT id_offerta_cliente,offerte_cliente.id_offerta,servizio_top,servizio_top_default FROM offerte_cliente  LEFT JOIN offerte ON offerte_cliente.id_offerta=offerte.id_offerta WHERE id_cliente=39 AND servizio_top_default IS NOT NULL AND servizio_top_default <>'' AND servizio_top=''";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);
foreach($rows as $row){
    
        $query_update = "UPDATE offerte_cliente SET servizio_top=:servizio_top WHERE id_offerta_cliente=:id_offerta_cliente";

        $bind_param=array(            
            ":servizio_top"=>$row["servizio_top_default"],
            ":id_offerta_cliente"=>$row["id_offerta_cliente"]
        );
        $type_param=array(
            ":servizio_top"=>PDO::PARAM_STR,
            ":id_offerta_cliente"=>PDO::PARAM_INT            
        );
        
        ExecuteParamQuery($db,$query_update,$bind_param,$type_param);
        
        echo "OFFERTA:".$row["id_offerta"]. "TOP:".$row["servizio_top_default"];
        
}


