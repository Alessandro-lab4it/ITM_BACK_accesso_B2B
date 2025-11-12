<?php
 echo "\n";
 echo "<!--\n";
 echo "**************************************************\n";
 echo "****** Start Navigatore Top - Copyright ETI ******\n";
 echo "**************************************************\n";
 echo "-->\n";
 $colore_separatori_menu = $colore_cat;
?>
 <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="100%" BORDER="0" ALIGN="center">
  <?php
   if (isset($navigatore_top)) {
    if (count($navigatore_top)>0) {
    ?>
     <TR VALIGN="top">
      <TD WIDTH="100%">
       <TABLE CELLSPACING="1" CELLPADDING="1" WIDTH="100%" BORDER="0">
        <TR BGCOLOR="<?php echo $colore_separatori_menu?>">
         <TD>
          <TABLE width="100%" BORDER="0" CELLPADDING="0" CELLSPACING="0">
           <TR>
            <TD ALIGN="center" BGCOLOR="#ffffff">
             <TABLE CELLSPACING="0" CELLPADDING="0" WIDTH="100%" BORDER="0">
              <tr>
                <?php
                 $i=1;
                 $width = round((750-count($navigatore_top)+1)/count($navigatore_top),2);
                 foreach ($navigatore_top as $link => $titolo) {
                  if ($i != 1) {
                   echo "<TD WIDTH=\"1\" height=\"18\" BGCOLOR=\"$colore_separatori_menu\"><IMG HEIGHT=\"1\" WIDTH=\"1\" ALT=\"\" SRC=\"/images/spaziatore.gif\"></TD>\n";
                  } //if
                  if ($titolo_pagina == $titolo) {
                   echo "<TD width=\"".$width."\" align=\"center\" CLASS=\"NavTop\" BGCOLOR=\"$colore_cat\">&nbsp;<A CLASS=\"NavTopSu\" HREF=\"$link\">$titolo</A></TD>\n";
                  } //if
                  else {
                   echo "<TD width=\"".$width."\" align=\"center\" CLASS=\"NavTop\">&nbsp;<A CLASS=\"NavTop\" HREF=\"$link\">$titolo</A></TD>\n";
                  } //else
                  $i++;
                 } //foreach
                ?>
              </tr>
             </table>
            </td>
           </tr>
          </table>
         </td>
        </tr>
       </table>
      </td>
     </tr>
    <?php
    } //if
   } //if
  ?>
  <TR VALIGN="top">
   <TD WIDTH="100%">
    <TABLE CELLSPACING="1" CELLPADDING="1" WIDTH="100%" BORDER="0">
     <TR BGCOLOR="<?php echo $colore_cat; ?>">
      <TD>
<?php
 echo "<!--\n";
 echo "************************************************\n";
 echo "****** End Navigatore Top - Copyright ETI ******\n";
 echo "************************************************\n";
 echo "-->\n";
?>