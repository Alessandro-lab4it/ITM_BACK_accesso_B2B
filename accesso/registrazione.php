<?php
require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
//Da usare per i test
error_reporting (E_ALL);
// INIZIO PROTEZIONE PAGINA
//imposta il livello di protezione della pagina
$livello_protezione_pagina = 10;
$pagina_protetta = new Accesso_utente;
//inserire questa riga solo se il login e' su un'altra pagina
//$pagina_protetta->pagina_login = "/classes/classe_accesso_utenti/loginlab.php";
//settare solo questo metodo per proteggere la pagina
$pagina_protetta->pagina_accesso("/menu/index.php", "", $livello_protezione_pagina);
if (isset($_GET['azione']) && $_GET['azione'] == "log_out") {
 //metodo per il log out
 $pagina_protetta->log_out();
} //if
// FINE PROTEZIONE PAGINA
$nuovo_membro = new Accesso_utente;
//usare questo selettore per i messaggi in altre lingue
//$nuovo_membro->lingua = "en";
if (isset($_POST['Submit'])) {
 //metodo per la registrazione
 stripslashes_ckeck();
 $nuovo_membro->registrazione_utente($_POST['login'], $_POST['password'], $_POST['re_password'], $_POST['nome_utente'], $_POST['cognome_utente'], $_POST['email_utente'], $_POST['livello_accesso']);
} //if
//messaggio di errore
$errore = $nuovo_membro->messaggio;
$titolo_pagina = "Utenti";
$colore_cat = "#0042F0";
require_once($_SERVER['DOCUMENT_ROOT']."/include/head.php");

$num_bread_crumb = 42;
require_once($_SERVER['DOCUMENT_ROOT']."/include/bread_crumb.php");

require_once($_SERVER['DOCUMENT_ROOT']."/menu/et_nav_top.php");
require_once($_SERVER['DOCUMENT_ROOT']."/include/nav_top.php");
echo "\n";
echo "<!--\n";
echo "*********************************************\n";
echo "****** Start Contenuto - Copyright ETI ******\n";
echo "*********************************************\n";
echo "-->\n";
?>
<TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="5" BGCOLOR="<?php echo $colore_sfondo_sito?>">
 <TR>
  <TD>
  <?php
  if (isset($errore) AND ($errore != "")) {
   if ($errore == $nuovo_membro->messaggi(43)) {
    java_alert("Utente caricato");
    java_redir("/menu/index.php");
   } //if
  ?>
   <TABLE WIDTH="80%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito?>">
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
  else {
  ?>
   <TABLE WIDTH="80%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito?>">
    <TR>
     <TD COLSPAN="5"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
    <TR ALIGN="left">
     <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD COLSPAN="3"><FONT CLASS="testo10"><B>Questo form permette di registrare un nuovo Account utente</B><BR>I campi con * sono obbligatori.</FONT></TD>
     <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="5"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
   </TABLE>
  <?php
  } //else
  ?>
   <TABLE WIDTH="80%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito?>">
    <FORM NAME="form1" METHOD="post" ACTION="<?php echo $_SERVER['PHP_SELF']; ?>">
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10">Login:</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10"><input type="text" CLASS="testo10" name="login" value="<?php echo (isset($_POST['login'])) ? $_POST['login'] : ""; ?>"> * (min. 6 caratteri)</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10">Password:</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10"><input type="password" CLASS="testo10" name="password" value="<?php echo (isset($_POST['password'])) ? $_POST['password'] : ""; ?>"> * (min. <?php echo PWD_POLICY_MIN_LEN;?> caratteri)</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10">Ridigita Password:</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD CLASS="testo10"><input type="password" CLASS="testo10" name="re_password" value="<?php echo (isset($_POST['re_password'])) ? $_POST['re_password'] : ""; ?>"> * (min. <?php echo PWD_POLICY_MIN_LEN;?> caratteri)</TD>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <?php
      echo $nuovo_membro->crea_form_campi("nome_utente", "Nome:", false, 35);
     ?>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <?php
      echo $nuovo_membro->crea_form_campi("cognome_utente", "Cognome:", true, 35);
     ?>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <?php
      echo $nuovo_membro->crea_form_campi("email_utente", "E-mail:", true, 35);
     ?>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <?php
      echo $nuovo_membro->crea_form_campi("livello_accesso", "Livello Accesso:", true, 5);
	  
     ?>
      <TR>
      <TD COLSPAN="3"></TD>
	  <td colspan="2" class="testo10">
      <?php
	  echo "3 - Utente Tickets<br>5 - Utente Standard<br>10 - Utente Amministratore <br><br>";
	  
     ?>
      </TD>
     </TR>
     <TR>
      <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     </TR>
     <TR>
      <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
      <TD ALIGN="CENTER" COLSPAN="4" CLASS="testo10"><input type="submit" CLASS="testo10" name="Submit" value="Invia dati"></TD>
     </TR>
    </FORM>
   </TABLE>
  </TD>
 </TR>
</TABLE>
<?php
echo "<!--\n";
echo "*******************************************\n";
echo "****** End Contenuto - Copyright ETI ******\n";
echo "*******************************************\n";
echo "-->\n";
require_once($_SERVER['DOCUMENT_ROOT']."/include/foot.php");
?>
