<?php
 echo "\n";
 echo "<!--\n";
 echo "*****************************************\n";
 echo "****** Start Piede - Copyright ETI ******\n";
 echo "*****************************************\n";
 echo "-->\n";
 $colore_piede = "#0042F0";
 $colore_linea_separazione = "#65FF00";
?>
          </TD>
         </TR>
        </TABLE>
       </TD>
      </TR>
     </TABLE>
    </TD>
   </TR>
   <TR>
    <TD HEIGHT="5"><IMG ALT="" SRC="/images/spaziatore.gif" HEIGHT="5"></TD>
   </TR>
   <TR>
    <TD>
     <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="100%" BGCOLOR="<?php echo $colore_piede; ?>" BORDER="0" ALIGN="center">
      <TR>
       <TD BGCOLOR="<?php echo $colore_linea_separazione; ?>"><IMG HEIGHT="1" WIDTH="1" ALT="" SRC="/images/spaziatore.gif"></TD>
      </TR>
      <TR>
       <TD ALIGN="middle">
        <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="100%" BGCOLOR="<?php echo $colore_piede; ?>" BORDER="0">
         <TR>
          <TD WIDTH="10"><IMG HEIGHT="1" ALT="" SRC="/images/spaziatore.gif" WIDTH="10"></TD>
          <?php
           if (isset($_SESSION['utente']) && isset($_SESSION['pwd_utente']) && (!$errore_conn)) {
            echo "<TD WIDTH=\"500\" ALIGN=\"LEFT\" CLASS=\"piede\">\n";
            //echo "<script type=\"text/javascript\" language=\"JavaScript\">\n";
            //echo "<!--\n";
            //echo "document.write('JS <img src=\"/images/ok.gif\" border=\"0\"> - ');\n";
            //echo "document.write('CN <img src=\"/images/ok.gif\" border=\"0\"><BR>');\n";
            //echo "-->\n";
            //echo "</script>\n";
            //echo "<noscript>\n";
            //echo "JS <img src=\"/images/ko.gif\" border=\"0\"> - \n";
            //echo "CN <img src=\"/images/ok.gif\" border=\"0\"><BR><BR>\n";
            //echo "</noscript>\n";
            echo "<A CLASS=\"piede\" HREF=\"/accesso/cambio_password.php\">Cambio Password</A>&nbsp;-&nbsp;";
            echo "<A CLASS=\"piede\" HREF=\"/accesso/profilo_utente.php\">Profilo</A>&nbsp;-&nbsp;";
            echo "<A CLASS=\"piede\" HREF=\"/menu/index.php\">Menu</A>&nbsp;-&nbsp;";
            echo "<A CLASS=\"piede\" HREF=\"/accesso/loginlab.php?azione=log_out\">Logout</a>";
            echo "</TD>\n";
           } //if
           /*
           elseif (!$errore_conn) {
            echo "<TD WIDTH=\"230\" CLASS=\"piede\" ALIGN=\"LEFT\">\n";
            echo "<script type=\"text/javascript\" language=\"JavaScript\">\n";
            echo "<!--\n";
            echo "document.write('JS <img src=\"/images/ok.gif\" border=\"0\"> - ');\n";
            echo "document.write('CN <img src=\"/images/ok.gif\" border=\"0\"><BR>');\n";
            echo "document.write('<A CLASS=\"piede\" HREF=\"/accesso/loginlab.php\">Login</A>&nbsp;');\n";
            echo "-->\n";
            echo "</script>\n";
            echo "<noscript>\n";
            echo "JS <img src=\"/images/ko.gif\" border=\"0\"> - \n";
            echo "CN <img src=\"/images/ok.gif\" border=\"0\"><BR><BR>\n";
            echo "</noscript>\n";
            echo "</TD>\n";
           } //elseif
           else {
            echo "<TD WIDTH=\"230\" CLASS=\"piede\" ALIGN=\"LEFT\">\n";
            echo "<script type=\"text/javascript\" language=\"JavaScript\">\n";
            echo "<!--\n";
            echo "document.write('JS <img src=\"/images/ok.gif\" border=\"0\"> - ');\n";
            echo "document.write('CN <img src=\"/images/ko.gif\" border=\"0\"><BR><BR>');\n";
            echo "-->\n";
            echo "</script>\n";
            echo "<noscript>\n";
            echo "JS <img src=\"/images/ko.gif\" border=\"0\"> - \n";
            echo "CN <img src=\"/images/ko.gif\" border=\"0\"><BR><BR>\n";
            echo "</noscript>\n";
            echo "</TD>\n";
           } //else
           */
          ?>
          <TD CLASS="piede" VALIGN="top" ALIGN="right" WIDTH="230"><IMG HEIGHT="8" ALT="" SRC="/images/spaziatore.gif" WIDTH="1"><BR>
           <?php
            /*if (isset($_SESSION['utente']) && isset($_SESSION['pwd_utente']) && (!$errore_conn)) {
             echo "<A CLASS=\"piede\" HREF=\"/help/1_0_Rel_Manuale_Utente_CMS.pdf\">Help</A>";
            } //if*/
           ?>
           <BR><IMG HEIGHT="8" ALT="" SRC="/images/spaziatore.gif" WIDTH="1">
          </TD>
          <TD WIDTH="10"><IMG HEIGHT="1" ALT="" SRC="/images/spaziatore.gif" WIDTH="10"></TD>
         </TR>
         <TR BGCOLOR="#FFFFFF">
          <TD COLSPAN="4" VALIGN="top" ALIGN="right" class="Grigio"><IMG HEIGHT="8" ALT="" SRC="/images/spaziatore.gif" WIDTH="1">Copyright &copy; 2009-2014 Eurotours Italia s.r.l. :: <!--A CLASS="Grigio" HREF="#foot" onclick="MM_openBrWindow('http://back.eurotoursitalia.it/disclaimer.php?cap=3','','scrollbars=yes,width=600,height=500')">Info e Aspetti legali</A--><BR><IMG HEIGHT="8" ALT="" SRC="/images/spaziatore.gif" WIDTH="1"></TD>
         </TR>
        </TABLE>
       </TD>
      </TR>
     </TABLE>
    </TD>
   </TR>
  </TABLE>
  <a name="foot"></a>
 </BODY>
</HTML>
<?php
 echo "<!--\n";
 echo "***************************************\n";
 echo "****** End Piede - Copyright ETI ******\n";
 echo "***************************************\n";
 echo "-->\n";
 clearstatcache();
?>
