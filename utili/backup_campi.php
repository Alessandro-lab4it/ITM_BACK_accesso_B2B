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

$query = "select id_offerta,testo_sistemazione,servizi_in,note_offerta_new,note_condizioni_contrattuali from offerte where 1 ORDER BY id_offerta DESC";

$stmt = $db->prepare($query);


$stmt->execute();
$rows=$stmt->fetchAll();

foreach($rows as $row){
    $query = "update offerte set backup_testo_sistemazione = ?, backup_servizi_in = ?, backup_note_offerta_new = ?, backup_note_condizioni_contrattuali = ? where id_offerta = ? ";
    $stmt2 = $db->prepare($query);
    $stmt2->execute(array($row['testo_sistemazione'],$row['servizi_in'],$row['note_offerta_new'],$row['note_condizioni_contrattuali'],$row['id_offerta']));
}
