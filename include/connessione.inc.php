<?php


/*try {
  $db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
  $db->exec("set names utf8");
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {

    echo "Errore connessione DB.";
    die;
}*/



 require_once($_SERVER['DOCUMENT_ROOT']."/classes/adodb/adodb-exceptions.inc.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/adodb/adodb.inc.php");

 
 try {
  $errore_conn = false;
  if (!empty($driver)) {
   $db = ADONewConnection($driver);
   if ($base_dati=="oracle") {
    $db->NLS_DATE_FORMAT = $formato_data_oracle;
    $db->charSet = 'UTF8';
   } //if
   //$db->debug=99;
   $db->NConnect($host, $userid, $pwd, $database);
   

   if ($base_dati=="mysql") {
	  $sql = "set names utf8";
    $risultato_sql = $db->Execute($sql);	 
   } //if
   if ($base_dati=="oracle") {
    $sql = "ALTER SESSION SET NLS_LANGUAGE=$lingua_oracle";
    $risultato_sql = $db->Execute($sql);
   } //if
  } //if
  else {
   //echo "<center><H5><font color=\"red\">ERRORE: Driver del motore di database non definito!</font></H5></center>";
   $errore_conn = true;
  } //else
 } //try
 catch (exception $e) {
  //echo "<center><H5><font color=\"red\">ERRORE: Connessione Fallita!</font></H5></center>";

  echo var_export($e,true);
  $errore_conn = true;
 } //catch

 die;

?>
