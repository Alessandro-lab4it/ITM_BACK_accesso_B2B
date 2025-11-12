<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");
 $Log->addLog("mail_expired_password - started");
 $sql = "select * from ".TABELLA_UTENTI;

 $rs = $db->prepare($sql);
 $rs->Execute();

 while ($arr_exp_mail = $rs->Fetch()) {  //Row
  $utente = $arr_exp_mail["login"];

  $data_modifica = getdate(strtotime($arr_exp_mail['data_modifica_password']));
  $data_modifica_ore = $data_modifica['hours'];
  $data_modifica_minuti = $data_modifica['minutes'];
  $data_modifica_secondi = $data_modifica['seconds'];
  $data_modifica_mese = $data_modifica['mon'];
  $data_modifica_giorno = $data_modifica['mday'];
  $data_modifica_anno = $data_modifica['year'];
  $timestamp_modifica = mktime($data_modifica_ore, $data_modifica_minuti, $data_modifica_secondi, $data_modifica_mese, $data_modifica_giorno, $data_modifica_anno);
  $scadenza = $timestamp_modifica+(PWD_POLICY_EXPIRE-1)*24*3600;
  $scadenza = floor((time()-$scadenza)/24/60/60);

  if ($scadenza>(PWD_POLICY_WARNING_BEFORE_EXPIRE*-1)&&!$arr_exp_mail["pwd_expired_mail_sended"]) {
   if ($scadenza>0) {
    //password scaduta
    $body = "
    ".strtoupper(NOME_SITO_MAIL_EXPIRED)." - CMS

    La password per l'accesso alla stazione editoriale ".NOME_SITO_MAIL_EXPIRED."
    relativa all'utente ".$utente." e' scaduta.
    A partire dal prossimo collegamento la stazione editoriale richiedera'
    di cambiare la password prima di accedervi.


    Questo messaggio e' stato inviato a seguito di un controllo automatizzato
    delle utenze della stazione editoriale ".NOME_SITO_MAIL_EXPIRED."

    Nel caso in cui sia necessaria ulteriore assistenza, contattare:
    ".MAIL_EXPIRED_PASSWORD_FROM;
    $subject = NOME_SITO_MAIL_EXPIRED.' - Password scaduta';
   } //if
   else {
    //avviso prima della scadenza
    $body = "
    ".strtoupper(NOME_SITO_MAIL_EXPIRED)." - CMS

    La password per l'accesso alla stazione editoriale ".NOME_SITO_MAIL_EXPIRED."
    relativa all'utente ".$utente." scadra' tra ".($scadenza*-1)." giorni.

    E' necessario aggiornarla collegandosi alla stazione editoriale ed utilizzando la funzione \"Cambio Password\" (cliccando sul link in fondo alla pagina).


    Questo messaggio è stato inviato a seguito di un controllo automatizzato
    delle utenze della stazione editoriale ".NOME_SITO_MAIL_EXPIRED."

    Nel caso in cui sia necessaria ulteriore assistenza, contattare:
    ".MAIL_EXPIRED_PASSWORD_FROM;
    $subject = NOME_SITO_MAIL_EXPIRED.' - Password in scadenza';
   } //else


   //destinatari
   $destinatari  = $arr_exp_mail['email'];

   /* Per inviare email in formato HTML, si deve impostare l'intestazione Content-type. */
   //$intestazioni  = "MIME-Version: 1.0\r\n";
   //$intestazioni .= "Content-type: text/html; charset=iso-8859-1\r\n";

   /* Per inviare email in formato TXT, si deve impostare l'intestazione Content-type. */
   $intestazioni  = "MIME-Version: 1.0\r\n";
   $intestazioni .= "Content-type: text/plain; charset=ISO-8859-1\r\n";

   /* intestazioni addizionali */
   $intestazioni .= "From: ".MAIL_EXPIRED_PASSWORD_FROM."\r\n";
   $intestazioni .= "Reply-To: ".MAIL_EXPIRED_PASSWORD_FROM."\r\n";
   //$intestazioni .= "Cc: prova@prova.com\r\n";
   //$intestazioni .= "Bcc: testprova@prova.com\r\n";

   // invio email
   if (@mail($destinatari, $subject, $body, $intestazioni)) {
    $note="Mail sent: ".$arr_exp_mail['email'];
    $sql_upd = "update ".TABELLA_UTENTI." set pwd_expired_mail_sended=1 where id=".$arr_exp_mail['id'];
    $rs_upd = &$db->Execute($sql_upd);
   } //if
   else {
    $note="Mail NOT sent To: ".$arr_exp_mail["email"];
   } //else
   $Log->addLog("mail_expired_password - try to send - ".$note);
  } //if
 } //while
 $Log->addLog("mail_expired_password - ended");
?>
