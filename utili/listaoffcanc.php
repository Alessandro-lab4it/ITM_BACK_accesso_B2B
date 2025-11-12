<?php
ini_set('memory_limit', '-1');
set_time_limit (60000);

function DeleteOffertaCliente($id_offerta_cliente){
    $bind_param=array(":id_offerta_cliente"=>$id_offerta_cliente);
    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
	$query = "select * FROM offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";
    $rows2delete2=ExecuteParamQuery($query,$bind_param,$type_param);
    foreach($rows2delete2 as $tmp2){
        $bind_param=array(":id_img"=>$tmp2["id_img"]);
        $type_param=array(":id_img"=>PDO::PARAM_INT);

        $query = "DELETE from offerte_cliente_immagini_servizi WHERE id_img=:id_img ";		
        ExecuteParamQuery($query,$bind_param,$type_param);
    }
	

		
    $bind_param=array(":id_offerta_cliente"=>$id_offerta_cliente);
    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);
    $query = "DELETE from offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";		
    ExecuteParamQuery($query,$bind_param,$type_param);
		
    $bind_param=array(":id_offerta_cliente"=>$id_offerta_cliente);
    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
    $query = "DELETE from programmazione WHERE id_offerta_cliente=:id_offerta_cliente ";		
    ExecuteParamQuery($query,$bind_param,$type_param);        		


    $bind_param=array(":id_offerta_cliente"=>$id_offerta_cliente);
    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
    $query = "DELETE FROM offerte_cliente_immagini WHERE id_offerta_cliente=:id_offerta_cliente ";
    ExecuteParamQuery($query,$bind_param,$type_param);        		


    $bind_param=array(":id_offerta_cliente"=>$id_offerta_cliente);
    $type_param=array(":id_offerta_cliente"=>PDO::PARAM_INT);

		
    $query = "DELETE FROM offerte_cliente WHERE id_offerta_cliente=:id_offerta_cliente ";
    ExecuteParamQuery($query,$bind_param,$type_param);        		
}


function DeleteOfferta($id_offerta){
        
        $bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "DELETE from durate_soggiorno_offerta WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);


        
        $query = "DELETE from offerte_disponibilita WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);


        $query = "select * FROM offerte_immagini WHERE id_offerta=:id_offerta ";
    	$rows2delete2=ExecuteParamQuery($query,$bind_param,$type_param);
    	foreach($rows2delete2 as $tmp2){
			$bind_param=array(":id_img"=>$tmp2["id_img"]);
	    	$type_param=array(":id_img"=>PDO::PARAM_INT);

        	$query = "DELETE from offerte_immagini_servizi WHERE id_img=:id_img ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);
		}

        
	

		
		$bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "DELETE from offerte_immagini WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);


        $bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "DELETE from offerte_numero_persone WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);


        $bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "select * FROM offerte_tabelle_prezzi WHERE id_offerta=:id_offerta ";	
        $rows2delete=ExecuteParamQuery($query,$bind_param,$type_param);
        foreach($rows2delete as $tmp){
            $bind_param=array(":id_offerte_tabelle_prezzi"=>$tmp2["id_offerte_tabelle_prezzi"]);
	    	$type_param=array(":id_offerte_tabelle_prezzi"=>PDO::PARAM_INT);

        	$query = "DELETE from offerte_tabelle_prezzi WHERE id_offerte_tabelle_prezzi=:id_offerte_tabelle_prezzi ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);

            $query = "DELETE from offerte_riduzioni_supplementi WHERE id_offerte_tabelle_prezzi=:id_offerte_tabelle_prezzi ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);
            

            $query = "DELETE from offerte_tabelle_prezzi WHERE id_offerte_tabelle_prezzi=:id_offerte_tabelle_prezzi ";		
        	ExecuteParamQuery($query,$bind_param,$type_param);
        }
        

        $bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "DELETE from periodi_date_offerte WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);

        $query = "DELETE from prezzi WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);

        $query = "DELETE from prezzi_sistemazioni WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);


        $bind_param=array(":id_offerta"=>$id_offerta);
	    $type_param=array(":id_offerta"=>PDO::PARAM_INT);
        $query = "select offerte_cliente.id_offerta_cliente FROM offerte_cliente WHERE id_offerta=:id_offerta ";	
        $rows2delete=ExecuteParamQuery($query,$bind_param,$type_param);
        foreach($rows2delete as $tmp){
            DeleteOffertaCliente($tmp["id_offerta_cliente"]);
        }

        

        $query = "DELETE from offerte WHERE id_offerta=:id_offerta ";		
        ExecuteParamQuery($query,$bind_param,$type_param);

}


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


$query = "SELECT offerte.id_offerta,struttura, MIN(periodi_date_offerte.dal) as prima_data, MAX(periodi_date_offerte.al) as ultima_data, GROUP_CONCAT(DISTINCT(trasporti.nome_trasporto) SEPARATOR ',') as elenco_trasporti, trattamenti.descrizione_trattamento, offerte.id_trattamento FROM `offerte` LEFT JOIN periodi_date_offerte ON periodi_date_offerte.id_offerta=offerte.id_offerta LEFT JOIN trasporti_offerta ON trasporti_offerta.id_offerta=offerte.id_offerta LEFT JOIN trasporti ON trasporti.id_trasporto=trasporti_offerta.id_trasporto LEFT JOIN trattamenti ON trattamenti.id_trattamento=offerte.id_trattamento WHERE 1 GROUP BY id_offerta order by struttura,descrizione_trattamento,elenco_trasporti";

$bind_param=array();
$type_param=array();

$conta_cancellati=0;
$conta_cancellati1=0;
$rows=ExecuteParamQuery($query,$bind_param,$type_param);
echo "<table>";

$row_prec=false;
foreach($rows as $row){

    if($row_prec!==false){
        echo "<td>";
        if($row["struttura"]==$row_prec["struttura"] &&
           $row["elenco_trasporti"]==$row_prec["elenco_trasporti"] &&
           $row["descrizione_trattamento"]==$row_prec["descrizione_trattamento"] &&
           $row_prec["ultima_data"]<="2019-12-31"
           
        ){
            DeleteOfferta($row_prec["id_offerta"]);
            echo "CANCELLARE";
            $conta_cancellati++;
        }
        echo "</td>";
        

        echo "<td>";
        if($row["struttura"]==$row_prec["struttura"] &&
           $row["elenco_trasporti"]==$row_prec["elenco_trasporti"] &&
           $row["descrizione_trattamento"]==$row_prec["descrizione_trattamento"]
           
        ){
            echo "CANCELLARE";
            
            $conta_cancellati1++;
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "<tr>";
    echo "<td>";
    echo $row["id_offerta"];
    echo "</td>";
    echo "<td>";
    echo $row["struttura"];
    echo "</td>";
    echo "<td>";
    echo $row["prima_data"];
    echo "</td>";

    echo "<td>";
    echo $row["ultima_data"];
    echo "</td>";

    echo "<td>";
    echo $row["elenco_trasporti"];
    echo "</td>";

    echo "<td>";
    echo $row["descrizione_trattamento"];
    echo "</td>";

    
    
    $row_prec=$row;
}
if($row_prec!==false){
    echo "<td>";
    /*if($row["struttura"]==$row_prec["struttura"] &&
       $row["elenco_trasporti"]==$row_prec["elenco_trasporti"] &&
       $row["descrizione_trattamento"]==$row_prec["descrizione_trattamento"] &&
       $row_prec["ultima_data"]<="2019-12-31"
       
    ){
        echo "CANCELLARE";
        $conta_cancellati++;
        DeleteOfferta($row_prec["id_offerta"]);
    }*/
    echo "</td>";
    

    echo "<td>";
    /*if($row["struttura"]==$row_prec["struttura"] &&
       $row["elenco_trasporti"]==$row_prec["elenco_trasporti"] &&
       $row["descrizione_trattamento"]==$row_prec["descrizione_trattamento"]
       
    ){
        echo "CANCELLARE";        
        $conta_cancellati1++;
    }*/
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

echo "DA CANCELLARE:".$conta_cancellati."<br>";
echo "DA CANCELLARE1:".$conta_cancellati1."<br>";