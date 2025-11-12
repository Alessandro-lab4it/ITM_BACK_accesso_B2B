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





/*

$query = "select * from offerte_cliente LEFT JOIN offerte ON offerte.id_offerta=offerte_cliente.id_offerta WHERE offerte.id_offerta IS NULL";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI OFFERTE CLIENTE ORFANI:".count($rows);

foreach($rows as $row){
    
    $query_delete = "DELETE FROM offerte_cliente  WHERE id_offerta_cliente=:id_offerta_cliente";
    $bind_param=array(":id_offerta_cliente"=>$row['id_offerta_cliente']);
	$type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);
    echo "ELIMINO:".$row['id_offerta_cliente']."\n";
    ExecuteParamQuery($db,$query_delete,$bind_param,$type_param);
}
*/
/*
$query = "select banner_pagina.id_banner,banner_pagina.id_pagina,banner.id_banner as id_banner_1 from banner_pagina LEFT JOIN banner ON banner_pagina.id_banner=banner.id_banner WHERE banner.id_banner IS NULL";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI BANNER PAGINA ORFANI:".count($rows);

foreach($rows as $row){
    
    $query_delete = "DELETE FROM banner_pagina WHERE id_banner=:id_banner";
    $bind_param=array(":id_banner"=>$row['id_banner']);
	$type_param=array(":id_banner"=>PDO::PARAM_INT);
    echo "ELIMINO BANNER PAGINA:".$row['id_banner']."\n";
    ExecuteParamQuery($db,$query_delete,$bind_param,$type_param);
}
*/

/*
$query = "select * from immagini_banner LEFT JOIN banner ON immagini_banner.id_banner=banner.id_banner WHERE banner.id_banner IS NULL";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI immagini_banner ORFANI:".count($rows);

foreach($rows as $row){
    
    $query_delete = "DELETE FROM immagini_banner WHERE id_immagine_banner=:id_immagine_banner";
    $bind_param=array(":id_immagine_banner"=>$row['id_immagine_banner']);
	$type_param=array(":id_immagine_banner"=>PDO::PARAM_INT);
    echo "ELIMINO immagini_banner:".$row['id_immagine_banner']."\n";
    ExecuteParamQuery($db,$query_delete,$bind_param,$type_param);
}
*/

/*$query = "SELECT * FROM `durate_soggiorno_offerta` LEFT JOIN offerte ON durate_soggiorno_offerta.id_offerta=offerte.id_offerta WHERE offerte.id_offerta IS NULL";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI durate_soggiorno_offerta ORFANI:".count($rows);

foreach($rows as $row){
    
    $query_delete = "DELETE FROM durate_soggiorno_offerta WHERE id_durata_soggiorno_offerta=:id_durata_soggiorno_offerta";
    $bind_param=array(":id_durata_soggiorno_offerta"=>$row['id_durata_soggiorno_offerta']);
	$type_param=array(":id_durata_soggiorno_offerta"=>PDO::PARAM_INT);
    echo "ELIMINO durate_soggiorno_offerta:".$row['id_durata_soggiorno_offerta']."\n";
    ExecuteParamQuery($db,$query_delete,$bind_param,$type_param);
}

*/



$query = "select * from offerte_cliente_immagini LEFT JOIN offerte_cliente ON offerte_cliente_immagini.id_offerta_cliente=offerte_cliente.id_offerta_cliente WHERE offerte_cliente.id_offerta_cliente IS NULL";
$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($db,$query,$bind_param,$type_param);

echo "TROVATI offerte_cliente_immagini ORFANI:".count($rows);

foreach($rows as $row){
    
    $query_delete = "DELETE FROM offerte_cliente_immagini  WHERE id_img=:id_img";
    $bind_param=array(":id_img"=>$row['id_img']);
	$type_param=array(":id_img"=>PDO::PARAM_INT);
    echo "ELIMINO:".$row['id_img']."\n";
    ExecuteParamQuery($db,$query_delete,$bind_param,$type_param);
}