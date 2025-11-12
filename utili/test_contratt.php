<?php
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
//and id_offerta not in(9632,9486,9481,9480,9478,9470)
$query = "select * from offerte where id_offerta <= 9676 and id_offerta not in(6177,6016,3392,2857)  ORDER BY id_offerta DESC";

$stmt = $db->prepare($query);


$stmt->execute();

while($row = $stmt->fetch()){
  if(empty($row['note_condizioni_contrattuali'])){
    $ncc=   $row['note_offerta_new'];
  }else{
    $ncc=  $row['note_condizioni_contrattuali'];
  }

  $penali = $row['penali'];
  $condizioni_contrattuali = $row['condizioni_contrattuali'];
  $codice_etkb = $row['codice_etkb'];




  $temp_note_offerta_new = $penali." ".
  $condizioni_contrattuali ." ".
  $codice_etkb;



  $pulito_new = str_replace("&nbsp;"," ",$temp_note_offerta_new);
  $pulito_new = str_replace("<br />","\n",$pulito_new);
  $pulito_new = html_entity_decode($pulito_new);
  $pulito_new = str_replace(". ì O",". O",$pulito_new);
  $pulito_new = trim($pulito_new);
  $pulito_new = strip_tags($pulito_new);
  $pulito_new =  preg_replace('/\s+/', " ", $pulito_new);



  $pulito = str_replace("&nbsp;"," ",$ncc);
  $pulito = str_replace("<br />","\n",$pulito);
  $pulito = str_replace("NOTE: ","",$pulito);
  $pulito = str_replace(".0",":0",$pulito);
  $pulito = str_replace("3008In","In",$pulito);
  $pulito = str_replace(".An",". An",$pulito);

  if(stripos($pulito,"izio")===0){
    $pulito = str_replace("izio/","inizio/",$pulito);
  }
  if(stripos($pulito,": ")===0){
    $pulito = substr($pulito, 1);
  }
  $pulito = str_replace('<br id="tinymce" class="mceContentBody " />',"",$pulito);
  $pulito = strip_tags($pulito);
  $pulito = html_entity_decode($pulito);
  $pulito = str_replace("ìA","A",$pulito);
  $pulito = trim($pulito);
  $pulito =  preg_replace('/\s+/', " ", $pulito);



  if(abs(strlen($pulito_new) - strlen($pulito)) > 1 && trim ($row['note_condizioni_contrattuali'])!= "" && trim($temp_note_offerta_new) != ""){


 var_dump($penali);
    var_dump($condizioni_contrattuali);
    var_dump($codice_etkb);


    echo $row['id_offerta']."<br>\n";
    //echo $temp_note_offerta_new."<br>\n";
    //echo $temp."<br>\n";
    echo "Ottenuto<br>\n".$pulito_new."<br>\n";
    echo "Originale<br>\n".$pulito."<br>\n";
    echo "Originale<br>\n".$ncc."<br>\n";
    echo strlen($pulito_new)." ".strlen($pulito)."<br>\n";

    die;
  }
}
