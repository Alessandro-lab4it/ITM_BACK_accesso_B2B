<?php
 echo "\n";
 echo "<!--\n";
 echo "*******************************************************\n";
 echo "****** Start Navigatore Sinistro - Copyright ETI ******\n";
 echo "*******************************************************\n";
 echo "-->\n";
 $colore_separatori_menu = $colore_cat;
?>
 <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="100%" BORDER="0" ALIGN="center">
  <TR VALIGN="top">
   <?php
    if (isset($navigatore_sin) AND (count($navigatore_sin)>0)) {
   ?>
     <TD WIDTH="162" ALIGN="left">
      <IMG HEIGHT="1" WIDTH="162" ALT="" SRC="/images/spaziatore.gif"><BR>
      <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="154" BORDER="0">
       <?php
        //if (isset($navigatore_sin)) {
        //if (count($navigatore_sin)>0) {
        foreach ($navigatore_sin as $link => $titolo) {
         echo "<TR>\n";
         echo "<TD BGCOLOR=\"$colore_separatori_menu\"><IMG HEIGHT=\"1\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
         echo "</TR>\n";
         echo "<TR>\n";
         if ($titolo_pagina == $titolo) {
          echo "<TD HEIGHT=\"23\" BGCOLOR=\"$colore_cat\">&nbsp;<A CLASS=\"NavSinSu\" HREF=\"$link\">$titolo</A></TD>\n";
         } //if
         else {
          echo "<TD HEIGHT=\"23\">&nbsp;<A CLASS=\"NavSin\" HREF=\"$link\">$titolo</A></TD>\n";
         } //else
         echo "</TR>\n";
        } //foreach
        echo "<TR>\n";
        echo "<TD BGCOLOR=\"$colore_separatori_menu\"><IMG HEIGHT=\"1\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
        echo "</TR>\n";
        //} //if
        //} //if
        //else {
        //echo "<TR>\n";
        //echo "<TD><IMG HEIGHT=\"2\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
        //echo "</TR>\n";
        //echo "<TR>\n";
        //echo "<TD BGCOLOR=\"$colore_separatori_menu\"><IMG HEIGHT=\"1\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
        //echo "</TR>\n";
        //echo "<TR>\n";
        //echo "<TD><IMG HEIGHT=\"1\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
        //echo "</TR>\n";
        //} //else
        //$var_file = stat($indirizzo_file_system_pagina_corrente);
       ?>
       <!--TR>
        <TD><IMG HEIGHT="5" WIDTH="1" ALT="" SRC="/images/spaziatore.gif"></TD>
       </TR>
       <TR ALIGN="right" VALIGN="middle">
        <TD CLASS="Grigio">Ultima Modifica</TD>
       </TR>
       <TR ALIGN="right" VALIGN="middle">
        <TD CLASS="Grigio"><?php echo $titolo_pagina;?></TD>
       </TR>
       <TR ALIGN="right" VALIGN="middle">
        <?php //echo "<TD CLASS=\"Grigio\">".formatTimestamp($var_file['9'])."</TD>\n";?>
       </TR>
       <TR>
        <TD><IMG HEIGHT="5" WIDTH="1" ALT="" SRC="/images/spaziatore.gif"></TD>
       </TR>
       <TR>
        <TD BGCOLOR="<?php echo $colore_separatori_menu; ?>"><IMG HEIGHT="1" WIDTH="1" ALT="" SRC="/images/spaziatore.gif"></TD>
       </TR-->
      </TABLE>
     </TD>
     <TD WIDTH="1"><IMG HEIGHT="1" WIDTH="1" ALT="" SRC="/images/spaziatore.gif"></TD>
     <TD WIDTH="8"><IMG HEIGHT="1" WIDTH="8" ALT="" SRC="/images/spaziatore.gif"></TD>
   <?php
    } //if
   ?>
   <TD WIDTH="100%">
    <TABLE CELLSPACING="1" CELLPADDING="1" WIDTH="100%" BORDER="0">
     <TR BGCOLOR="<?php echo $colore_cat; ?>">
      <TD>
<?php
 echo "<!--\n";
 echo "*****************************************************\n";
 echo "****** End Navigatore Sinistro - Copyright ETI ******\n";
 echo "*****************************************************\n";
 echo "-->\n";

?>
