<?php
 echo "\n";
 echo "<!--\n";
 echo "***********************************************\n";
 echo "****** Start Bread Crumb - Copyright ETI ******\n";
 echo "***********************************************\n";
 echo "-->\n";

 function bread_crumb($num_bread_crumb) {
  global $pagina_protetta;
  $host = "http://".$_SERVER['HTTP_HOST'];
  switch ($pagina_protetta->lingua) {
    case "en":
     $crumb[0] = "<font class=\"BreadCrumbSu\">Menu</font>";
    break;

    default:
     //BASE
     $crumb[0] = "<font class=\"BreadCrumbSu\">Menu</font>";
     $crumb[20] = "<a class=\"BreadCrumb\" href=\"/menu/\">Menu</a>";

     //UTENTI
     $crumb[40] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Utenti</font>";
     $crumb[41] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/utenti\">Utenti</a>";
     $crumb[42] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Carica Utente</font>";
     $crumb[43] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Lista Utenti</font>";
     $crumb[44] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Cerca Utenti</font>";
     $crumb[45] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Modifica Utente</font>";
     $crumb[46] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Elimina Utente</font>";
     $crumb[47] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Cambio Password</font>";
     $crumb[48] = $crumb[41]." > "."<font class=\"BreadCrumbSu\">Profilo</font>";

     //OFFERTE
     $crumb[60] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Offerte</font>";
     $crumb[61] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/offerte\">Offerte</a>";
     $crumb[62] = $crumb[61]." > "."<font class=\"BreadCrumbSu\">Lista Offerte</font>";
     $crumb[63] = $crumb[61]." > "."<font class=\"BreadCrumbSu\">Copia Offerta</font>";

     //CAMBIO DB
     $crumb[80] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Cambio Database</font>";
     $crumb[81] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/cambio_db\">Cambio Database</a>";

     //CRUSCOTTO
     $crumb[100] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Cruscotto</font>";
     $crumb[101] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/cruscotto\">Cruscotto</a>";
     $crumb[102] = $crumb[101]." > "."<font class=\"BreadCrumbSu\">Lista Offerte su Offerte</font>";

     //PROCEDURE DI SERVIZIO
     $crumb[120] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Procedure di Servizio</font>";
     $crumb[121] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/procedure_servizio\">Procedure di Servizio</a>";
     $crumb[122] = $crumb[121]." > "."<font class=\"BreadCrumbSu\">Ricalcola protocollo offerte</font>";

     //GESTIONE OFFERTE
     $crumb[140] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Gestione Offerte</font>";
     $crumb[141] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte\">Gestione Offerte</a>";
     $crumb[142] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Eventi</font>";
     $crumb[143] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_eventi\">Eventi</a>";
     $crumb[144] = $crumb[143]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[145] = $crumb[143]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[146] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Clienti</font>";
     $crumb[147] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_clienti\">Ricerca Clienti</a>";
     $crumb[148] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[149] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[150] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Produttori</font>";
     $crumb[151] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_produttori\">Ricerca Produttori</a>";
     $crumb[152] = $crumb[151]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[153] = $crumb[151]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[154] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Periodi</font>";
     $crumb[155] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_periodi\">Ricerca Periodi</a>";
     $crumb[156] = $crumb[155]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[157] = $crumb[155]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[158] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Trattamenti</font>";
     $crumb[159] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_trattamenti\">Ricerca Trattamenti</a>";
     $crumb[160] = $crumb[159]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[161] = $crumb[159]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[162] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Tipi Prezzo</font>";
     $crumb[163] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_tipi_prezzo\">Tipi Prezzo</a>";
     $crumb[164] = $crumb[163]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[165] = $crumb[163]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[166] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Sistemazioni</font>";
     $crumb[167] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_sistemazioni\">Ricerca Sistemazioni</a>";
     $crumb[168] = $crumb[167]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[169] = $crumb[167]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[170] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Label Riduzione Bimbi</font>";
     $crumb[171] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_label_riduzione_bimbi\">Label Riduzione Bimbi</a>";
     $crumb[172] = $crumb[171]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[173] = $crumb[171]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[174] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Stati</font>";
     $crumb[175] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_stati\">Ricerca Stati</a>";
     $crumb[176] = $crumb[175]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[177] = $crumb[175]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[178] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Regioni</font>";
     $crumb[179] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_regioni\">Ricerca Regioni</a>";
     $crumb[180] = $crumb[179]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[181] = $crumb[179]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[182] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Province</font>";
     $crumb[183] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_province\">Ricerca Province</a>";
     $crumb[184] = $crumb[183]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[185] = $crumb[183]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[186] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Località</font>";
     $crumb[187] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte/ricerca_localita.php\">Ricerca Località</a>";
     $crumb[188] = $crumb[187]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[189] = $crumb[187]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[190] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Offerte</font>";
     $crumb[191] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte/ricerca_offerte.php\">Ricerca Offerte</a>";
     $crumb[192] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[193] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[194] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Temi Cliente</font>";
     $crumb[195] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_temi_cliente\">Ricerca Temi Cliente</a>";
     $crumb[196] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[197] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
     $crumb[198] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Offerte Cliente</font>";
     $crumb[199] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte/ricerca_offerte_cliente.php\">Ricerca Offerte Cliente</a>";
     $crumb[200] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[201] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[202] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Inserisci Periodi Date Offerte</font>";
	 $crumb[203] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Modifica Periodi Date Offerte</font>";
	 $crumb[204] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Gestione Prezzi</font>";
	 $crumb[205] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Gestione Punti</font>";
	 $crumb[206] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Gestione Sistemazioni</font>";
	 $crumb[207] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
	 $crumb[208] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Carica Pdf</font>";
	 $crumb[209] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
	 $crumb[210] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_temi_buoni_clienti\">Ricerca Temi Buoni Clienti</a>";
	 $crumb[211] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Temi Buoni Clienti</font>";
	 $crumb[212] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_tipo_gadget\">Tipo Gadget</a>";
	 $crumb[213] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Tipo Gadget</font>";
	 $crumb[214] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_gadget\">Ricerca Gadget</a>";
	 $crumb[215] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Gadget</font>";
	 $crumb[216] = $crumb[210]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
	 $crumb[217] = $crumb[210]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[218] = $crumb[212]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
	 $crumb[219] = $crumb[212]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[220] = $crumb[214]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
	 $crumb[221] = $crumb[214]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[222] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Macrotema</font>";
	 $crumb[223] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_macrotemi\">Macrotema</a>";
	 $crumb[224] = $crumb[223]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
	 $crumb[225] = $crumb[223]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[226] = $crumb[210]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
	 $crumb[227] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
	 $crumb[228] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Carica Etichette Immagini</font>";
	 $crumb[229] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Carica Etichette Immagini</font>";
	 $crumb[230] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Carica Etichette Immagini</font>";
	 $crumb[231] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Carica Etichette Pdf</font>";

	 $crumb[232] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Carica Seo Pagina</font>";
	 $crumb[233] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Modifica Seo Pagina</font>";
	 $crumb[234] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Lista Seo Pagina</font>";
	 $crumb[235] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//offerte
	 $crumb[236] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//temi cli
	 $crumb[237] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//off cli
	 $crumb[238] = $crumb[147]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//cliente
	 $crumb[239] = $crumb[175]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//stati
	 $crumb[240] = $crumb[179]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//regioni
	 $crumb[241] = $crumb[183]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//province
	 $crumb[242] = $crumb[187]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//localita
	 $crumb[243] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Copia Offerta</font>";
	 $crumb[244] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Selezioni</font>";
     $crumb[245] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_selezioni\">Selezioni</a>";
     $crumb[246] = $crumb[245]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[247] = $crumb[245]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[248] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Gestione Tema Finto</font>";


	 $crumb[249] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Valle Riviera</font>";
     $crumb[250] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_valle_riviera\">Valle Riviera</a>";
     $crumb[251] = $crumb[250]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[252] = $crumb[250]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[253] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Termini Keywords</font>";
     $crumb[254] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_valle_riviera\">Termini Keywords</a>";
     $crumb[255] = $crumb[254]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[256] = $crumb[254]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[257] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Contrattisti</font>";
     $crumb[258] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_contrattisti\">Contrattisti</a>";
     $crumb[259] = $crumb[258]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[260] = $crumb[258]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[261] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Durate soggiorno</font>";
     $crumb[262] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_durate_soggiorni\">Durate soggiorno</a>";
     $crumb[263] = $crumb[262]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[264] = $crumb[262]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[265] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Redirect</font>";
     $crumb[266] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_redirect\">Redirect</a>";
     $crumb[267] = $crumb[266]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[268] = $crumb[266]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[269] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Segmenti</font>";
     $crumb[270] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_segmenti\">Segmenti</a>";
     $crumb[271] = $crumb[270]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[272] = $crumb[270]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[273] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Concorrenza clienti</font>";
     $crumb[274] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_concorrenza\">Concorrenza clienti</a>";
     $crumb[275] = $crumb[274]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[276] = $crumb[274]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 //GESTIONE TICKETS
     $crumb[400] = $crumb[20]." > "."<font class=\"BreadCrumbSu\">Gestione Tickets</font>";
     $crumb[401] = $crumb[20]." > "."<a class=\"BreadCrumb\" href=\"/menu/tickets\">Gestione Tickets</a>";
     $crumb[402] = $crumb[401]." > "."<font class=\"BreadCrumbSu\">Richiedi Tickets</font>";
     $crumb[403] = $crumb[401]." > "."<a class=\"BreadCrumb\" href=\"/menu/tickets?page=gestione_tickets&cmd=richiedi_tickets\">Richiedi Tickets</a>";



	 $crumb[404] = $crumb[191]." > "."<font class=\"BreadCrumbSu\">Gestione numero persone</font>";


   $crumb[405] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Banner</font>";
     $crumb[406] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"ricerca_banner.php\">Ricerca banner</a>";
     $crumb[407] = $crumb[406]." > "."<a class=\"BreadCrumb\" href=\"ricerca_banner.php?ricerca_cliente=".(isset($_REQUEST['id_cliente'])?$_REQUEST['id_cliente']:"")."&cerca=Cerca\">Banner</a>";
     $crumb[408] = $crumb[407]." > "."<font class=\"BreadCrumbSu\">Carica</font>";

     $crumb[409] = $crumb[406]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[410] = $crumb[407]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	   $crumb[413] = $crumb[406]." > "."<font class=\"BreadCrumbSu\">Carica</font>";






	 $crumb[414] = $crumb[195]." > "."<font class=\"BreadCrumbSu\">Carica etichette immagini</font>";



	  $crumb[415] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Sfondo</font>";
     $crumb[416] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_sfondi_siti\">Ricerca Sfondo</a>";
     $crumb[417] = $crumb[416]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[418] = $crumb[416]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
	 $crumb[419] = $crumb[416]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
	 $crumb[420] = $crumb[416]." > "."<font class=\"BreadCrumbSu\">Carica etichette Immagini</font>";


	 $crumb[421] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Risoluzioni</font>";
     $crumb[422] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_risoluzioni\">Risoluzioni</a>";
     $crumb[423] = $crumb[422]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[424] = $crumb[422]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[425] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Tipologie</font>";
     $crumb[426] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_tipologie\">Tipologie</a>";
     $crumb[427] = $crumb[426]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[428] = $crumb[426]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[429] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Promozioni</font>";
     $crumb[430] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_promozioni\">Promozioni</a>";
     $crumb[431] = $crumb[430]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[432] = $crumb[430]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[433] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Servizi struttura</font>";
     $crumb[434] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_servizi_struttura\">Servizi struttura</a>";
     $crumb[435] = $crumb[434]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[436] = $crumb[434]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[437] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Categorie</font>";
     $crumb[438] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_categorie\">Categorie</a>";
     $crumb[439] = $crumb[438]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[449] = $crumb[438]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[450] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Servizi camera</font>";
     $crumb[451] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_servizi_camera\">Servizi camera</a>";
     $crumb[452] = $crumb[451]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[453] = $crumb[451]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[454] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Tipi banner</font>";
     $crumb[455] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_tipi_banner\">Tipi banner</a>";
     $crumb[456] = $crumb[455]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
     $crumb[457] = $crumb[455]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[458] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Servizi appartamento</font>";
   $crumb[459] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_servizi_appartamento\">Servizi appartamento</a>";
   $crumb[460] = $crumb[459]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[461] = $crumb[459]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[462] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Parametri generali</font>";
   $crumb[463] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_parametri_generali\">Parametri generali</a>";
   $crumb[464] = $crumb[463]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[465] = $crumb[463]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	 $crumb[466] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Codici promozionali clienti</font>";
   $crumb[467] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_codici_promozionaliclienti\">Codici promozionali clienti</a>";
   $crumb[468] = $crumb[467]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[469] = $crumb[467]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";


	 $crumb[470] = $crumb[121]." > "."<font class=\"BreadCrumbSu\">Sposta prenota al</font>";
   $crumb[471] = $crumb[121]." > "."<a class=\"BreadCrumb\" href=\"/menu/procedure_servizio/spostamento_date.php?page=sposta_date_prenota_al\">Sposta prenota al</a>";

	 $crumb[472] = $crumb[121]." > "."<font class=\"BreadCrumbSu\">Ripristino date prenota al</font>";
   $crumb[473] = $crumb[121]." > "."<a class=\"BreadCrumb\" href=\"/menu/procedure_servizio/ripristino_date_prenota_al.php\">Ripristino date prenota al</a>";



	 $crumb[474] = $crumb[199]." > "."<font class=\"BreadCrumbSu\">Programmazione</font>";
   $crumb[475] = $crumb[199]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_programmazioni&id_offerta_cliente=".(isset($_REQUEST['id_offerta_cliente'])?$_REQUEST['id_offerta_cliente']:"")."\">Programmazione</a>";
   $crumb[476] = $crumb[475]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[477] = $crumb[475]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

   $crumb[478] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Volantini</font>";
   $crumb[479] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"ricerca_volantino.php\">Volantini</a>";
   $crumb[480] = $crumb[479]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[481] = $crumb[479]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

   $crumb[482] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Volantino</font>";
   $crumb[483] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"ricerca_volantino.php\">Ricerca Volantini</a>";
   $crumb[484] = $crumb[483]." > "."<font class=\"BreadCrumbSu\">Carica</font>";

   $crumb[485] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Ricerca Gruppo temi</font>";
   $crumb[486] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_gruppo_temi\">Ricerca Gruppo temi</a>";
   $crumb[487] = $crumb[486]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[488] = $crumb[486]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";
   $crumb[489] = $crumb[486]." > "."<font class=\"BreadCrumbSu\">Carica Immagini</font>";
   $crumb[490] = $crumb[486]." > "."<font class=\"BreadCrumbSu\">Carica etichette immagini</font>";
   $crumb[491] = $crumb[486]." > "."<font class=\"BreadCrumbSu\">Gestione Seo</font>";//temi cli

   $crumb[492] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Rigenera cache cliente</font>";

   $crumb[493] = $crumb[141]." > "."<font class=\"BreadCrumbSu\">Tipologia codici promozionali clienti</font>";
   $crumb[494] = $crumb[141]." > "."<a class=\"BreadCrumb\" href=\"/menu/gestione_offerte?page=gestione_tipologia_codici_promozionali_clienti\">Tipologia codici promozionali clienti</a>";
   $crumb[495] = $crumb[494]." > "."<font class=\"BreadCrumbSu\">Carica</font>";
   $crumb[496] = $crumb[494]." > "."<font class=\"BreadCrumbSu\">Modifica</font>";

	break;
  } //switch
  //java_alert($num_bread_crumb);
  if (isset($num_bread_crumb) AND (array_key_exists($num_bread_crumb, $crumb))) {
   return $crumb[$num_bread_crumb];
  } //if
  else {
   return $crumb[0];
  } //else
 } //function bread_crumb

?>
 <table width="100%" border="0" align="center" cellpadding="5" cellspacing="0" bgcolor="#FFFFFF">
  <tr>
   <td align="right" class="BreadCrumb">
    <?php
     if (!isset($num_bread_crumb)) {
      $num_bread_crumb = 0;
     } //if
     echo bread_crumb($num_bread_crumb);
    ?>
   </td>
  </tr>
  </table>
<?php
 echo "<!--\n";
 echo "*********************************************\n";
 echo "****** End Bread Crumb - Copyright ETI ******\n";
 echo "*********************************************\n";
 echo "-->\n";
?>
