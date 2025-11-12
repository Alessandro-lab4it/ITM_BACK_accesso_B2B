<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 $pagina_protetta = new Accesso_utente;
 $errore = "";
 //proteggo anche questa pagina
 $pagina_protetta->pagina_accesso($_SERVER['PHP_SELF'], $_SERVER['QUERY_STRING']);
 if (isset($_POST['dati_utente'])) {
  stripslashes_ckeck();
  //metodo per la modifica
  $pagina_protetta->aggiorna_utente($_POST['email_utente'], $_POST['nome_utente'], $_POST['cognome_utente']);
  $errore_app = $pagina_protetta->messaggio;
  if (isset($errore_app)) {
   $errore .= "<BR>".$errore_app;
  } //if
  $pagina_protetta->recupera_info_utente();
 } //if
 $pagina_protetta->recupera_info_utente();
 $titolo_pagina = "Profilo Utente";
 $colore_cat = "#0042F0";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/head.php");

 $num_bread_crumb = 48;
 require_once($_SERVER['DOCUMENT_ROOT']."/include/bread_crumb.php");

 require_once($_SERVER['DOCUMENT_ROOT']."/accesso/et_nav_sin.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/include/nav_sin.php");
 echo "\n";
 echo "<!--\n";
 echo "*********************************************\n";
 echo "****** Start Contenuto - Copyright ETI ******\n";
 echo "*********************************************\n";
 echo "-->\n";
?>
 <SCRIPT LANGUAGE="Javascript" SRC="/include/check-profilo.js"></SCRIPT>
 <?php
  if (isset($errore) AND ($errore != "")) {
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
  else {
 ?>
   <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
    <TR>
     <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
    <TR ALIGN="left">
     <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
     <TD><FONT CLASS="testo10"><B>Questo form permette la modifica dell&acute;Account utente</B><BR>I campi con * sono obbligatori.</FONT></TD>
     <TD><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    </TR>
    <TR>
     <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
    </TR>
   </TABLE>
 <?php
  } //else
 ?>
 <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
  <FORM NAME="account" ONSUBMIT="return ValidateAccount();" METHOD="post" ACTION="<?php echo $_SERVER['PHP_SELF']; ?>">
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10">Login:</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10"><?php echo $pagina_protetta->utente; ?></b></TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <?php
    echo $pagina_protetta->crea_form_campi("nome_utente", "Nome:", false, 35);
   ?>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <?php
    echo $pagina_protetta->crea_form_campi("cognome_utente", "Cognome:", true, 35);
   ?>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <?php
    echo $pagina_protetta->crea_form_campi("email_utente", "E-mail:", true, 35);
   ?>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10">Ultimo Accesso:</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10"><?php echo formatDateFromDB($pagina_protetta->ultimo_accesso); ?></TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD ALIGN="CENTER" COLSPAN="4" CLASS="testo10"><input type="submit" CLASS="testo10" name="dati_utente" value="Salva (Account Utente)"></TD>
   </TR>
   <TR>
    <TD COLSPAN="3"><IMG HEIGHT="7" ALT="" SRC="/images/spaziatore.gif"></TD>
   </TR>
  </FORM>
 </TABLE>
</TD>
<?php
 echo "<!--\n";
 echo "*******************************************\n";
 echo "****** End Contenuto - Copyright ETI ******\n";
 echo "*******************************************\n";
 echo "-->\n";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/foot.php");
?>
