<html>
 <head>
  <title>Selezione data</title>
  <style type="text/css">
   <!--
    .norm {font-size:12px;font-family:tahoma, verdanal;color:#000000;}
    .mese {font-size:12px;font-family:tahoma, verdanal;color:#ffffff;}
    #lastMon,#nextMon {position:absolute;width:20px;height:20px;top:2px;left:2px;clip:rect(0 20 20 0);overflow:hidden;background-color:#4682B4;}
    #mon {position:absolute;width:20px;height:20px;top:0px;left:0px;background-color:#4682B4;}
    .fett {font-size:12px;font-family:tahoma, verdana;color:#000000;text-decoration:none;}
    .akt {font-size:12px;font-family:tahoma, verdana;color:#000000;text-decoration:none;background-color:#93F651;}
    .hd {font-size:12px;font-family:tahoma, verdana;color:#000000;text-decoration:none;}
    body {background-color:#4682B4;}
   -->
  </style>
  <script language="javascript1.2">
   <!--
    var nc = !!(document.captureEvents && !document.documentElement);
    var ie = !!document.all;
    var ie4 = !!(!document.documentElement && document.all);
    var dom = !!document.documentElement;
    var nc6 = !!(dom && (!document.all));
    var mac = !!(navigator.userAgent.indexOf("Mac")!=-1);
    var bgC = nc ? 'bgColor' : 'backgroundColor';
    var defPosX = nc? 15 : 10;
    var defPosY = nc? 15 : 7;
    var fSz = 20;
    var fBw = 1;
    var fBc = "#FFFFFF"; //giorni non festivi
    var fBcS = "#DBEAF5"; //giorni festivi
    var tBc = "#87CEFA"; //intestazione giorni
    var kBc = "#798A9B";
    var t_name = new Array("Lu","Ma","Me","Gi","Ve","Sa","Do");
    var m_name = new Array ("Gennaio","Febbraio","Marzo","Aprile","Maggio","Giugno","Luglio","Agosto","Settembre","Ottobre","Novembre","Dicembre");
    var sph = '\<span class="hd"\>';
    var spe = '\</span\>';
    var af_1 = '\<a class="fett" href="#" onclick="auswahl(';
    var ah_1 = '\<a class="akt" href="#" onclick="auswahl(';
    var a_2 = ');return false"\>';
    var a_e = '\</a\>';

    function getParm(string,parm) {
     var startPos = string.indexOf(parm + "=");
     if (startPos > -1) {
      startPos = startPos + parm.length + 1;
      var endPos = string.indexOf("&",startPos);
      if (endPos == -1) {
       endPos = string.length;
      } //if
      return unescape(string.substring(startPos,endPos));
     } //if
     return '';
    } //function getParm

    var passed = self.location.search.substring(1);
    var elName = getParm(passed,'elName');
    var fmName = getParm(passed,'fmName');
	var posizione = getParm(passed,'posizione');

    function init(anno,mese,giorno) {
     var anno;
     aktDate = new Date();
     heute = aktDate.getDate();
     monat = aktDate.getMonth();
     jahr = aktDate.getYear();
     if(giorno != ""){
      heute=giorno;
     } //if
     if(mese != ""){
      monat = mese-1;
     } //if
     if(anno != ""){
      jahr = anno;
     } //if
     if (jahr < 1000) {
      jahr += 2000;
     } //if
     aktJahr = jahr;
     aktMon = monat;

     setTimeout('kal()',200);
    } //function init

    function kal() {
     m_anf = new Date(jahr,monat,1);
     tag_1 = m_anf.getDay();
	 
     m_neu = new Date(jahr, monat + 1 ,1);

	
     /*m_end = m_neu - 864e5;
	 m_lang = new Date(m_end);
     m_lang = m_lang.getDate();*/
	 
	 /** modifica per problema con ultimo giorno del mese di marzo 2013**/
	 m_lang =  new Date(m_neu - 1);
	 m_lang = m_lang.getDate();
    
     var m_txt = sph + "<font class=\"mese\">"+m_name[monat] + "&nbsp;" + jahr +"</font>"+ spe;
     writeDiv(lay('mon'), m_txt);
     var mBr = divBreit(lay('mon'));
     layS('mon').left = (defPosX + 7 * (fSz + fBw) / 2) - (mBr / 2) - 2;
     layS('mon').top = defPosY;
     var fld = new Array();
     for(var k = 1; k < 43; k++) {
      fld[k] = new kalFld(k);
     } //for
     for(var i = 1; i < 43; i++) {
      fld[i].dpl();
     } //for
    } //function kal

    function kalFld(num) {
     this.num = num;
     this.dpl = dpl;
    } //function kalFld

    function dpl() {
     tag_1 = (tag_1 > 0) ? tag_1 : 7;
     var tag = (this.num +1 - tag_1);
     if(jahr < aktJahr) {
      var past = true;
     } //if
     else if(jahr == aktJahr) {
      past = (monat < aktMon)? true : ((monat == aktMon)? ((tag >= heute) ? false : true) : false);
     } //else if
     var now = !!(tag == heute && monat == aktMon && jahr == aktJahr);
     var txtF = af_1 + tag + a_2 + ((tag < 10)? "&nbsp;" + tag : tag) + a_e;
     var txtH = ah_1 + tag + a_2 + ((tag < 10)? "&nbsp;" + tag : tag) + a_e;
     var txtN = txtF;
     var txt = past? txtN : (now? txtH : txtF);
     if ((this.num >= tag_1) && (tag <= m_lang)) writeDiv(lay('feld' + this.num), txt);
     else{
		 writeDiv(lay('feld' + this.num), " &nbsp;");
	 }
    } //function dpl

    function nMon() {
     if (monat < 12) monat += 1;
     if (monat == 12) {
      jahr += 1;
      monat = 0;
     } //function nMon
     kal();
    } //function nMon

    function lMon() {
     if (monat > -1) monat -= 1;
     if (monat == -1) {
      jahr -= 1;
      monat = 11;
     } //if
     kal();
    } ////function lMon

    function lay(num) {
     return (nc? document.layers[num] : (dom? document.getElementById(num) : document.all[num]));
    } //function lay

    function layS(num) {
     return (nc? document.layers[num] : (dom? document.getElementById(num).style : document.all[num].style));
    } //function layS

    function writeDiv(obj,text) {
     if(nc) {
      with (obj.document) {
       open();
       write(text);
       close();
      } //with
     } //if
     if(ie || dom)obj.innerHTML = text;
    } //function writeDiv

    function divBreit(obj) {
     if(dom) obj.style.width = "auto";
     if(nc) return obj.document.width;
     if(ie4 || dom) return obj.offsetWidth;
    } //function divBreit

    function auswahl(num) {
     var myTag = (num < 10)? '0' + num: num;
     var myMon = ((monat + 1) < 10)? '0' + (monat + 1): (monat + 1);
	 //console.log(opener.document.forms[fmName].elements[elName]);
	 if(typeof opener.document.forms[fmName].elements[elName].length === "undefined"){
       opener.document.forms[fmName].elements[elName].value = myTag + "-" + myMon + "-" + jahr;
	 }else{
		 opener.document.forms[fmName].elements[elName][posizione-1].value = myTag + "-" + myMon + "-" + jahr;
	 }
     self.close();
    } //function auswahl

    document.write('\<style TYPE="text/css"\>');
    for (i = 1; i < 43; i++) document.write ((i < 42)? ('#feld' + i + ',') : ('#feld' + i ));
    document.write('{position:absolute;width:' + fSz + 'px;height: ' + fSz + 'px;top:0px;left:0px;background-color:' + fBc + ';clip:rect(0 ' + fSz + ' ' + fSz + ' 0);overflow:hidden;padding:3px;}');
    for (j in t_name) document.write ((j < t_name.length -1)? ('#' + t_name[j] + ',') : ('#' + t_name[j]));
    document.write('{position:absolute;width:' + fSz + 'px;height: ' + fSz + 'px;top:0px;left:0px;background-color:' + tBc + ';clip:rect(0 ' + fSz + ' ' + fSz + ' 0);overflow:hidden;font-family:tahoma, verdana;font-size:12px;color:#ffffff;padding:1px;}');
    document.write('#bg{position:absolute;width:' + (fSz * 7 + fBw * 8) + 'px;height:' + (fSz * 8 + fBw * 9) + 'px;top:0px;left:0px;border:none;}');
    document.write('\</style\>');
   //-->
  </script>
 </head>
 <?php
  $YearLimit = 20;
  if ($_REQUEST['Data_iniziale'] != "") {
   $Data_iniziale = trim($_REQUEST['Data_iniziale']);
   list($Data_inizialegg, $Data_inizialemm, $Data_inizialeaa) = explode("-", $Data_iniziale);
  } //if
  else {
   $Data_inizialegg = date("j");
   $Data_inizialemm = date("n");
   $Data_inizialeaa = date("Y");
  } //else

  //if (isset($_REQUEST['NewYearDate'])) {
   if(isset($_REQUEST['NewYearDate']) AND strlen($_REQUEST['NewYearDate'])>0) {
    $AnnoDataSelezionata = $_REQUEST['NewYearDate'];
   } //if
   else {
    $AnnoDataSelezionata = $Data_inizialeaa;
   } //else
  //} //if

  function SelectYear($selectname,$Anno_Selezionato,$Extra="") {
   global $YearLimit;
   echo "<select name=\"$selectname\" $Extra class=\"norm\">\n";
   $StartYear = date('Y') - $YearLimit +5;
   for($a=0; $a < $YearLimit; $a++) {
    ($StartYear == $Anno_Selezionato)? $sel='selected':$sel='';
    echo "<option class=\"norm\" value=\"$StartYear\" $sel>$StartYear</option>\n";
    $StartYear++;
   } //for
   echo "</select>\n";
  }
 ?>
 <body onLoad="init(<?php echo $AnnoDataSelezionata.",".$Data_inizialemm.",".$Data_inizialegg?>)" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
  <div id="bg"></div>
  <div id="mon"></div>
  <div id="nextMon"><a class="hd" href="#" onClick="nMon(); return false;"><img src="/images/succ.gif" width="16" height="16" border="0" alt="Mese successivo"></a></div>
  <div id="lastMon"><a class="hd" href="#" onClick="lMon(); return false;"><img src="/images/prec.gif" width="16" height="16" border="0" alt="Mese precedente"></a></div>
  <script language="JavaScript1.2">
   <!--
    var xpos = defPosX;
    var ypos = defPosY+ (fSz+fBw) * 2;
    for(iL = 1; iL < 43; iL++) {
     document.write('\<div id="feld' + iL + '">\</div\>');
     layS('feld' + iL).left += xpos;
     layS('feld' + iL).top += ypos;
     xpos += fSz +fBw;
     if(iL % 7 == 0) {
      ypos += fSz+fBw;
      xpos = defPosX;
      layS('feld' + iL)[bgC] = fBcS;
     } //if
    } //for
    for(jL in t_name) {
     document.write('\<div align="center" id="' + t_name[jL] + '">' + t_name[jL] + '\</div\>');
     layS(t_name[jL]).left += xpos;
     layS(t_name[jL]).top += defPosY+ fSz+fBw;
     xpos += fSz +fBw;
    } //for
    layS('nextMon').left = (defPosX + 6 * (fSz + fBw));
    layS('lastMon').left = defPosX;
    layS('bg').left = (defPosX - 1);
    layS('nextMon').top = defPosY;
    layS('lastMon').top = defPosY;
    layS('bg').top = (defPosY - 1);
   //-->
  </script>
  <br><br><br><br><br><br><br><br><br><br>
  <center>
   <form method="post" name="ysel">
    <?php
     SelectYear('NewYearDate',$AnnoDataSelezionata,'onchange="javascript:document.ysel.submit();"');
    ?>
   </form>
  </center>
 </body>
</html>
