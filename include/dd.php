<?php
 require_once('funzioniprincipali.php');
 require_once('connessione.inc.php');

 if (isset($_REQUEST['query'])) {
  if (($_REQUEST['query']) == "tutto") {
   $query_request = "";
  } //if
  else {	 
   $query_request = $_REQUEST['query'];
  } //else
 } //if
 else {
  $query_request = "";
 } //else

 if (isset($_REQUEST['search_stato'])) {
  if (($_REQUEST['search_stato']) == "tutto") {
   $s_request = "";
  } //if
  else {
   $s_request = $_REQUEST['search_stato'];
  } //else
 } //if
 else {
  $s_request = "";
 } //else
 
 $q="SELECT 
	r.id_regione AS id, r.descrizione_regione AS nome 
FROM 
	((((offerte AS o) 
	LEFT JOIN localita AS l ON l.id_localita=o.id_localita) 
	LEFT JOIN stati AS s ON s.id_stato=l.id_stato) 
	LEFT JOIN regioni AS r ON r.id_regione=l.id_regione)
WHERE 
	r.descrizione_regione LIKE '".(sql_quote($query_request))."%' 
	".(($s_request)?" AND s.id_stato = '".(sql_quote($s_request))."'":"")." 
GROUP BY 
	l.id_regione 
ORDER BY 
	r.descrizione_regione ASC";

 $myarray=array();
 $str="";
 $rs_q = $db->Execute($q);
 while (!$rs_q->EOF) {
  array_campo_valore_da_rs($arr_c_valore, $rs_q);
  $str=$str . "\"$arr_c_valore[nome]\"".",";
  $rs_q->MoveNext();
 } //while
 $str=substr($str,0,(strLen($str)-1)); // Rimozione dell'ultimo carattere dalla stringa
 echo "new Array($str)";
?>