<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/classes/classe_accesso_utenti/classe_accesso_utenti.php");
 $accesso_negato = new Accesso_utente;
 $titolo_pagina = "Accesso Negato";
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
?>
       <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="0" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
        <TR>
         <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
         <TD CLASS="testo10"><B>Non &egrave; consentito eseguire l&acute;operazione con questo tipo di account!</B></TD>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
         <TD ALIGN="RIGHT" CLASS="testo10"><a href="/menu/" CLASS="testo10">Pagina iniziale</a></TD>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
         <TD ALIGN="CENTER"><IMG SRC="/images/accessonegato.jpg" border="0"></TD>
         <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
        </TR>
        <TR>
         <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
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
