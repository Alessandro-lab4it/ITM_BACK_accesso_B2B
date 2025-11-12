<?php
ini_set('memory_limit', '-1');
set_time_limit (60000);


function ExecuteParamQuery($query,$bind_param,$typeArray){
		global $db;

		$stmt = $db->prepare($query);
		foreach ($bind_param as $key => $value) {
				$stmt->bindParam($key, $bind_param[$key], $typeArray[$key]);
		}
		if ($stmt->execute()){

		}else{
			echo "\nPDOStatement::errorInfo():\n";
			$arr = $stmt->errorInfo();
			print_r($arr);
			/*echo "errore: <br>";
			var_dump($query);
			echo "<br>";
			var_dump($bind_param);
			echo "<br>";
			var_dump($typeArray);
			echo "<br>";
			$stmt->debugDumpParams();*/
			die;
		}
		$rows=$stmt->fetchAll();
		return $rows;

}





	$db_hostname = "localhost";
	$db_username = "dbeurotours";
	$db_password = "30+ejn(Q0dK=MsF2GsIl[zn";
	$db_database = "gestione_offerte";


 try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
	
    die;
}


$query = "select * from clienti WHERE id_cliente NOT IN (6,7,10,18,30,35,36,37)";

$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($query,$bind_param,$type_param);

foreach($rows as $row){
    echo "ID:".$row["id_cliente"]." ".$row["intestazione"]."\n";
    
    $bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
    
	echo "BANNER\n";
    $query = "select * FROM banner WHERE id_cliente=:id_cliente ";
    $rows2delete=ExecuteParamQuery($query,$bind_param,$type_param);
    foreach($rows2delete as $tmp){
        $bind_param=array(":id_banner"=>$tmp["id_banner"]);
	    $type_param=array(":id_banner"=>PDO::PARAM_INT);
        $query = "DELETE from banner_pagina WHERE id_banner=:id_banner ";
        ExecuteParamQuery($query,$bind_param,$type_param);
        $query = "DELETE from immagini_banner WHERE id_banner=:id_banner ";
        ExecuteParamQuery($query,$bind_param,$type_param);
    }
    $bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
        
    $query = "DELETE from banner WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);


    $query = "DELETE from codici_promozionali_cliente WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);

	$query = "DELETE from gadget WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);

	echo "OFFERTE CLIENTE\n";
	$bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
	$query = "select * FROM offerte_cliente WHERE id_cliente=:id_cliente ";
    $rows2delete=ExecuteParamQuery($query,$bind_param,$type_param);
    foreach($rows2delete as $tmp){
        $bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		echo "OFFERTE CLIENTE 1:".$tmp["id_offerta_cliente"]."\n";
		$query = "select * FROM offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";
    	$rows2delete2=ExecuteParamQuery($query,$bind_param,$type_param);
    	foreach($rows2delete2 as $tmp2){
			$bind_param=array(":id_img"=>$tmp2["id_img"]);
	    	$type_param=array(":id_img"=>PDO::PARAM_INT);

        	$query = "DELETE from offerte_cliente_immagini_servizi WHERE id_img=:id_img ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);
		}
	

		echo "OFFERTE CLIENTE 2\n";
		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);
        $query = "DELETE from offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";		
        ExecuteParamQuery($query,$bind_param,$type_param);
		
		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		echo "OFFERTE CLIENTE 3\n";
        $query = "DELETE from programmazione WHERE id_offerta_cliente=:id_offerta_cliente ";		
        ExecuteParamQuery($query,$bind_param,$type_param);        		
    }

	echo "OFFERTE CLIENTE 4\n";
	$bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
    $query = "DELETE from pagine_cliente WHERE id_cliente=:id_cliente ";		
    ExecuteParamQuery($query,$bind_param,$type_param);

	$bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
	$query = "DELETE from offerte_cliente WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);


	$bind_param=array(":id_cliente"=>$row["id_cliente"]);
	$type_param=array(":id_cliente"=>PDO::PARAM_INT);
	$query = "DELETE from temi_cliente WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);


	$query = "DELETE from clienti WHERE id_cliente=:id_cliente";
    ExecuteParamQuery($query,$bind_param,$type_param);
}


//Cancella vecchie offerte cliente
/*
	echo "OFFERTE CLIENTE VECCHIE\n";
	$bind_param=array();
	$type_param=array();
	$query = "select offerte_cliente.id_offerta_cliente FROM offerte_cliente LEFT JOIN programmazione ON programmazione.id_offerta_cliente = offerte_cliente.id_offerta_cliente WHERE programmazione.prenota_al<='2018-12-31' OR programmazione.prenota_al IS NULL";
	


    $rows2delete=ExecuteParamQuery($query,$bind_param,$type_param);
    foreach($rows2delete as $tmp){
        $bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		echo "OFFERTE CLIENTE 1:".$tmp["id_offerta_cliente"]."\n";
		$query = "select * FROM offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";
    	$rows2delete2=ExecuteParamQuery($query,$bind_param,$type_param);
    	foreach($rows2delete2 as $tmp2){
			$bind_param=array(":id_img"=>$tmp2["id_img"]);
	    	$type_param=array(":id_img"=>PDO::PARAM_INT);

        	$query = "DELETE from offerte_cliente_immagini_servizi WHERE id_img=:id_img ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);
		}
	

		echo "OFFERTE CLIENTE 2\n";
		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);
        $query = "DELETE from offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";		
        ExecuteParamQuery($query,$bind_param,$type_param);
		
		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		echo "OFFERTE CLIENTE 3\n";
        $query = "DELETE from programmazione WHERE id_offerta_cliente=:id_offerta_cliente ";		
        ExecuteParamQuery($query,$bind_param,$type_param);        		


		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
		$query = "DELETE FROM offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";
		ExecuteParamQuery($query,$bind_param,$type_param);        		


		$bind_param=array(":id_offerta_cliente"=>$tmp["id_offerta_cliente"]);
	    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
		$query = "DELETE FROM offerte_cliente WHERE id_offerta_cliente=:id_offerta_cliente ";
		ExecuteParamQuery($query,$bind_param,$type_param);        		
    }

	*/