<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");
 function insertfile($db, $id, $path, $table, $blob_field, $key) {
  if (!file_exists($path)) {
   $stato_ritorno = "Errore controllo file - Impossibile trovare il file ".$path."";
  } //if
  else {
   if (!$db->UpdateBlobFile($table, $blob_field, $path, $key.'='.$id, 'BLOB')) {
    $stato_ritorno = "Errore di UpdateBlobFile - ".$db->ErrorMsg()."";
   } //if
   else {
    $stato_ritorno = "OK";
   } //else
  } //else
  return $stato_ritorno;
 } //function insertfile

 /*if (isset($_FILES['fileutente'])) {
 $path = $_FILES['fileutente']['tmp_name'];
 insertfile($db, 19, $path, 'PROGETTI', 'IMG_1', 'ID');
 echo "<img src=\"/include/get_blob_image.php?id=19&blob_field=IMG_1&table=PROGETTI&key=ID\"><BR>";
 echo "<html>";
 echo "<head><title>Upload di immagini BLOB con ADOdb</title></head>";
 echo "<body>";
 echo "<form enctype=\"multipart/form-data\" action=\"".$_SERVER['PHP_SELF']."\" method=\"POST\">";
 echo "File Immagine: <input name=\"fileutente\" type=\"file\">";
 echo "<input type=\"submit\" value=\"Upload\">";
 echo "<input type=\"hidden\" name=\"MAX_FILE_SIZE\" value=\"3000\">";
 echo "</form>";
 echo "</body>";
 echo "</html>";*/
