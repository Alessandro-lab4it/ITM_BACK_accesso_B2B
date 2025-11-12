<?php

 //and $_SERVER['HTTP_HOST']!="backoffice.eurotoursitalia.it"


if(strpos($_SERVER['HTTP_HOST'],"lab4it.local")===false and $_SERVER['HTTP_HOST']!="pannello.eurotoursitalia.it"){
?>
<meta http-equiv="refresh" content="0; url=http://pannello.eurotoursitalia.it/">
<?php
die;
}

 require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/include/mail_expired_password.php");

 //Da usare per i test
 $my_access = new Accesso_utente;
 $my_access->lettura_login();
 //usare questo selettore per i messaggi in altre lingue
 //$my_access->lingua = "en";
 //variabili necessarie per attivare/aggiornare l'account/password
 if (isset($_GET['attivo']) && isset($_GET['ident'])) {
  stripslashes_ckeck();
  //usare questo (true/false) per arrestare l'attivazione automatica
  //$my_access->attivazione_automatica = false;
  //metodo di attivazione
  $my_access->attivazione_account($_GET['attivo'], $_GET['ident']);
 } //if
 //variabili necessarie per attivare/modificare il nuovo indirizzo e-mail
 if (isset($_GET['validazione']) && isset($_GET['id'])) {
  stripslashes_ckeck();
  //metodo di validazione
  $my_access->validazione_email($_GET['validazione'], $_GET['id']);
 } //if
 if (isset($_POST['Submit'])) {
  //usa un cookie per registrare il login
  $my_access->salva_login = (isset($_POST['ricorda'])) ? $_POST['ricorda'] : "no";
  //se questo è a true allora l'ultimo accesso viene salvato nel database
  $my_access->conta_visite = true;
  //chiama il metodo di login
  $my_access->login_utente($_POST['login'], $_POST['password'], "");
 } //if
 if (isset($_GET['azione']) && $_GET['azione'] == "log_out") {
  //metodo per il log out
  $my_access->log_out();
 } //if
 $errore = $my_access->messaggio;
 //$my_access->recupera_info_utente();
 //$_SESSION['id_operatore']=$my_access->id;
 $titolo_pagina = "Login";
 $colore_cat = "#0042F0";

 require_once($_SERVER['DOCUMENT_ROOT']."/include/head.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/accesso/et_nav_sin.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/include/nav_sin.php");
 echo "\n";
 echo "<!--\n";
 echo "*********************************************\n";
 echo "****** Start Contenuto - Copyright ETI ******\n";
 echo "*********************************************\n";
 echo "-->\n";
 if (isset($errore) AND ($errore != "")) {
  $Log->addLog("login - ERRORE:".strip_tags($errore));
?>

  <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
   <TR>
    <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
   </TR>
   <TR ALIGN="left">
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD><FONT CLASS="testo10"><B>Messaggi:</B></FONT></TD>
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR ALIGN="left">
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD><?php echo $errore;?></TD>
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
   </TR>
  </TABLE>
<?php
 } //if
 elseif (!$errore_conn) {
?>
  <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
   <TR>
    <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
   </TR>
   <TR ALIGN="left">
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <!--TD><FONT CLASS="testo10"><B>Inserire Login e Password e premere &laquo;Login&raquo;</B><BR>&laquo;Ricorda login&raquo; ripropone i dati al prossimo accesso (necessita i cookie attivati).</FONT></TD-->
    <TD ALIGN="center"><FONT CLASS="testo10"><B>Inserire Login e Password e premere &laquo;Login&raquo;</B></FONT></TD>
    <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
   </TR>
  </TABLE>
<?php
 } //else
 if (!$errore_conn) {
?>
  <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
  <TR>
  <TD>
  <TABLE WIDTH="100" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
   <FORM NAME="form1" METHOD="POST" ACTION="<?php echo $_SERVER['PHP_SELF']; ?>">
    <TR>
     <TD COLSPAN="5"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
    <TR>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10">Login:</TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10"><INPUT TYPE="text" CLASS="testo10" NAME="login" SIZE="20" VALUE="<?php echo (isset($_POST['login'])) ? $_POST['login'] : $my_access->utente; ?>"></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10">Password:</TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10"><INPUT TYPE="password" CLASS="testo10" NAME="password" SIZE="20" VALUE="<?php echo (isset($_POST['password'])) ? $_POST['password'] : $my_access->pwd_utente; ?>"></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <!--TR>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10">Ricorda login:</TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10"><INPUT TYPE="checkbox" CLASS="testo10" NAME="ricorda" VALUE="si"<?php echo ($my_access->e_cookie == true) ? " checked" : ""; ?>></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR-->
    <!--TR>
     <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10">Database:</TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD CLASS="testo10">
      <select name="database_in_uso" CLASS="testo10">
      <?php
       /*$sql = "SELECT db_cliente, intestazione FROM clienti ORDER BY intestazione ASC";
       $rs = &$db->Execute($sql);
       while ($arr_databases = $rs->FetchRow()) {
        $nome_db = $arr_databases['db_cliente'];
        $intestazione = $arr_databases['intestazione'];
        echo "<option value=\"".$nome_db."\">".$intestazione." - ".$nome_db."</option>";
       } //while*/
      ?>
      </select>
     </TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR-->
    <TR>
     <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD ALIGN="CENTER" CLASS="testo10"><input type="submit" CLASS="testo10" name="Submit" value="Login"></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="5"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
    <!--TR>
     <TD ALIGN="RIGHT" COLSPAN="4" CLASS="testo10"><a href="./dimenticata_password.php" CLASS="testo10">Dimenticata la password?</a></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR-->
    <!--TR>
     <TD ALIGN="RIGHT" COLSPAN="4" CLASS="testo10"><A HREF="/" CLASS="testo10">Pagina iniziale</A></TD>
     <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR-->
   </FORM>
  </TABLE>
  </TR>
  </TD>
  </TABLE>
  <SCRIPT LANGUAGE="Javascript">
   <!--
    document.form1.login.focus();
   -->
  </SCRIPT>
<?php
 } //if
 else {
  //java_redir("/index.php");
  $Log->addLog("ERRORE:".strip_tags($errore_conn));
  echo "Errore di connessione!";
 } //else
 echo "<!--\n";
 echo "*******************************************\n";
 echo "****** End Contenuto - Copyright ETI ******\n";
 echo "*******************************************\n";
 echo "-->\n";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/foot.php");
?>
