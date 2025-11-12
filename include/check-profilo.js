//***************************************************************************
//  Questo file contiene le funzioni Javascript per il controllo
//  sintattico dei campi contenuti nelle form per i profili utente
//
//
// Created by:   Lucio Allegri
// Last changed: 06/06/2005	Lucio Allegri
//***************************************************************************
   var selectsesso = "F";
   
   function CheckData() {
    if (document.persone.nome.value == 0) {
     alert('Inserire il nome');
     document.persone.nome.focus();
     return false;
    } //if
    if(!(/^[A-Za-z]+[A-Za-z ]*$/.test(document.persone.nome.value))) {
     alert('Nome inserito non correttamente');
     document.persone.nome.value="";
     document.persone.nome.focus();
     document.persone.nome.select();
     return false;
    } //if   
    if (document.persone.cognome.value == 0) {
     alert('Inserire il cognome');
     document.persone.cognome.focus();
     return false;
    } //if
    if (!(/^[A-Za-z\' ]+[A-Za-z\' ]*$/.test(document.persone.cognome.value))) {
     alert('Cognome inserito non correttamente');
     document.persone.cognome.value="";
     document.persone.cognome.focus();
     document.persone.cognome.select();
     return false;
    } //if
    if (document.persone.id_comune_nas.value == 0){
     alert('Indicare il comune di nascita');
     return false;
    } //if
    if (document.persone.data_nascita.value == 0) {
     alert('Indicare la data di nascita');
     document.persone.data_nascita.focus();
     return false;
    } //if
    if (!(DataOK(document.persone.data_nascita))) {
     return false;
    } //if
    if (selectsesso == "") {
     alert('Indicare il sesso');
     return false;
    } //if
    elseif (document.persone.sesso == "M") {
     selectsesso="M";
    } //elseif
    else {
     selectsesso="F";
    } //else
    CalcolaCodFisc = window.open('','', 'toolbar=no,resizable=yes,scrollbars=no,width=570,height=350');
    CalcolaCodFisc.location.href='/classes/codice_fiscale/calcolacf.php?nome='+document.persone.nome.value+'&cognome='+document.persone.cognome.value+'&id_comune='+document.persone.id_comune_nas.value+'&nome_comune='+document.persone.luogo_nascita.value+'&data_nascita='+document.persone.data_nascita.value+'&sesso='+selectsesso+'';
    //document.persone.nome.value=document.persone.nome.value+' '+document.persone.cognome.value;
    return true;
   } //function CheckData
   
   function ValidateAccount() {
    var index = 0;
    var errore = false;
    // controlla che tutti i dati della form siano inseriti in quanto tutti obbligatori
    var length = document.account.elements.length;
    // per ogni elemento della form
    while ((index < length) && !errore) {
     // legge il valore del campo
     var value = document.account.elements[index].value;
     var name = document.account.elements[index].name;
     if ((name != 'nome_completo_utente') && (name != 'password') && (name != 'dati_utente')) { 
      errore = (IsEmpty(value));
      var indexerrore = index;
     } //if
     index++;
    } //while
    if (errore) {
     alert ("Tutti i campi obbligatori devono essere inseriti!");
     document.account.elements[indexerrore].focus();
     return false;
    } //if
    else {
     return true;
    } //else
   } //function ValidateAccount
   
   function ValidateProfilo() {
    var index = 0;
    var errore = false;
    // controlla che tutti i dati della form siano inseriti in quanto tutti obbligatori
    var length = document.persone.elements.length;
    // per ogni elemento della form
    while ((index < length) && !errore) {
     // legge il valore del campo
     var value = document.persone.elements[index].value;
     var name = document.persone.elements[index].name;
     if ((name != 'sesso') && (name != 'dati_profilo') && (name != 'fax') && (name != 'id_comune_res') && (name != 'id')) { 
      errore = (IsEmpty(value));
      var indexerrore = index;
     } //if
     index++;
    } //while
    if (errore) {
     alert ("Tutti i campi obbligatori devono essere inseriti!");
     document.persone.elements[indexerrore].focus();
     return false;
    } //if
    else {
     return true;
    } //else
   } //function ValidateProfilo   

   function ValidateFatturazione() {
    var index = 0;
    var errore = false;
    // controlla che tutti i dati della form siano inseriti in quanto tutti obbligatori
    var length = document.fatturazione.elements.length;
    // per ogni elemento della form
    while ((index < length) && !errore) {
     // legge il valore del campo
     var value = document.fatturazione.elements[index].value;
     var name = document.fatturazione.elements[index].name;
     if ((name != 'dati_fatturazione') && (name != 'fax_fat') && (name != 'id_comune_fat') && (name != 'nome_rappr') && (name != 'cognome_rappr') && (name != 'id')) { 
      errore = (IsEmpty(value));
      var indexerrore = index;
     } //if
     index++;
    } //while
    if ((!errore) && (document.fatturazione.tipo_account.value != "PRIVATO") && (document.fatturazione.tipo_account.value != "LIBERO PROFESSIONISTA")) {
     if (document.fatturazione.nome_rappr.value == "") {
      alert ("Tutti i campi obbligatori devono essere inseriti!");
      document.fatturazione.nome_rappr.focus();
      return false;
     } //if
     if (document.fatturazione.cognome_rappr.value == "") {
      alert ("Tutti i campi obbligatori devono essere inseriti!");
      document.fatturazione.cognome_rappr.focus();
      return false;
     } //if
    } //if
    if (errore) {
     alert ("Tutti i campi obbligatori devono essere inseriti!");
     document.fatturazione.elements[indexerrore].focus();
     return false;
    } //if
    else {
     return true;
    } //else
   } //function ValidateFatturazione
   
   function apri_calendario() {
    Calendario = window.open('','', 'toolbar=no,resizable=no,scrollbars=no,width=165,height=220');
    Calendario.location.href='/include/calendario.php?fmName=persone&elName=data_nascita&Data_iniziale='+document.persone.data_nascita.value+'';
   } //function apri_calendario
   
   function apri_calendario_fatturazione() {
    Calendario = window.open('','', 'toolbar=no,resizable=no,scrollbars=no,width=165,height=220');
    Calendario.location.href='/include/calendario.php?fmName=fatturazione&elName=data_registrazione&Data_iniziale='+document.fatturazione.data_registrazione.value+'';
   } //function apri_calendario
   
   function apri_scelta_com() {
    Scelta_Comune = window.open('','', 'toolbar=no,resizable=yes,scrollbars=yes,width=500,height=500');
    Scelta_Comune.location.href='/classes/codice_fiscale/scelta_comune.php?formname=persone&fieldhiddenid=id_comune_nas&fieldname=luogo_nascita&id_comune='+document.persone.id_comune_nas.value+'&nazioni_si=si';
   } //function apri_scelta_com

   function apri_scelta_com_res() {
    Scelta_Comune = window.open('','', 'toolbar=no,resizable=yes,scrollbars=yes,width=500,height=500');
    Scelta_Comune.location.href='/classes/codice_fiscale/scelta_comune.php?formname=persone&fieldhiddenid=id_comune_res&fieldname=comune_res&id_comune='+document.persone.id_comune_res.value+'&nazioni_si=no';
   } //function apri_scelta_com_res

   function apri_scelta_com_fat() {
    Scelta_Comune = window.open('','', 'toolbar=no,resizable=yes,scrollbars=yes,width=500,height=500');
    Scelta_Comune.location.href='/classes/codice_fiscale/scelta_comune.php?formname=fatturazione&fieldhiddenid=id_comune_fat&fieldname=comune_fat&id_comune='+document.fatturazione.id_comune_fat.value+'&nazioni_si=no';
   } //function apri_scelta_com_fat     
