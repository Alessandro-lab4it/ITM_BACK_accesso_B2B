function apri_calendario(nome_frm,nome_campo,posizione) {
 Calendario = window.open('','', 'toolbar=no,resizable=no,scrollbars=no,width=165,height=250');
 Calendario.location.href='/include/calendario.php?fmName='+nome_frm.name+'&elName='+nome_campo.name+'&Data_iniziale='+nome_campo.value+'&posizione='+posizione;
} //function apri_calendario

function IsNumber(fieldnumber) {
 var i = 0;
 var letter;
 var valore_campo = fieldnumber.value;
 if (valore_campo == "") {
  return true;
 }
 else {
  OK = true;
  while ((i < valore_campo.length) && (OK)) {
   letter = valore_campo.charAt(i);
   if ((letter == '0') || (letter == '1') || (letter == '2') || (letter == '3') || (letter == '4') || (letter == '5') || (letter == '6') || (letter == '7') || (letter == '8') || (letter == '9')) {
    i++;
   } //if
   else {
    alert("Il valore inserito non e' numerico");
    fieldnumber.value = "";
    fieldnumber.focus();
    OK = false;
   } //else
  } //while
 } //else 
 if (OK) {
  return true;
 } //if
 else {
  return false;
 } //else
} //function IsNumber

function IsNumber_1(fieldnumber) {
 var i = 0;
 var letter;
 var valore_campo = fieldnumber.value;
 if (valore_campo == "") {
  return true;
 } //if
 else {
  OK = true;
  while ((i < valore_campo.length) && (OK)) {
   letter = valore_campo.charAt(i);
   if ((letter == '0') || (letter == '1') || (letter == '2') || (letter == '3') || (letter == '4') || (letter == '5') || (letter == '6') || (letter == '7') || (letter == '8') || (letter == '9')) {
    i++;
   } //if
   else {
    fieldnumber.value = "";
    fieldnumber.focus();
    OK = false;
   } //else
  } //while
 } //else 
 if (OK) {
  return true;
 } //if
 else {
  return false;
 } //else
} //function IsNumber_1

function DataOK(fielddata) {
 if (fielddata.value == "") {
  return true;
 } //if 
 else {
  if (fielddata.value.substring(2,3) != "-" || fielddata.value.substring(5,6) != "-" || isNaN(fielddata.value.substring(0,2)) || isNaN(fielddata.value.substring(3,5)) || isNaN(fielddata.value.substring(6,10))) {
   alert("Inserire le date nel formato gg-mm-aaaa");
   fielddata.value = "";
   fielddata.focus();
   fielddata.select();
   return false;
  } //if
  else if (fielddata.value.substring(0,2) > 31) {
   alert("Impossibile utilizzare un valore superiore a 31 per i giorni");
   fielddata.value = "";
   fielddata.focus();
   fielddata.select();
   return false;
  } //else if
  else if (fielddata.value.substring(3,5) > 12) {
   alert("Impossibile utilizzare un valore superiore a 12 per i mesi");
   fielddata.value = "";
    fielddata.focus();
   fielddata.select();
   return false;
  } //else if
  else if (fielddata.value.substring(6,10) < 1900) {
   alert("Impossibile utilizzare un valore inferiore a 1900 per l'anno");
   fielddata.value = "";
   fielddata.focus();
   fielddata.select();
   return false;
  } //else if
  return true;
 } //else 
} //function DataOK

function DataOK_1(fielddata) {
 if (fielddata.value == "") {
  return true;
 } //if
 else {
  if (fielddata.value.substring(2,3) != "-" || fielddata.value.substring(5,6) != "-" || isNaN(fielddata.value.substring(0,2)) || isNaN(fielddata.value.substring(3,5)) || isNaN(fielddata.value.substring(6,10))) {
   fielddata.value = "";
   return true;
  } //if
  else if (fielddata.value.substring(0,2) > 31) {
   fielddata.value = "";
   return true;
  } //else if
  else if (fielddata.value.substring(3,5) > 12) {
   fielddata.value = "";
   return true;
  } //else if
  else if (fielddata.value.substring(6,10) < 1900) {
   fielddata.value = "";
   return true;
  } //else if
  return true;
 } //else
} //function DataOK_1

function DataOK_2(fielddata) {
 if (fielddata.value == "") {
 } //if
 else {
  if (fielddata.value.substring(2,3) != "-" || fielddata.value.substring(5,6) != "-" || isNaN(fielddata.value.substring(0,2)) || isNaN(fielddata.value.substring(3,5)) || isNaN(fielddata.value.substring(6,10))) {
   alert("data non valida");
   fielddata.value = "";
   fielddata.focus();
   return false;
  } //if
  else if (fielddata.value.substring(0,2) > 31) {
   alert("data non valida");
   fielddata.value = "";
   fielddata.focus();
   return false;
  } //else if
  else if (fielddata.value.substring(3,5) > 12) {
   alert("data non valida");
   fielddata.value = "";
   fielddata.focus();
   return false;
  } //else if
  else if (fielddata.value.substring(6,10) < 1900) {
   alert("data non valida");
   fielddata.value = "";
   fielddata.focus();
   return false;
  } //else if
 } //else
} //function DataOK_2

function LunghezzaMax(campo,massimo) {
        if (campo.value.length>massimo){
            alert("Inserire al massimo 40 caratteri nella textarea.");
            campo.value=campo.value.substring(0,massimo);
        }
}
