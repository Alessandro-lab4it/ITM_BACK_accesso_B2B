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
$query = "select * from offerte where id_offerta <= 9676 and id_offerta not in(9676,9667,9582)  ORDER BY id_offerta DESC";

$stmt = $db->prepare($query);


$stmt->execute();

while($row = $stmt->fetch()){


  $sistemazione = $row['sistemazione'];
  $occupazione = $row['occupazione'];
  $su_richiesta = $row['su_richiesta'];

  $occupazione = str_replace("&nbsp<br>","&nbsp;<br>",$occupazione);


  $temp_note_offerta_new = $sistemazione." ".
  (!empty($occupazione)?"Occupazione: ":"").$occupazione ." ".
  $su_richiesta;


  $pulito_new = str_replace("&nbsp<br>","&nbsp;<br>",$temp_note_offerta_new);
  $pulito_new = str_replace("&nbsp;"," ",$pulito_new);
  $pulito_new = str_replace("<br />"," ",$pulito_new);
  $pulito_new = str_replace("<br /><br />"," ",$pulito_new);

  $pulito_new = str_replace("<br>-",";",$pulito_new);

  $pulito_new = str_replace("- ","; ",$pulito_new);


  //$pulito_new = str_replace("<br>;", ";",$pulito_new);
  $pulito_new = str_replace(" ; "," ",$pulito_new);
  //$pulito_new = str_replace("ü t","üt",$pulito_new);

  $pulito_new = html_entity_decode($pulito_new);

  $pulito_new = trim($pulito_new);
  $pulito_new = strip_tags($pulito_new);
  $pulito_new =  preg_replace('/\s+/', " ", $pulito_new);



  $pulito = str_replace("&nbsp;"," ",$row['testo_sistemazione']);
  $pulito = str_replace("<br />","\n",$pulito);
  //$pulito = str_replace(" ; "," ",$pulito);
  //$pulito = str_replace(" - "," ",$pulito);
  $pulito = html_entity_decode($pulito);
  $pulito = trim($pulito);
  $pulito = strip_tags($pulito);
  $pulito =  preg_replace('/\s+/', " ", $pulito);



  if(abs(strlen($pulito_new) - strlen($pulito)) > 2 ){


    var_dump($sistemazione);
    var_dump($occupazione);
    var_dump($su_richiesta);
    //var_dump($row['testo_sistemazione']);


    echo $row['id_offerta']."<br>\n";
    //echo $temp_note_offerta_new."<br>\n";
    //echo $temp."<br>\n";
    echo "Ottenuto<br>\n".$pulito_new."<br>\n";
    echo "Originale<br>\n".$pulito."<br>\n";
    echo strlen($pulito_new)." ".strlen($pulito)."<br>\n";

    die;
  }
}
