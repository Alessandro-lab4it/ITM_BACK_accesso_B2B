<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");
 if (isset($_REQUEST['blob_field'])) {
  $blob_field = $_REQUEST['blob_field'];
 } //if
 if (isset($_REQUEST['blob_type'])) {
  $blob_type = $_REQUEST['blob_type'];
 } //if
 if (isset($_REQUEST['table'])) {
  $table = $_REQUEST['table'];
 } //if
 if (isset($_REQUEST['key'])) {
  $key = $_REQUEST['key'];
 } //if
 if (isset($_REQUEST['id'])) {
  $id = $_REQUEST['id'];
 } //if
 $rs = $db->Execute("SELECT ".$blob_field.", ".$blob_type." FROM ".$table." WHERE ".$key." = ".$id);
 $row = $rs->FetchRow();
 header("Content-type: $row[1]");
 echo $row[0];
?>
