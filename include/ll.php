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
 
 if (isset($_REQUEST['search_regione'])) {
  if (($_REQUEST['search_regione']) == "tutto") {
   $r_request = "";
  } //if
  else {
   $r_request = $_REQUEST['search_regione'];
  } //else
 } //if
 else {
  $r_request = "";
 } //else

 if (isset($_REQUEST['search_localita'])) {
  if (($_REQUEST['search_localita']) == "tutto") {
   $l_request = "";
  } //if
  else { 
   $l_request = $_REQUEST['search_localita'];
  } //else
 } //if
 else {
  $l_request = "";
 } //else

 
 $q="
 	SELECT 
		l.id_localita AS id, l.descrizione_localita AS nome 
	FROM 
		((((offerte AS o) 
		LEFT JOIN localita AS l ON l.id_localita=o.id_localita) 
		LEFT JOIN stati AS s ON s.id_stato=l.id_stato) 
		LEFT JOIN regioni AS r ON r.id_regione=l.id_regione)
	WHERE 
		l.descrizione_localita LIKE '".(sql_quote($query_request))."%' 
		".(($r_request)?" AND r.descrizione_regione = '".(sql_quote($r_request))."'":"")." 
		".(($s_request)?" AND s.id_stato = '".(sql_quote($s_request))."'":"")."
	GROUP BY 
		l.id_localita 
	ORDER BY 
		l.descrizione_localita ASC";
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