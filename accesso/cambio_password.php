<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 $pagina_protetta = new Accesso_utente;
 $errore = "";
 //proteggo anche questa pagina
 $pagina_protetta->pagina_accesso($_SERVER['PHP_SELF'], $_SERVER['QUERY_STRING']);
 if (isset($_POST['invia_password'])) {
  stripslashes_ckeck();
  //metodo per la modifica della password
  $pagina_protetta->aggiorna_password($_POST['new_pwd'], $_POST['re_new_pwd'], $_POST['old_pwd']);
  $errore_app = $pagina_protetta->messaggio;
  if (isset($errore_app)) {
   $errore .= "<BR>".$errore_app;
  } //if
 } //if
 $pagina_protetta->recupera_info_utente();
 $titolo_pagina = "Modifica Password";
 $colore_cat = "#0042F0";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/head.php");

 $num_bread_crumb = 47;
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
 <?php
  if (isset($errore) AND ($errore != "")) {
   if ($errore_app == $pagina_protetta->messaggi(30)) {
    java_alert("La password e\' stata modificata");
    java_redir("/menu/index.php");
   } //if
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
     <TD><FONT CLASS="testo10"><B>Questo form permette la modifica della Password Utente</B><BR>I campi con * sono obbligatori.<BR>La password ha una durata di <?php echo PWD_POLICY_EXPIRE;?> giorni e deve essere diversa dalle ultime <?php echo PWD_POLICY_LAST_PWDS_TO_CHECK;?> inserite.</FONT></TD>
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
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10">Vecchia Password:</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10"><INPUT TYPE="password" CLASS="testo10" NAME="old_pwd" SIZE="25" VALUE=""> *</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10">Nuova Password:</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10"><INPUT TYPE="password" CLASS="testo10" NAME="new_pwd" SIZE="25" VALUE="<?php echo (isset($_POST['new_pwd'])) ? $_POST['new_pwd'] : ""; ?>"> * (min. <?php echo PWD_POLICY_MIN_LEN?> caratteri)</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10">Ridigita Nuova Password:</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD CLASS="testo10"><INPUT TYPE="password" CLASS="testo10" NAME="re_new_pwd" SIZE="25" VALUE="<?php echo (isset($_POST['re_new_pwd'])) ? $_POST['re_new_pwd'] : ""; ?>"> * (min. <?php echo PWD_POLICY_MIN_LEN?> caratteri)</TD>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD COLSPAN="5"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   </TR>
   <TR>
    <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
    <TD ALIGN="CENTER" COLSPAN="4" CLASS="testo10"><input type="submit" CLASS="testo10" name="invia_password" value="Modifica Password"></TD>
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
 echo "**** End Contenuto - Copyright ETI ****\n";
 echo "*******************************************\n";
 echo "-->\n";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/foot.php");
?>
