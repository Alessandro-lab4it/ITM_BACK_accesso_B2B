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
$query = "select * from offerte where id_offerta <= 9676 and id_offerta not in(9486,9481,9480,8820,8728,8712,8709,8705,8702,8681,8585,8220,8053,7788,7783,6881,6769,5737,5588,5401,4976,4948,4607,4482,3960,3072,3071,3070,3069,3050,3025,3023,1817,1815,1403,1092,1089,1078,919)  ORDER BY id_offerta DESC";

$stmt = $db->prepare($query);


$stmt->execute();

while($row = $stmt->fetch()){
  $soggiorno = $row['soggiorno'];
  $legacy_note_bimbo = $row['legacy_note_bimbo'];
  $legacy_note_occupazione = $row['legacy_note_occupazione'];
  $legacy_note_animali = $row['legacy_note_animali'];
  $checkin_checkout = $row['checkin_checkout'];
  $trasferimento = $row['trasferimento'];
  $legacy_note_altro = $row['legacy_note_altro'];



  $temp_note_offerta_new = $soggiorno." ".
  $legacy_note_bimbo ." ".
  $legacy_note_occupazione." ".
  $legacy_note_animali." ".
  $checkin_checkout." ".
  $trasferimento." ".
  $legacy_note_altro;



  $pulito_new = str_replace("&nbsp;"," ",$temp_note_offerta_new);
  $pulito_new = str_replace("<br />","\n",$pulito_new);
  $pulito_new = html_entity_decode($pulito_new);
  $pulito_new = str_replace(". ì O",". O",$pulito_new);
  $pulito_new = trim($pulito_new);
  $pulito_new =  preg_replace('/\s+/', " ", $pulito_new);



  $pulito = str_replace("&nbsp;"," ",$row['note_offerta_new']);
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



  if(substr_count (strtolower($pulito), "trasferiment")!=2 && abs(strlen($pulito_new) - strlen($pulito)) > 1){



    var_dump($soggiorno);
    var_dump($legacy_note_bimbo);
    var_dump($legacy_note_occupazione);
    var_dump($legacy_note_animali);
    var_dump($checkin_checkout);
    var_dump($trasferimento);
    var_dump($legacy_note_altro);

    echo $row['id_offerta']."<br>\n";
    //echo $temp_note_offerta_new."<br>\n";
    //echo $temp."<br>\n";
    echo "Ottenuto<br>\n".$pulito_new."<br>\n";
    echo "Originale<br>\n".$pulito."<br>\n";
    echo strlen($pulito_new)." ".strlen($pulito)."<br>\n";

    die;
  }
}
