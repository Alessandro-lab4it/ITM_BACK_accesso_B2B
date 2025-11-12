<?php
ini_set('max_execution_time', 0); //0=NOLIMIT
ini_set('memory_limit', '-1');

require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/PHPMailer.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/Exception.php");
require ("/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/gestione/Classes/PHPMailer/SMTP.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

function ExecuteParamQuery($query, $bind_param, $typeArray)
{
  global $db;

  $stmt = $db->prepare($query);
  foreach ($bind_param as $key => $value) {
    $stmt->bindParam($key, $bind_param[$key], $typeArray[$key]);
  }
  if ($stmt->execute()) {
  } else {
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
  $rows = $stmt->fetchAll();
  return $rows;
}




if (stripos($_SERVER['HTTP_HOST'], "lab4it.local") !== false) {
  $db_hostname = "localhost";
  //$db_hostname = "192.168.55.16;port=4040";
  //$db_hostname = "192.168.55.16";
  $db_username = "root";
  $db_password = "BFE468ujm";
  $db_database = "gestione_offerte";
} else {
  $db_hostname = "localhost";
  $db_username = "dbeurotours";
  $db_password = "30+ejn(Q0dK=MsF2GsIl[zn";
  $db_database = "gestione_offerte";
}

try {
  $db = new PDO('mysql:dbname=' . $db_database . ';host=' . $db_hostname, $db_username, $db_password);
  $db->exec("set names utf8");
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
  require_once($path_include . "include/manutenzione.php");
  die;
}
$id_clienti = [10, 35, 6, 18, 7,38,39];




$bind_param = array();
$type_param = array();
$query = "select offerte.*,MIN(periodi_date_offerte.dal) as prima_data,MAX(periodi_date_offerte.al) as ultima_data 
from offerte 
LEFT JOIN periodi_date_offerte ON periodi_date_offerte.id_offerta=offerte.id_offerta
where portale_prenotazione IN (2,3)  GROUP BY offerte.id_offerta";

//AND offerte.id_produttore<>90
//AND offerte.id_produttore<>90
//90 Hotel Turist
//49 Veratour
//26 IGV


$rows = ExecuteParamQuery($query, $bind_param, $type_param);


/*
20/03/2024 
Non accendo più nel tema pacchetti vacanze
*/
$errori="";
foreach ($id_clienti as $id_cliente) {
  for ($listatema = 1; $listatema <= 1; $listatema++) {

    echo date("h:i:s") . "\n";
    echo "<table border='1'>";
    echo "<tbody>";

    foreach ($rows as $row) {
      if ($row["inibisci_accensione_automatica_temi"] == "1"){
        
        
        

        $errore=$row['id_offerta']." ".$row['struttura']." inibisci_accensione_automatica_temi\n";
        $found = strpos($errori, $errore);
        if($found===false){
          $errori.=$errore;
        }


        continue;
      } 
      if ($listatema == 1) {
        /*if ($id_cliente == 7) {
          switch ($row["id_produttore"]) {
            case 36:
            case 48:
              $id_tema = 327;
              break;
            case 26:
              $id_tema = 1264;
              break;
            case 49:
              $id_tema = 637;
              break;
            case 90:
              $id_tema = 1200;
              break;
            default:
              $errore=$row['id_offerta']." ".$row['struttura']." manca produttore\n";
              $found = strpos($errori, $errore);
              if($found===false){
                $errori.=$errore;
              }
              continue;
              break;
          }
        } else {*/
          $query = "select temi_cliente.id_tema, temi_cliente.id_cliente,temi_cliente.titolo_tema,clienti.intestazione  from temi_cliente 
                      left join temi_cliente_macrotemi ON temi_cliente.id_tema = temi_cliente_macrotemi.id_tema
                      left join clienti ON temi_cliente.id_cliente = clienti.id_cliente
                      where tema_attivo='s' and tema_finto='n' and temi_cliente.id_cliente=:id_cliente and id_macrotema=:id_macrotema";

          $bind_param = array(
            ":id_cliente" => $id_cliente,
            ":id_macrotema" => $row["id_macrotema"]
          );
          $type_param = array(
            ":id_cliente" => PDO::PARAM_INT,
            ":id_macrotema" => PDO::PARAM_INT
          );

          $temi_cliente = ExecuteParamQuery($query, $bind_param, $type_param);
          if (count($temi_cliente) > 0) {
            $id_tema = $temi_cliente[0]["id_tema"];
          } else {
            $errore=$row['id_offerta']." ".$row['struttura']." manca macrotema\n";
            $found = strpos($errori, $errore);
            if($found===false){
              $errori.=$errore;
            }
            continue;
            /*switch ($id_cliente) { //MARE
              case 10:
                $id_tema = 104;
                break;
              case 36:
                $id_tema = 891;
                break;
              case 35:
                $id_tema = 825;
                break;
              case 6:
                $id_tema = 80;
                break;
              case 18:
                $id_tema = 169;
                break;
            }*/
          }
        //}


      } else {

        //PACCHETTTI VACANZE
        switch ($id_cliente) {
          case 10:
            $id_tema = 115;
            break;
          case 36:
            $id_tema = 896;
            break;
          case 35:
            $id_tema = 827;
            break;
          case 6:
            $id_tema = 91;
            break;
          case 18:
            $id_tema = 174;
            break;
          case 38:
            $id_tema = 1298;
            break;
          case 7:
            $id_tema = 1198;                          
            break;
          case 39: //Conad Viaggi
            $id_tema = 1373;                          
            break;
        }
      }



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

      $bind_param = array(
        ":id_offerta" => $row["id_offerta"],
        ":id_cliente" => $id_cliente,
        ":id_tema" => $id_tema
      );
      $type_param = array(
        ":id_offerta" => PDO::PARAM_INT,
        ":id_cliente" => PDO::PARAM_INT,
        ":id_tema" => PDO::PARAM_INT

      );
      $query = "select * from offerte_cliente where id_offerta=:id_offerta AND id_cliente=:id_cliente AND id_tema=:id_tema";
      $offerte_cliente = ExecuteParamQuery($query, $bind_param, $type_param);

      if (count($offerte_cliente) > 0) {
        $offerta_cliente = reset($offerte_cliente);

        $bind_param = array(
          ":id_offerta_cliente" => $offerta_cliente["id_offerta_cliente"],
          ":seo_url_cli" => $row["seo_url"],
          ":seo_enabled_cli" => $row["seo_enabled"],
          //":seo_title_cli" => $row["seo_title"],
          ":id_tema" => $id_tema
        );
        $type_param = array(
          ":id_offerta_cliente" => PDO::PARAM_INT,
          ":seo_url_cli" => PDO::PARAM_STR,
          ":seo_enabled_cli" => PDO::PARAM_STR,
          //":seo_title_cli" => PDO::PARAM_STR,
          ":id_tema" => PDO::PARAM_INT
        );
        //,seo_title_cli=:seo_title_cli
        //Disabilitato l'aggiornamento del SEO TITLE
        $query = "update offerte_cliente SET mostra='s',id_tema=:id_tema,seo_url_cli=:seo_url_cli,seo_enabled_cli=:seo_enabled_cli WHERE id_offerta_cliente=:id_offerta_cliente";
        ExecuteParamQuery($query, $bind_param, $type_param);
        $id_offerta_cliente = $offerta_cliente["id_offerta_cliente"];
      } else {
        $bind_param = array(
          ":id_offerta" => $row["id_offerta"],
          ":id_tema" => $id_tema,
          ":seo_url_cli" => $row["seo_url"],
          ":seo_enabled_cli" => $row["seo_enabled"],
          ":seo_title_cli" => $row["seo_title"],
          ":id_cliente" => $id_cliente
        );
        $type_param = array(
          ":id_offerta" => PDO::PARAM_INT,
          ":id_tema" => PDO::PARAM_INT,
          ":seo_url_cli" => PDO::PARAM_STR,
          ":seo_enabled_cli" => PDO::PARAM_STR,
          ":seo_title_cli" => PDO::PARAM_STR,
          ":id_cliente" => PDO::PARAM_INT
        );

        $query = "INSERT INTO offerte_cliente (id_cliente,id_offerta,mostra,id_tema,seo_url_cli,seo_enabled_cli,seo_title_cli) VALUES (:id_cliente,:id_offerta,'s',:id_tema,:seo_url_cli,:seo_enabled_cli,:seo_title_cli)";
        ExecuteParamQuery($query, $bind_param, $type_param);        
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


      $bind_param = array(
        ":id_offerta_cliente" => $id_offerta_cliente
      );
      $type_param = array(
        ":id_offerta_cliente" => PDO::PARAM_INT
      );
      $query = "select * from programmazione where id_offerta_cliente=:id_offerta_cliente";
      $prgs = ExecuteParamQuery($query, $bind_param, $type_param);
      if (count($prgs) > 0) {

        $prg = reset($prgs);
        $bind_param = array(
          //"prenota_dal"=>$row["prima_data"],
          "prenota_al" => $row["ultima_data"],
          ":id_programmazione" => $prg["id_programmazione"]
        );
        $type_param = array(
          //"prenota_dal"=>PDO::PARAM_STR,                
          "prenota_al" => PDO::PARAM_STR,
          ":id_programmazione" => PDO::PARAM_INT
        );

        $query = "update programmazione SET prenota_dal=NOW(),prenota_al=:prenota_al,scadenza_fine_mese='s',mostra_scadenza='s' WHERE id_programmazione=:id_programmazione";

        ExecuteParamQuery($query, $bind_param, $type_param);
      } else {

        if ($row["ultima_data"] != "") {

          $bind_param = array(
            //"prenota_dal"=>$row["prima_data"],
            "prenota_al" => $row["ultima_data"],
            ":id_offerta_cliente" => $id_offerta_cliente
          );
          $type_param = array(
            //"prenota_dal"=>PDO::PARAM_STR,                
            "prenota_al" => PDO::PARAM_STR,
            ":id_offerta_cliente" => PDO::PARAM_INT
          );
          $query = "INSERT INTO programmazione (prenota_dal,prenota_al,scadenza_fine_mese,mostra_scadenza,id_offerta_cliente) VALUES (NOW(),:prenota_al,'s','s',:id_offerta_cliente)";
          ExecuteParamQuery($query, $bind_param, $type_param);
        }
      }
      echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
    echo date("h:i:s") . "\n";
  } //Lista tema


} //id_cliente

echo "<br>".$errori;



if($errori!=""){
  $senderPHPMail = new PHPMailer(true);

  $today_print=date("d/m/Y");
  $subject="**** AZIONE ETI **** ACCENSIONE AUTOMATICA OFFERTE DEL ".$today_print;
        
  $senderPHPMail->IsHTML(false);
  
  $senderPHPMail->From = "applicazioni@eurotoursitalia.it";
  $senderPHPMail->FromName = "Eurotours Italia";            
  $senderPHPMail->Subject = $subject;           
  $senderPHPMail->AddAddress("report@eurotoursitalia.it");                
  //$senderPHPMail->AddAddress("michele@lab4it.com");                
  
                                  
  $senderPHPMail->Body = $errori;            
  $senderPHPMail->Send();
  echo "INVIO EMAIL";
}
