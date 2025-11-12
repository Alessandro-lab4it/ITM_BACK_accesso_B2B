<?php
 if (stripos($_SERVER['PHP_SELF'],"funzioni_db.php")!==false) {
  Header("Location: ../index.php");
  die();
 } //if

 class sql_db {
  var $db_connect_id;
  var $query_result;
  var $row = array();
  var $rowset = array();
  var $num_queries = 0;
  var $in_transaction = 0;

  // Costruttore di classe
  function sql_db($sqlserver, $sqluser, $sqlpassword, $database, $persistency = true) {
   $this->persistency = $persistency;
   $this->utente = $sqluser;
   $this->password = $sqlpassword;
   $this->server = $sqlserver;
   $this->dbname = $database;
   $this->db_connect_id = ($this->persistency) ? mysql_pconnect($this->server, $this->utente, $this->password) : mysql_connect($this->server, $this->utente, $this->password);
   if ($this->db_connect_id) {
    if ($database != "") {
     $this->dbname = $database;
     $dbselect = mysql_select_db($this->dbname);
     if (!$dbselect) {
      mysql_close($this->db_connect_id);
      $this->db_connect_id = $dbselect;
     } //if
    } //if
    return $this->db_connect_id;
   } //if
   else {
    return false;
   } //else
  } //function sql_db

  function sql_close() {
   if ($this->db_connect_id) {
    // Commit
    if($this->in_transaction) {
     mysql_query("COMMIT", $this->db_connect_id);
    } //if
    return mysql_close($this->db_connect_id);
   } //if
   else {
    return false;
   } //else
  } //function sql_close

  // Metodo per la query
  function sql_query($query = "", $transaction = FALSE) {
   // Rimuovi eventuali query precedenti
   unset($this->query_result);
   if ($query != "") {
    $this->num_queries++;
    if ($transaction == 'BEGIN_TRANSACTION' && !$this->in_transaction) {
     $result = mysql_query("BEGIN", $this->db_connect_id);
     if (!$result) {
      return false;
     } //if
     $this->in_transaction = TRUE;
    } //if
    $this->query_result = mysql_query($query, $this->db_connect_id);
   } //if
   else {
    if ($transaction == 'END_TRANSACTION' && $this->in_transaction) {
     $result = mysql_query("COMMIT", $this->db_connect_id);
    } //if
   } //else
   if ($this->query_result) {
    unset($this->row[$this->query_result]);
    unset($this->rowset[$this->query_result]);
    if ( $transaction == 'END_TRANSACTION' && $this->in_transaction ) {
     $this->in_transaction = FALSE;
     if (!mysql_query("COMMIT", $this->db_connect_id)) {
      mysql_query("ROLLBACK", $this->db_connect_id);
      return false;
     } //if
    } //if
    return $this->query_result;
   } //if
   else {
    if ($this->in_transaction) {
     mysql_query("ROLLBACK", $this->db_connect_id);
     $this->in_transaction = FALSE;
    } //if
    return false;
   } //else
  } //function sql_query

  // Altri metodi di base
  function sql_numrows($query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   return ($query_id) ? mysql_num_rows($query_id) : false;
  } //function sql_numrows

  function sql_affectedrows() {
   return ($this->db_connect_id) ? mysql_affected_rows($this->db_connect_id) : false;
  } //function sql_affectedrows

  function sql_numfields($query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   return ($query_id) ? mysql_num_fields($query_id) : false;
  } //function sql_numfields

  function sql_fieldname($offset, $query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   return ($query_id) ? mysql_field_name($query_id, $offset) : false;
  } //function sql_fieldname

  function sql_fieldtype($offset, $query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   return ($query_id) ? mysql_field_type($query_id, $offset) : false;
  } //function sql_fieldtype

  function sql_fetchrow($query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   if ($query_id) {
    $this->row[(int)$query_id] = mysql_fetch_array($query_id, MYSQL_ASSOC);
    return $this->row[(int)$query_id];
   } //if
   else {
    return false;
   } //else
  } //function sql_fetchrow

  function sql_fetchrowset($query_id = 0) {
	   $result = false;
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   if ($query_id) {
    unset($this->rowset[(int)$query_id]);
    unset($this->row[(int)$query_id]);
    while ($this->rowset[(int)$query_id] = mysql_fetch_array($query_id, MYSQL_ASSOC)) {
     $result[] = $this->rowset[(int)$query_id];
    } //while
    return $result;
   } //if
   else {
    return false;
   } //else
  } //function sql_fetchrowset

  function sql_fetchfield($field, $rownum = -1, $query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   if ($query_id) {
    if ($rownum > -1) {
     $result = mysql_result($query_id, $rownum, $field);
    } //if
    else {
     if (empty($this->row[$query_id]) && empty($this->rowset[$query_id])) {
      if ($this->sql_fetchrow()) {
       $result = $this->row[$query_id][$field];
      } //if
     } //if
     else {
      if ($this->rowset[$query_id]) {
       $result = $this->rowset[$query_id][$field];
      } //if
      elseif ($this->row[$query_id]) {
       $result = $this->row[$query_id][$field];
      } //elseif
     } //else
    } //else
    return $result;
   } //if
   else {
    return false;
   } //else
  } //function sql_fetchfield

  function sql_rowseek($rownum, $query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   return ($query_id) ? mysql_data_seek($query_id, $rownum) : false;
  } //function sql_rowseek

  function sql_nextid() {
   return ($this->db_connect_id) ? mysql_insert_id($this->db_connect_id) : false;
  } //function sql_nextid

  function sql_freeresult($query_id = 0) {
   if (!$query_id) {
    $query_id = $this->query_result;
   } //if
   if ($query_id) {
    unset($this->row[$query_id]);
    unset($this->rowset[$query_id]);
    mysql_free_result($query_id);
    return true;
   } //if
   else {
    return false;
   } //else
  } //function sql_freeresult

  function sql_error() {
   $result['message'] = mysql_error($this->db_connect_id);
   $result['code'] = mysql_errno($this->db_connect_id);
   return $result;
  } //function sql_error
 } //class sql_db

?>