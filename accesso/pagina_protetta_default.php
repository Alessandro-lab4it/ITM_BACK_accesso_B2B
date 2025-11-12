<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 // INIZIO PROTEZIONE PAGINA
  //imposta il livello di protezione della pagina
 $livello_protezione_pagina = 1;
 $pagina_protetta = new Accesso_utente;
 //inserire questa riga solo se il login e' su un'altra pagina
 //$pagina_protetta->pagina_login = "/classes/classe_accesso_utenti/loginlab.php";
 //settare solo questo metodo per proteggere la pagina
 $pagina_protetta->pagina_accesso("/pagina_protetta_default.php", "", $livello_protezione_pagina);
 if (isset($_GET['azione']) && $_GET['azione'] == "log_out") {
  //metodo per il log out
  $pagina_protetta->log_out();
 } //if
 // FINE PROTEZIONE PAGINA
 //require_once($_SERVER['DOCUMENT_ROOT']."prodotti/et_nav_sin.php");
 $titolo_pagina = "Titolo Pagina Protetta";
 $colore_cat = "#0042F0";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/head.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/menu/et_nav_sin.php");
 require_once($_SERVER['DOCUMENT_ROOT']."/include/nav_sin.php");
 echo "<!--\n";
 echo "************************************************\n";
 echo "******** Start Contenuto - Copyright ETI *******\n";
 echo "************************************************\n";
 echo "-->\n";
?>
 <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="3" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
  <TR>
   <TD WIDTH="10"><IMG SRC="/images/spaziatore.gif" WIDTH="10"></TD>
   <TD CLASS="testo10">
    <!-- CONTENUTO -->
   </TD>
   <TD WIDTH="10"><IMG SRC="/images/spaziatore.gif" WIDTH="10"></TD>
  </TR>
 </TABLE>
<?php
 echo "<!--\n";
 echo "************************************************\n";
 echo "******** End Contenuto - Copyright ETI ********\n";
 echo "************************************************\n";
 echo "-->\n";
 require_once($_SERVER['DOCUMENT_ROOT']."/include/foot.php");
?>
