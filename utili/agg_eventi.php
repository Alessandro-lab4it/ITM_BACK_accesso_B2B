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




 
$db_hostname = "localhost";
$db_username = "root";
$db_password = "f843wfAwhfBs9C";
$db_database = "gestione_offerte";
$db_database_2 = "gestione_offerte_09_11_2023";
 

 try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {		
    echo "ERRORE 1";
    die;
}

try {
	$db2=new PDO( 'mysql:dbname='.$db_database_2.';host='.$db_hostname,$db_username,$db_password );
	$db2->exec("set names utf8");
	$db2->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
	echo "ERRORE 2";
    die;
}





$query = "select * from offerte where 1 ORDER BY id_offerta desc";
$bind_param=array();
$type_param=array();

$rows2=ExecuteParamQuery($db2,$query,$bind_param,$type_param);
foreach($rows2 as $row){
    $query = "update offerte set eventi_backup=:eventi_backup WHERE id_offerta=:id_offerta";

    $bind_param=array(
        ":eventi_backup"=>$row["eventi"],
        ":id_offerta"=>$row["id_offerta"]
    );
    $type_param=array(
        ":eventi_backup"=>PDO::PARAM_STR,
        ":id_offerta"=>PDO::PARAM_INT
    );
    ExecuteParamQuery($db,$query,$bind_param,$type_param);
    echo "ID OFFERTA:".$row["id_offerta"]." ".$row["eventi"];
    
    
}








