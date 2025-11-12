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


/*$query = "select * from prezzi where id_offerta>16000";
$query = "select * from prezzi where id_offerta=18038 or id_offerta=18004";*/

$query = "select * from prezzi where id_offerta=18038";
$query = "select * from prezzi where 1";

$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($query,$bind_param,$type_param);



echo date("h:i:s") . "\n"; 

echo "<table border='1'>";
echo "<tbody>";

foreach ($rows as $row) {
		
		
		
		
		echo "<tr>";

		echo "<td style='width:50%'>";
		echo $row['id_prezzo'];
		echo "</td>";
		echo "<td style='width:50%'>";
		echo $row['id_offerta'];
		echo "</td>";
		echo "<td>";
		echo $row['id_sistemazione'];
		echo "</td>";
		echo "<td>";
		echo $row['tab'];
		echo "</td>";
		echo "<td>";
		echo $row['id_prezzi_sistemazioni'];
		echo "</td>";
		$bind_param=array(":id_offerta"=>$row['id_offerta'],
						  ":id_sistemazione"=>$row['id_sistemazione'],
						  ":tab"=>$row['tab']
					     );
		$type_param=array(":id_offerta"=>PDO::PARAM_INT,
						  ":id_sistemazione"=>PDO::PARAM_INT,
						  ":tab"=>PDO::PARAM_INT
													 
		);

		$query = "SELECT * FROM prezzi_sistemazioni WHERE id_offerta=:id_offerta AND id_sistemazione=:id_sistemazione AND id_tab=:tab";
		$prezzi_sistemazioni=ExecuteParamQuery($query,$bind_param,$type_param);
		if(count($prezzi_sistemazioni)>0){
			$single_prezzi_sistemazioni=reset($prezzi_sistemazioni);			
			$id_prezzi_sistemazioni=$single_prezzi_sistemazioni['id_prezzi_sistemazioni'];			
		}else{
			
			$bind_param=array(":id_offerta"=>$row['id_offerta'],
						  ":id_sistemazione"=>$row['id_sistemazione']						  
					     );
			$type_param=array(":id_offerta"=>PDO::PARAM_INT,
						  ":id_sistemazione"=>PDO::PARAM_INT						  													 
			);
			$query = "SELECT * FROM order_sistemazioni WHERE id_offerta=:id_offerta AND id_sistemazione=:id_sistemazione";
										
			$search_orders=ExecuteParamQuery($query,$bind_param,$type_param);
			if(count($search_orders)>0){
				$search_order=reset($search_orders);	
				$old_order=$search_order["order"];
				$old_id_note_sistemazioni=$search_order["id_note_sistemazioni"];
			}else{
				$old_order=0;
				$old_id_note_sistemazioni=0;
			}
				
				


			$bind_param=array(":id_offerta"=>$row['id_offerta'],
					  ":id_sistemazione"=>$row['id_sistemazione'],
					  ":tab"=>$row['tab'],
					  ":order"=>$old_order,
					  ":id_note_sistemazioni"=>$old_id_note_sistemazioni
				     );
			$type_param=array(":id_offerta"=>PDO::PARAM_INT,
							  ":id_sistemazione"=>PDO::PARAM_INT,
							  ":tab"=>PDO::PARAM_INT,
							  ":order"=>PDO::PARAM_INT,
							  ":id_note_sistemazioni"=>PDO::PARAM_INT
														 
			);
				$query = "INSERT INTO prezzi_sistemazioni(id_offerta, id_sistemazione,id_tab,`order`,id_note_sistemazioni) VALUES (:id_offerta,:id_sistemazione,:tab,:order,:id_note_sistemazioni)";			
				ExecuteParamQuery($query,$bind_param,$type_param);
				$id_prezzi_sistemazioni= $db->lastInsertId();		
				echo "<td>";
				echo "NEW:".$id_prezzi_sistemazioni;
				echo "</td>";				
			
						
		}
		if($id_prezzi_sistemazioni!=$row['id_prezzi_sistemazioni']){
			$bind_param=array(":id_prezzi_sistemazioni"=>$id_prezzi_sistemazioni,
						  ":id_prezzo"=>$row['id_prezzo']						  
					     );
			$type_param=array(":id_prezzi_sistemazioni"=>PDO::PARAM_INT,
							  ":id_prezzo"=>PDO::PARAM_INT							  
														 
			);
			$query = "UPDATE prezzi SET id_prezzi_sistemazioni=:id_prezzi_sistemazioni WHERE id_prezzo=:id_prezzo";			
			ExecuteParamQuery($query,$bind_param,$type_param);
		}
		echo "</tr>";		
				
}

echo "</tbody>";
echo "</table>";
echo date("h:i:s") . "\n"; 