<?php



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


$query = "select id_offerta_cliente,servizio_top from offerte_cliente where id_cliente=10";

$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($query,$bind_param,$type_param);




echo "<table border='1'>";
echo "<tbody>";

foreach ($rows as $row) {
		/*$dopo=$row['servizio_top'];
		if (stristr($row['servizio_top'], 'Include NAVE GRATIS') !== false) {
				$dopo="";
		}else
		if (stristr($row['servizio_top'], 'Include volo') !== false) {
				$dopo="";
		}else
		if (stristr($row['servizio_top'], 'include') !== false) {
				$dopo="";
		}*/
		
		
		$order   = array("Include NAVE GRATIS", "Include volo", "Include","include","comprende","Comprende");
		$replace = "";
		
		$dopo = str_replace($order, $replace, $row['servizio_top']);
		
		echo "<tr>";
		echo "<td style='width:50%'>";
		echo "<strong>".$row['servizio_top']."</strong>";
		echo "</td>";
		echo "<td>";
		echo $dopo;
		echo "</td>";
		$bind_param=array(":servizio_top"=>$dopo,
											":id_offerta_cliente"=>$row['id_offerta_cliente']
								 );
					$type_param=array(":servizio_top"=>PDO::PARAM_STR,
													 ":id_offerta_cliente"=>PDO::PARAM_INT
		);
		$query_update = "UPDATE offerte_cliente SET servizio_top=:servizio_top WHERE id_offerta_cliente=:id_offerta_cliente";
		ExecuteParamQuery($query_update,$bind_param,$type_param);
				
}

echo "</tbody>";
echo "</table>";
