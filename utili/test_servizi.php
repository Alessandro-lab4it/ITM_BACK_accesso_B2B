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
$query = "select * from offerte where id_offerta <= 9676 and id_offerta not in(9613,8547,844)  ORDER BY id_offerta DESC";

$stmt = $db->prepare($query);


$stmt->execute();

while($row = $stmt->fetch()){
  $servizi_inclusi=$row['servizi_inclusi'];
  $quota_nave=$row['quota_nave'];
  $traghetti=$row['traghetti'];
  $servizi_offerta_speciale=$row['servizi_offerta_speciale'];
  $opzioni_trasporto=$row['opzioni_trasporto'];
  $note_trasporto=$row['note_trasporto'];



  $temp_si_new = preg_replace('/(<br *\/?>\s*)+$/', '',$servizi_inclusi)."<br /><br /> ". (!empty($quota_nave)?"La quota nave include:":"").
  preg_replace('/(<br *\/?>\s*)+$/', '',$quota_nave) ."<br /><br /> ".
  preg_replace('/(<br *\/?>\s*)+$/', '',$traghetti) ."<br /><br /> ".
  preg_replace('/(<br *\/?>\s*)+$/', '',$servizi_offerta_speciale)."<br /><br /> ".
  preg_replace('/(<br *\/?>\s*)+$/', '',$note_trasporto) ."<br /><br /> ".
  preg_replace('/(<br *\/?>\s*)+$/', '',$opzioni_trasporto);
/*
  //preg_replace('/(<br ?>\s*)+$/', '', $string);
*/

  $pulito_new = str_replace("&nbsp;"," ",$temp_si_new);
  $pulito_new = str_replace('<br style="text-decoration: underline;" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br id="tinymce" class="mceContentBody " />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="Verpflegung inklusive: Halbpension; Begr&uuml;&szlig;ungsdrink; Fr&uuml;hst&uuml;cksbuffet: mit Tee-, Bioecke und Saftbar; Salatbuffet; Kuchen: t&auml;glich Kuchen und" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br id="&rdquo;tinymce&rdquo;" class="&rdquo;mceContentBody" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br class="hps" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="Hauptspeisen zur Wahl) mit Salatbar und Suppentopf; Themenabende: 1x w&ouml;chentlich Themenabende z. B. Tiroler Abend, Italienischer Abend usw." />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br id="tinymce" class="mceContentBody " style="text-decoration: underline;" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="Wellness inklusive: Dampfbad; Finnische Sauna; Ruheraum; Jacuzzi." />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="Fitness / Unterhaltung kostenfrei: Tischtennis; Fahrradverleih: nach Verf&uuml;gbarkeit; t&auml;glich live Musik durchgehend, Anfang Juni bis Ende September" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br id="tinymce" class="mceContentBody " title="* t&auml;glicher Eintritt in die hoteleigene Wellnessanlage (Anmeldung an der Rezeption erforderlich)" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br id="tinymce" class="mceContentBody " title="kleine Hauptgerichte; Salatbuffet; Kuchen: mit Tee und Kaffee und t&auml;glich eine Kugel Eis f&uuml;r die Kinder; Abendessen: als 3-Gang-Men&uuml; (Vorspeise," />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="- Sommerstockschie&szlig;en und Ballsporttournier (Fu&szlig;ball, Volleyball)" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="- t&auml;glich freier Eintritt in die Freizeitarena - direkt neben dem Hotel (Erlebnisschwimmbad mit Rutsche, Felsengrotte, Wildwasserkanal," />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br class="Apple-converted-space" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="kleine Hauptgerichte; Salatbuffet; Kuchen: mit Tee und Kaffee und t&auml;glich eine Kugel Eis f&uuml;r die Kinder; Abendessen: als 3-Gang-Men&uuml; (Vorspeise," />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="Themenabende: 1 x w&ouml;chentlich Galadinner, 1 x w&ouml;chentlich Grillabend (witterungsbedingt); eigener Kindertisch ab 18:00 Uhr." />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="* * 1x pro Persona und Aufenthalt Schiffahrt Porec - Limfjord - Rovinj - Porec inklusive Mittagessen mit Wein &amp; Wasser an Bord des" />',"<br />",$pulito_new);
  $pulito_new = str_replace('<br title="* t&auml;glich uneingeschr&auml;nkter Eintritt in das Thermal- und Saunazentrum im Wellness Park Lasko (direkt beim Hotel)" />',"<br />",$pulito_new);
  $pulito_new = preg_replace('#(<br[^\/|\>]*/?>\s*)+#i', '<br />', $pulito_new);

/*
  //$pulito_new = str_replace("<br />","\n",$pulito_new);
  $pulito_new = html_entity_decode($pulito_new);
  $pulito_new = trim($pulito_new);
  $pulito_new =  preg_replace('/\s+/', " ", $pulito_new);
*/


  $pulito = str_replace("&nbsp;"," ",$row['servizi_in']);
/*  $pulito = str_replace("<br />","XXXXX",$pulito);

  $pulito = str_replace('<br id="tinymce" class="mceContentBody " />',"\n",$pulito);
  $pulito = strip_tags($pulito);
  $pulito = str_replace("XXXXX","<br />",$pulito);
  $pulito = html_entity_decode($pulito);
  $pulito = trim($pulito);
  $pulito = preg_replace('/\s+/', " ", $pulito);

*/

  if(abs(strlen($pulito_new) - strlen($pulito)) > 1){

    echo '<meta charset="UTF-8">';
    /*var_dump($servizi_inclusi);
    var_dump($quota_nave);
    var_dump($traghetti);
    var_dump($servizi_offerta_speciale);
    var_dump($note_trasporto);
    var_dump($opzioni_trasporto);

*/
    echo $row['id_offerta']."<br>\n";
    //echo $temp_note_offerta_new."<br>\n";
    //echo $temp."<br>\n";
    echo "Ottenuto<br>\n".$pulito_new."<br>\n";
      echo "<hr>\n";
    echo "Originale<br>\n".$pulito."<br>\n";
    echo strlen($pulito_new)." ".strlen($pulito)."<br>\n";

    die;
  }
}
