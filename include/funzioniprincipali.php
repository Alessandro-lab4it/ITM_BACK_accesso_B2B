<?php
 session_cache_limiter('nocache');
 session_start();
 output_reset_rewrite_vars();
 /***********************************************************************/
 /*                                                                     */
 /* Questo progetto non è libero. Non è possibile distribuirlo e/o      */
 /* modificarlo senza autorizzazione.                                   */
 /*                                                                     */
 /***********************************************************************/
 /*                                                                     */
 /*                                                                     */
 /*                                                                     */
 /***********************************************************************/
 require_once($_SERVER['DOCUMENT_ROOT']."/include/parametri_eti.inc.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/include/connessione.inc.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/logs/class_log.php");
 $Log = new Logger();
 error_reporting (E_ALL);
 define("_DATESTRING","%d-%m-%Y ::: %H:%M:%S");
 //setlocale (LC_ALL, "it_IT.ISO8859-1");
 $oggi = date("md");
 if (($oggi>=0326) && ($oggi<=1030)) {
  $fuso_orario = +0;
 } //if
 else {
  $fuso_orario = +0;
 } //else
 // Inizio costruzione indirizzo web della pagina corrente
 $indirizzo_web_pagina_corrente = 'http';
 if ($_SERVER['SERVER_PORT']=='443') {
  $indirizzo_web_pagina_corrente.= 's';
 } //if
 $indirizzo_web_pagina_corrente .= '://'.$_SERVER['HTTP_HOST'].':'.$_SERVER['SERVER_PORT'].$_SERVER['SCRIPT_NAME'];
 if ($_SERVER['QUERY_STRING']>' ') {
  $indirizzo_web_pagina_corrente .= '?'.$_SERVER['QUERY_STRING'];
 } //if
 // Fine costruzione indirizzo web della pagina corrente
 // Inizio settaggio lingua
 if (substr_count($_SERVER['HTTP_HOST'],".it") > 0) {
  $lingua_sito = "ITA";
 } //if
 elseif (substr_count($_SERVER['HTTP_HOST'],".com") > 0) {
  $lingua_sito = "ENG";
 }//elseif
 else {
  $lingua_sito = "ITA";
 } //else
 // Fine settaggio lingua
 // Inizio costruzione indirizzo nel file system della pagina corrente
 $indirizzo_file_system_pagina_corrente = $_SERVER['DOCUMENT_ROOT'].$_SERVER['PHP_SELF'];
 $indirizzo_file_system_pagina_corrente=str_replace("//", "/", $indirizzo_file_system_pagina_corrente);
 // Fine costruzione indirizzo nel file system della pagina corrente

 function Send_Mail($destinatari,$oggetto,$messaggio,$intestazioni_add,$formato) {
  /*
   // DESTINATARI
   $destinatari .= "Info ETI <info@eurotoursitalia.it>" . ", " ; // notare la virgola
   $destinatari .= "Tesy ETI <test@eurotoursitalia.it>";
   // OGGETTO
   $oggetto = "Comunicazione urgente";
   // FORMATO
   $formato = "HTML"; // per invio email HTML
   $formato = "TEXT"; // per invio email TESTO
   // MESSAGGIO
   $messaggio = '
     <html>
      <head>
       <title>Comunicazione urgente</title>
      </head>
      <body>
       <p>Questa è una comunicazione urgente!</p>
       </body>
     </html>
   '; // messaggio HTML
   $messaggio = 'Comunicazione urgente'.chr(13).'Questa è una comunicazione urgente'; // messaggio TESTO
   // INTESTAZIONI ADDIZIONALI
   $intestazioni_add = "From: Ufficio comunicazioni <ufficiocom@eurotoursitalia.it>\r\n";
   $intestazioni_add .= "Cc: archiviocomunicazioni@eurotoursitalia.it\r\n";
   $intestazioni_add .= "Bcc: controllocomunicazioni@eurotoursitalia.it\r\n";
  */
  // Impostazione dell'intestazione contenuto-type per l'invio HTML
  if ($formato=="HTML") {
   $intestazioni = "MIME-Version: 1.0\r\n";
   $intestazioni .= "content-type: text/html; charset=iso-8859-1\r\n";
  } //if
  else {
   $intestazioni="";
  } //else
  $intestazioni .= $intestazioni_add;
  // Invio email
  $stato = mail($destinatari, $oggetto, $messaggio, $intestazioni);
  return $stato;
 } //function Send_Mail

 function error_message($msg) {
  /*
  Funzione che mostra $msg come messaggio di alert e poi carica la
  pagina precedente nel browser
  */
  echo "<SCRIPT>alert(\"ERRORE\\n$msg\");history.go(-1)</SCRIPT>";
  exit;
 } //function error_message

 function load_distinct_data_from_db_column($table,$column) {
  /*
  Funzione che restituisce i valori distinti della colonna $column
  sulla tabella $TABLE del database
  */
  global $db;
  $query_data=array();
  $query = "SELECT DISTINCT ".$column." FROM ".$table;
  $result = $db->sql_query($query);
  while ($row = $db->sql_fetchrow($result)) {
   array_push($query_data,$row[$column]);
  } //while
  return $query_data;
 } //function load_distinct_data_from_db_column

 function formatDateToDB($data_to_db) {
  /*
  Presa una data in forma DD-MM-YYYY la restituisc ein forma YYYY-MM-DD
  */
  $data_to_db = getdate(strtotime($data_to_db));
  $data_to_db_giorno = sprintf("%02d",$data_to_db['mday']);
  $data_to_db_mese = sprintf("%02d",$data_to_db['mon']);
  $data_to_db_anno = $data_to_db['year'];
  $data_ret = $data_to_db_anno."-".$data_to_db_mese."-".$data_to_db_giorno;
  return $data_ret;
 } //function formatDateToDB

 function formatDateFromDB($data_letta) {
  /*
  Data una data letta da DB ne fornisce la data formattata secondo _DATESTRING
  */
  //global $fuso_orario;
 // ereg ("([0-9]{4})-([0-9]{1,2})-([0-9]{1,2}) ([0-9]{1,2}):([0-9]{1,2}):([0-9]{1,2})", $data_letta, $datetime);
  //$datetime = strftime(""._DATESTRING."", mktime($datetime[4]+$fuso_orario,$datetime[5],$datetime[6],$datetime[2],$datetime[3],$datetime[1]));
  //$datetime = ucfirst($datetime);

  $datetime = date ("d-m-Y ::: h:i:s", strtotime($data_letta));

  return($datetime);
 } //function formatDateFromDB

 function formatTimestamp($time) {
  /*
  Dato un timestamp ne fornisce la data formattata secondo _DATESTRING
  */
  global $fuso_orario;
  $datetime = date("Y-m-d H:i:s",$time);
  $datetime = strftime(""._DATESTRING."", mktime(date("H",$time)+$fuso_orario,date("i",$time),date("s",$time),date("m",$time),date("d",$time),date("Y",$time)));
  return($datetime);
 } //function formatTimestamp

 function java_alert($msg) {
?>
  <script language='JavaScript'>alert('<?php echo $msg; ?>');</script>
<?php
 } //function java_alert

 function java_exec($cmd) {
?>
  <script Language='JavaScript'>
   <!--
    <?php echo $cmd; ?>
   //-->
  </script>
<?php
 } //function java_exec

 function java_redir($url_redir) {
  // ridirezione senza Header
  echo "<script language=\"javascript\">";
  echo "window.location=('$url_redir');";
  echo "</script>";
 } //function java_redir

 function java_open_win($url, $winName, $features) {
  // apre una nuova finestra
  echo "<script language=\"javascript\">";
  echo $winName."= window.open('".$url."','".$winName."','".$features."');";
  echo "</script>";
 } //function java_open_win

 function java_confirm_message($msg,$url_redir) {
?>
  <script Language="JavaScript">
		var ris=confirm("<?php echo $msg ?>");
		location.href = "<?php  echo $url_redir; ?>"+"&ris="+ris;
 </script>
<?php
 } //function java_confirm_message


 /*
  Interfaccia:
   - function get_browser_local($user_agent=null,$return_array=false,$db='./browscap.ini',$cache=false)
    [Implicito] $user_agent=null: The signature of the browser to be analysed. If this parameter is left to null, then it uses $_SERVER['HTTP_USER_AGENT'].
    [Implicito] $return_array=false: Quando attivato, la funzione restituisce un array al posto di un oggetto.
    [Implicito] $db='./browscap.ini': Permette di specificare il percorso del database browscap.ini, in caso contrario assume essere nella stessa cartella.
    [Implicito] $cache=false: Specifica se il database può essere mantenuto in memoria permettendo di migliorare le prestazioni quando viene interrogata la funzione più volte.
    Ritorna: Un oggetto (o un array, se richiesto) con le with the potenzialità del browser.

  Utilizzo:
   if (get_cfg_var('browscap')) {
    $browser_utente = get_browser();
   } //if
   else {
    require_once('php-local-browscap.php');
    $browser_utente = get_browser_local();
   } //else
   print_r($browser_utente);
 */

 $browscapIni = null;	// Cache
 $browscapPath = '';	//  Cached database

 function _sortBrowscap($a,$b) {
  $sa=strlen($a);
  $sb=strlen($b);
  if ($sa>$sb) {
   return -1;
  } //if
  elseif ($sa<$sb) {
   return 1;
  } //elseif
  else {
   return strcasecmp($a, $b);
  } //else
 } //function _sortBrowscap

 function _lowerBrowscap($r) {
  return array_change_key_case($r, CASE_LOWER);
 } //function _lowerBrowscap

 function get_browser_local($user_agent=null, $return_array=true, $db='browscap.ini', $cache=false) {
  if (($user_agent==null) && isset($_SERVER['HTTP_USER_AGENT'])) {
   $user_agent=$_SERVER['HTTP_USER_AGENT'];
  } //if
  global $browscapIni;
  global $browscapPath;
  if ((!isset($browscapIni)) || (!$cache) || ($browscapPath !== $db)) {
   $browscapIni = parse_ini_file($db,true);
   $browscapPath = $db;
   uksort($browscapIni,'_sortBrowscap');
   $browscapIni=array_map('_lowerBrowscap', $browscapIni);
  } //if
  $cap=null;
  foreach ($browscapIni as $key=>$value) {
   if (($key!='*')&&(!array_key_exists('parent',$value))) continue;
   $keyEreg='^'.str_replace(
   array('\\','.','?','*','^','$','[',']','|','(',')','+','{','}','%'),array('\\\\','\\.','.','.*','\\^','\\$','\\[','\\]','\\|','\\(','\\)','\\+','\\{','\\}','\\%'),$key).'$';
   if (preg_match('%'.$keyEreg.'%i',$user_agent)) {
    $cap=array('browser_name_regex'=>strtolower($keyEreg),'browser_name_pattern'=>$key)+$value;
    $maxDeep=8;
    while (array_key_exists('parent',$value) && (--$maxDeep>0)) {
     $cap+=($value=$browscapIni[$value['parent']]);
    } //while
    break;
   } //if
  } //foreach
  if (!$cache) $browscapIni=null;
  return $return_array ? $cap : (object)$cap;
 } //function get_browser_local

 function stripslashes_ckeck() {
  if (get_magic_quotes_gpc()) {
   function stripslashes_deep($value) {
    $value = is_array($value) ?
    array_map('stripslashes_deep', $value) :
    stripslashes($value);
    return $value;
   } //function stripslashes_deep
   $_POST = array_map('stripslashes_deep', $_POST);
   $_GET = array_map('stripslashes_deep', $_GET);
   $_COOKIE = array_map('stripslashes_deep', $_COOKIE);
   $_REQUEST = array_map('stripslashes_deep', $_REQUEST);
  } //if
 } //function stripslashes_ckeck

 function array_campo_valore_da_rs(&$array_campo_valore,&$rs) {
  $ncols = $rs->FieldCount();
  for ($i=0; $i < $ncols; $i++) {
   $field = $rs->FetchField($i);
   $typearr[$i] = $rs->MetaType($field->type,$field->max_length);
   $v=$rs->fields[$i];
   $type = $typearr[$i];

   switch($type) {
    case 'D':
     if (empty($v)) $s .= "&nbsp;";
     else if (!strpos($v,':')) {
      $s = $rs->UserDate($v,"d-m-Y");
     }
     break;
    case 'T':
	 if (empty($v)) $s .= "&nbsp;";
	 else $s = $rs->UserTimeStamp($v,"d-m-Y H:i:s");
	 break;
	case 'N':
	 if (abs(abs($v) - round($v,0)) < 0.00000001)
	  $v = round($v);
	 else
	  $v = round($v,$ADODB_ROUND);
	case 'I':
	 $s = stripslashes((trim($v)));
     break;
    default:
     $v = trim($v);
     if (strlen($v) == 0) $v = '&nbsp;';
	 $s = str_replace("\n",'<br>',stripslashes($v));
   } //switch
   $name=$field->name;
   $$name = stripslashes($s);
   $array_campo_valore[$name] =$s;
   $array_campo_valore[$name] = stripslashes($s);
  } //for
 } //array_campo_valore_da_rs


function sql_quote ($value) {
	if (get_magic_quotes_gpc()) { $value = stripslashes ($value); }
	if (function_exists("mysql_real_escape_string")) { $value = mysql_real_escape_string ($value); }
	else { $value = addslashes ($value); }
	return $value;
}
function stringQuote ($string,$char = "'") {
	if (empty($string)) return false;
	$char = ($char)?$char:"'";
	$result = sprintf ("%s%s%s",$char,$string,$char);
	return $result;
}

function aggiorna_evento($stringa,$id_evento){
	$array_id=explode(",",$stringa);
	$stringa_nuova="";
	foreach($array_id as $indice => $elemento){
		if($elemento != $id_evento){
			if($stringa_nuova!="")
				$stringa_nuova .= ",". $elemento;
			else
				$stringa_nuova .=  $elemento;
		}
	}
	return $stringa_nuova;


 } //function

function non_esiste($valore,$tabella,$campo,$id=-1,$campo_id=""){
	global $db;
	if($id!=-1){
		$condizione=" and ".$campo_id."!=".$id;
	}else{
		$condizione="";
	}
	$query="SELECT count(*) from ".$tabella." where ".$campo."=".$db->qstr($valore).$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		java_alert("il valore ".addslashes($valore)." del campo ".$campo." è gia presente nel database");
		return false;
	}else{
		return true;
	}
}

function non_esiste_regione($valore,$tabella,$campo,$id_stato,$id=-1,$campo_id=""){
	global $db;
	if($id!=-1){
		$condizione=" and ".$campo_id."!=".$id;
	}else{
		$condizione="";
	}
	$query="SELECT count(*) from ".$tabella." where ".$campo."=".$db->qstr($valore)." and id_stato=".$id_stato.$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		java_alert("il valore ".addslashes($valore)." del campo ".$campo." è gia presente nel database");
		return false;
	}else{
		return true;
	}
}

function non_esiste_localita($valore,$tabella,$campo,$id_stato,$id_regione,$id=-1,$campo_id=""){
	global $db;
	if($id!=-1){
		$condizione=" and ".$campo_id."!=".$id;
	}else{
		$condizione="";
	}
	$query="SELECT count(*) from ".$tabella." where ".$campo."=".$db->qstr($valore)." and id_stato=".$id_stato." and id_regione=".$id_regione.$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		java_alert("il valore ".addslashes($valore)." del campo ".$campo." è gia presente nel database");
		return false;
	}else{
		return true;
	}
}

function non_esiste_province($valore,$tabella,$campo,$id_regione,$id=-1,$campo_id=""){
	global $db;
	if($id!=-1){
		$condizione=" and ".$campo_id."!=".$id;
	}else{
		$condizione="";
	}
	$query="SELECT count(*) from ".$tabella." where ".$campo."=".$db->qstr($valore)." and id_regione=".$id_regione.$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		java_alert("il valore ".addslashes($valore)." del campo ".$campo." è gia presente nel database");
		return false;
	}else{
		return true;
	}
}


function non_esiste_cliente($valore,$tabella,$campo,$id_cliente,$id=-1,$campo_id=""){
	global $db;
	if($id!=-1){
		$condizione=" and ".$campo_id."!=".$id;
	}else{
		$condizione="";
	}
	$query="SELECT count(*) from ".$tabella." where ".$campo."=".$db->qstr($valore)." and id_cliente=".$id_cliente.$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		java_alert("il valore ".addslashes($valore)." del campo ".$campo." è gia presente nel database");
		return false;
	}else{
		return true;
	}
}


function non_esiste_offerta_cliente($id_cliente,$id_offerta,$id_tema,$id_offerta_cliente = 0){
	global $db;

	$condizione=" id_cliente=".$id_cliente." and id_offerta=".$id_offerta." and id_tema=".$id_tema;

	if($id_offerta_cliente!="" and $id_offerta_cliente!=0){
		$condizione .= " and id_offerta_cliente != ".$id_offerta_cliente;
	}



	$query="SELECT count(*) from offerte_cliente where ".$condizione;
	$rs=$db->Execute($query);
	$numero=$rs->FetchRow();
	$numero=$numero[0];
	if($numero > 0){
		return false;
	}else{
		return true;
	}
}

 function stampaData($dataMySQL) {
  //INPUT: $dataMySQL 2009-31-03
  //INPUT: 31/03/2009
  return date ("d/m/Y", strtotime($dataMySQL));
 } //function stampaData

  function adddaystodate($date,$day) {
  $sum = strtotime(date("Y-m-d", strtotime("$date")) . " +$day days");
  $dateTo=date('Y-m-d',$sum);
  return $dateTo;
 } //function adddaystodate

 function textLimitWord($string, $length, $row_length=0,$replacer = '...') {
  /*if (strlen($string) > $length) {
   return (preg_match('/^(.*)\W.*$/', substr($string, 0, $length+1), $matches) ? $matches[1] : substr($string, 0, $length)) . $replacer;
  } //if
  return $string;*/
  return textLimit($string, $length, $row_length,1,$replacer);
 } //function textLimitWord


 function textLimit($text, $length, $row_length=0,$word_limite=0,$replacer = '...') {
	if($row_length > 0) {
		$text=str_replace("<br/>","<br>",$text);
		$text=str_replace("<br />","<br>",$text);
		$text=str_replace("<br>"," <----->",$text);
		$text=htmlspecialchars_decode($text);
		$array_parole=explode(" ",$text);
		$conta_caratteri=0;
		$stringa_totale="";
		$length=$length-strlen($replacer);

		for($i=0;$i< count($array_parole) && ($length>$conta_caratteri);$i++){

			if(strpos($array_parole[$i],"<----->")===false){
				if(($conta_caratteri + strlen($array_parole[$i])+1) < $length){
					$stringa_totale=$stringa_totale." ".$array_parole[$i];
					$conta_caratteri = $conta_caratteri +1+ strlen($array_parole[$i]) ;
				}elseif($word_limite==0){
					$stringa=substr($array_parole[$i],0,$length-$conta_caratteri-1);
					$stringa_totale=$stringa_totale." ".$stringa;
					$conta_caratteri = $conta_caratteri +1+ strlen($stringa) ;
				}elseif($word_limite==1){
					$conta_caratteri = $length;
				}

			}else{
				$stringa_totale=$stringa_totale."<br>";
				$resto_riga=$conta_caratteri % $row_length;
				if($resto_riga>0){
					$spazio_rimanente_riga =$row_length - ($resto_riga );
				}else{
					$spazio_rimanente_riga=0;
				}
				$conta_caratteri = $conta_caratteri + $spazio_rimanente_riga;
				if(strpos($array_parole[$i+1],"<----->")!==false){
					$conta_caratteri = $conta_caratteri + $row_length;
				}
			}
		}
		if($i!=count($array_parole)){
			$stringa_totale=$stringa_totale.$replacer;
		}
	 	$text=$stringa_totale;
	}else{
		if (strlen($text) > ($length-strlen($replacer))) {
			$text = $text." ";
			$text = mb_substr($text,0,($length-strlen($replacer)),'UTF-8');
			$text = $text.$replacer;
  		} //if
	}

  return $text;
 } //function textLimit


 function convertCase($str, $case = 'upper')
{ //yours, courtesy of table4.com  :)
  switch($case)
  {
    case "upper" :
    default:
      $str = strtoupper($str);
      $pattern = '/&([A-Z])(UML|ACUTE|CIRC|TILDE|RING|';
      $pattern .= 'ELIG|GRAVE|SLASH|HORN|CEDIL|TH);/e';
      $replace = "'&'.'\\1'.strtolower('\\2').';'"; //convert the important bit back to lower
    break;

    case "lower" :
      $str = strtolower($str);
    break;
  }

  $str = preg_replace($pattern, $replace, $str);
  return $str;
}



function checkConcorrenzaCliente( $id_cliente, $id_offerta){

 global $db;



 $risultato = "true";


 $data_odierna= date("Y-m-d");
$query="SELECT *  from info_offerte  where id_offerta=".$id_offerta." AND (prenota_dal <= '".$data_odierna."') AND (prenota_al >= '".$data_odierna."') AND (mostra_off = 's') AND (mostra_cli = 's') AND (offerta_riservata <> 's' AND tema_attivo='s')";

	$query_concorrenti = "select * from concorrenza_clienti where id_cliente_primario =". $id_cliente;
	$rs_concorrenti=$db->Execute($query_concorrenti);
	$riga_concorrenti = $rs_concorrenti->FetchRow();
	$stringa_concorrenti =$riga_concorrenti['clienti_concorrenti'];
	$array_concorrenti = explode(",",$stringa_concorrenti);

	$rs=$db->Execute($query);

	while (!$rs->EOF) {
	 $riga=$rs->FetchRow();
		if(in_array($riga['id_cliente'],$array_concorrenti)){
			$risultato = "false";
		}


	}


	return $risultato;


 }




 function checkConcorrenzaClienteDate($prenota_dal,$prenota_al,$id_offerta_cliente){

	  global $db;

  $ris = "true";
  if (isset($prenota_dal) and  $prenota_dal!="") {
	 $prenota_dal=$db->qstr(formatDateToDB($prenota_dal));
	}else{
	 return $ris;
	}



	if (isset($prenota_al) and  $prenota_al!="") {
	 $prenota_al=$db->qstr(formatDateToDB($prenota_al));
	}else{
	 return $ris;
	}


 $sql_clienti_concorrenti = "SELECT id_offerta  FROM offerte_cliente  where id_offerta_cliente = ".mysql_real_escape_string($id_offerta_cliente)." ";
	$rs_clienti_concorrenti= $db->Execute($sql_clienti_concorrenti);
	if($rs_clienti_concorrenti->rowCount()>0){
		$arr_clienti_concorrenti = $rs_clienti_concorrenti->FetchRow();
		$id_offerta = $arr_clienti_concorrenti['id_offerta'];
	}


 $sql_clienti_concorrenti = "SELECT clienti_concorrenti  FROM offerte_cliente  join concorrenza_clienti on offerte_cliente.id_cliente = concorrenza_clienti.id_cliente_primario where id_offerta_cliente = ".mysql_real_escape_string($id_offerta_cliente)." ";
		$rs_clienti_concorrenti= $db->Execute($sql_clienti_concorrenti);
		if($rs_clienti_concorrenti->rowCount()>0){
			$arr_clienti_concorrenti = $rs_clienti_concorrenti->FetchRow();
			$clienti_concorrenti = $arr_clienti_concorrenti['clienti_concorrenti'];



			$sql_check = "SELECT programmazione.* FROM offerte_cliente join programmazione on programmazione.id_offerta_cliente=offerte_cliente.id_offerta_cliente  where id_cliente in (".mysql_real_escape_string($clienti_concorrenti).") and (programmazione.prenota_dal<".$prenota_al." and programmazione.prenota_al>".$prenota_dal.") and programmazione.id_offerta_cliente != ".mysql_real_escape_string($id_offerta_cliente)." and offerte_cliente.id_offerta =".$id_offerta;



	        $rs_check= $db->Execute($sql_check);
	          if($rs_check->rowCount()>0){


				$ris = "false";
				 return $ris;
			  }
		}



 return $ris;
 }



 function checkConcorrenzaClienteDateCliente($prenota_dal,$prenota_al,$id_cliente,$id_offerta){

	  global $db;

  $ris = "true";
  if (isset($prenota_dal) and  $prenota_dal!="") {
	 $prenota_dal=$db->qstr(formatDateToDB($prenota_dal));
	}else{
	 return $ris;
	}



	if (isset($prenota_al) and  $prenota_al!="") {
	 $prenota_al=$db->qstr(formatDateToDB($prenota_al));
	}else{
	 return $ris;
	}



 $sql_clienti_concorrenti = "SELECT clienti_concorrenti  FROM  concorrenza_clienti  where id_cliente_primario = ".mysql_real_escape_string($id_cliente)." ";
		$rs_clienti_concorrenti= $db->Execute($sql_clienti_concorrenti);
		if($rs_clienti_concorrenti->rowCount()>0){
			$arr_clienti_concorrenti = $rs_clienti_concorrenti->FetchRow();
			$clienti_concorrenti = $arr_clienti_concorrenti['clienti_concorrenti'];



			$sql_check = "SELECT programmazione.* FROM offerte_cliente join programmazione on programmazione.id_offerta_cliente=offerte_cliente.id_offerta_cliente  where id_cliente in (".mysql_real_escape_string($clienti_concorrenti).") and (programmazione.prenota_dal<".$prenota_al." and programmazione.prenota_al>".$prenota_dal.") and offerte_cliente.id_cliente != ".mysql_real_escape_string($id_cliente)." and offerte_cliente.id_offerta=".$id_offerta;
			//echo $sql_check;die;
	        $rs_check= $db->Execute($sql_check);
	          if($rs_check->rowCount()>0){


				$ris = "false";
				 return $ris;
			  }
		}



 return $ris;
 }

function validateDateForm($date)
{
    $d = DateTime::createFromFormat('d/m/Y', $date);
    return $d && $d->format('d/m/Y') === $date;
}
