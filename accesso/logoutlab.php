<?php
 $titolo_pagina = "Logout";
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
 <TABLE WIDTH="100%" BORDER="0" ALIGN="center" CELLPADDING="3" CELLSPACING="0" BGCOLOR="<?php echo $colore_sfondo_sito;?>">
  <TR>
   <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR>
  <TR>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   <TD CLASS="testo10"><B>Ora sei disconnesso dal sistema.</B><BR>Queste sono le operazioni che ti &egrave; consentito intraprendere:</TD>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR>
  <TR>
   <TD COLSPAN="3"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR>
  <!--TR>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   <TD ALIGN="RIGHT" CLASS="testo10"><A HREF="/" CLASS="testo10">Pagina iniziale</A></TD>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR-->
  <TR>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   <TD CLASS="testo10">- Rieffettuare il Login premendo <A HREF="/" CLASS="testo10">qui</A></TD>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR>
  <!--TR>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
   <TD ALIGN="RIGHT" CLASS="testo10"><A HREF="./dimenticata_password.php" CLASS="testo10">Hai dimenticato la password?</A></TD>
   <TD CLASS="testo10"><IMG SRC="/images/spaziatore.gif" WIDTH="8"></TD>
  </TR-->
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
