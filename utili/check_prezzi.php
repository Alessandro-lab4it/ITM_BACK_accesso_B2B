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


$bind_param=array();
$type_param=array();
$query = "SELECT * FROM offerte WHERE buchbar_contratto_al>NOW()";
$offerte=ExecuteParamQuery($query,$bind_param,$type_param);
$conta=0;
foreach ($offerte as $offerta) {
	
	$bind_param=array(":id_offerta"=>$offerta["id_offerta"]);												 
	$type_param=array(":id_offerta"=>PDO::PARAM_INT);		
												
	$query = "SELECT id_durata_soggiorno,tab FROM periodi_date_offerte where id_offerta=:id_offerta GROUP BY id_durata_soggiorno,tab";
	$check_periodi=ExecuteParamQuery($query,$bind_param,$type_param);
	

	$query = "SELECT * FROM prezzi  WHERE id_offerta=:id_offerta ";
	$rows=ExecuteParamQuery($query,$bind_param,$type_param);
	$errore=false;
	foreach ($rows as $row) {

		$trovato=false;

		foreach ($check_periodi as $value) {
			
			if($value["id_durata_soggiorno"]==$row["id_durata_soggiorno"] &&
			   $value["tab"]==$row["tab"]){				
				$trovato=true;
			}

		}
		if($trovato==false){
			/*echo $value["id_durata_soggiorno"]."=".$row["id_durata_soggiorno"]." ".
			   $value["tab"]." ".$row["tab"]."<br>";*/
			$errore=true;			
		}

	}
	if($errore){			
		echo $offerta["id_offerta"]."<br>";			
		$conta++;
	}

/*	$bind_param=array(":id_offerta"=>$id_offerta,":tab"=>$tab);												 
	$type_param=array(":id_offerta"=>PDO::PARAM_INT,":tab"=>PDO::PARAM_INT);		*/
}
echo "ERRORI:".$conta;






?>





