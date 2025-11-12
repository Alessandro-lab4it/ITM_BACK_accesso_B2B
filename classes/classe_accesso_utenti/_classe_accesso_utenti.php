<?php
 require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");

 //Da usare per i test
 error_reporting(E_ALL);
 class Accesso_utente {

  var $nome_tabella =  TABELLA_UTENTI;
  var $nome_tabella_old_pwd = TABELLA_OLD_PWD;

  var $utente;
  var $pwd_utente;
  var $livello_accesso;
  var $ip_abilitati;
  var $controllo_ip;
  var $nome_completo_utente;
  var $ultimo_accesso;
  var $numero_visite;
  var $email_utente;
  var $nome_utente;
  var $cognome_utente;
  var $ragione_sociale_utente;
  var $pi_utente;
  var $cf_utente;
  var $indirizzo_utente;
  var $cap_utente;
  var $comune_utente;
  var $provincia_utente;
  var $stato_utente;
  var $telefono_utente;
  var $fax_utente;
  var $salva_login = "no";
  var $nome_cookie = NOME_COOKIE;
  var $percorso_cookie = PERCORSO_COOKIE;
  var $e_cookie;

  var $conta_visite;

  var $id;
  //modificare questa propriet�per avere i messaggi in un'altra lingua
  var $lingua = "it";
  var $messaggio;
  var $pagina_login;
  var $pagina_logout;
  var $pagina_principale;
  var $pagina_password;
  var $pagina_accesso_negato;
  var $pagina_ip_non_consentito;
  //settare a true se non si necessita l'approvazione dell'amministratore
  //alle richieste di attivazione
  //se settata a false l'approvazione dell'account deve essere fatta dall'amministratore
  var $attivazione_automatica = true;
  //invia una copia dell'email all'amministrazione (solo registrazione)
  var $invia_mail_amm = true;

  var $email_webmaster = EMAIL_WEBMASTER;
  var $nome_webmaster = NOME_WEBMASTER;
  var $email_amministratore = EMAIL_AMMINISTRATORE;
  var $nome_amministratore = NOME_AMMINISTRATORE;

  function Accesso_utente() {
   $this->pagina_login = PAGINA_LOGIN;
   $this->pagina_logout = PAGINA_LOGOUT;
   $this->pagina_principale = PAGINA_PRINCIPALE;
   $this->password_page = PAGINA_ATTIVAZIONE_PASSWORD;
   $this->pagina_accesso_negato = PAGINA_ACCESSO_NEGATO;
   $this->pagina_ip_non_consentito = PAGINA_IP_NON_CONSENTITO;
   $this->pagina_amministrazione = PAGINA_AMMINISTRAZIONE;
   $this->pagina_modifica_password = PAGINA_MODIFICA_PASSWORD;
   $this->controllo_ip = CONTROLLO_IP;
  } //function Accesso_utente

  function controllo_utente($pass = "") {
   global $db;
   switch ($pass) {
    case "nuova":
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE email = '%s' OR login = '%s'", $this->nome_tabella, $this->email_utente, $this->utente);
    break;

    case "persa":
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE email = '%s' AND attivo = 's'", $this->nome_tabella, $this->email_utente);
    break;

    case "nuova_password":
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE pwd = '%s' AND id= %d", $this->nome_tabella, $this->pwd_utente, $this->id);
    break;

    case "attivo":
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE id = %d AND attivo = 'n'", $this->nome_tabella, $this->id);
    break;

    case "validazione":
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE id = %d AND email_temp <> ''", $this->nome_tabella, $this->id);
    break;

    default:
     $password_x = (strlen($this->pwd_utente) < 32) ? md5($this->pwd_utente) : $this->pwd_utente;
     $sql = sprintf("SELECT COUNT(*) AS prova FROM %s WHERE login = '%s' AND pwd = '%s' AND attivo = 's'", $this->nome_tabella, $this->utente, $password_x);
    break;
   } //switch
   
      
   $risultato_sql = $db->Prepare($sql);
   $risultato_sql->Execute();
   $row_fetched = $risultato_sql->Fetch();

   $num_righe = $row_fetched[0];
   if ($num_righe == 1) {
    return true;
   } //if
   else {
    return false;
   } //else
  } //function controllo_utente

  // Nuovo metodo per gestire il livello di accesso
  function recupera_livello_accesso() {
   global $db;
   $sql = sprintf("SELECT livello_accesso, ip_abilitati FROM %s WHERE login = '%s' AND attivo = 's'", $this->nome_tabella, $this->utente);

   $risultato_sql = $db->Prepare($sql);

   if (!$risultato_sql->Execute()) {
    $this->messaggio = $this->messaggi(14);
   } //if
   else {
    $row_fetched = $risultato_sql->Fetch();
    $this->livello_accesso = $row_fetched[0];
    $this->ip_abilitati = $row_fetched[1];
   } //else
  } //function recupera_livello_accesso

  function imposta_utente() {
   $_SESSION['utente'] = $this->utente;
   $_SESSION['pwd_utente'] = $this->pwd_utente;
   if (isset($_SESSION['riferimento']) && $_SESSION['riferimento'] != "") {
    $prossima_pagina = $_SESSION['riferimento'];
    unset($_SESSION['riferimento']);
   } //if
   else {
    $prossima_pagina = $this->pagina_principale;
   } //else
   header("Location: ".$prossima_pagina);
   exit;
  } //function imposta_utente

  function login_utente($utente, $password) {
   foreach ($_SESSION as $k => $v) {
    unset($_SESSION[$k]);
   } //foreach
   $Log_1 = new Logger();
   if ($utente != "" && $password != "") {
    $utente = str_replace("'","",$utente);
    $utente = str_replace("-","",$utente);
    $utente = str_replace("%","",$utente);
    $utente = str_replace("_","",$utente);
    $utente = str_replace("\"","",$utente);
    $this->utente = $utente;

    $password = str_replace("'","",$password);
    $password = str_replace("-","",$password);
    $password = str_replace("%","",$password);
    $password = str_replace("_","",$password);
    $password = str_replace("\"","",$password);
    $this->pwd_utente = $password;

    if ($this->controllo_utente()) {
     $this->salvataggio_login();
     if ($this->conta_visite) {
      $this->registra_visita($utente, $password);
	  $Log_1->addLog("login EFFETTUATO:".$utente);
     } //if
     $this->imposta_utente();
    } //if
    else {
     $this->messaggio = $this->messaggi(10);
    } //else
   } //if
   else {
    $this->messaggio = $this->messaggi(11);
   } //else
  } //function login_utente

  function salvataggio_login() {
   if ($this->salva_login == "no") {
    if (isset($_COOKIE[$this->nome_cookie])) {
     $scadenza = time()-3600;
    } //if
    else {
     return;
    } //else
   } //if
   else {
    $scadenza = time()+2592000;
   } //else
   $str_cookie = $this->utente.chr(31).base64_encode($this->pwd_utente);
   setcookie($this->nome_cookie, $str_cookie, $scadenza, $this->percorso_cookie);
  } //function salvataggio_login

  function lettura_login() {
   if (isset($_COOKIE[$this->nome_cookie])) {
    $parti_del_cookie = explode(chr(31), $_COOKIE[$this->nome_cookie]);
    $this->utente = $parti_del_cookie[0];
    $this->pwd_utente = base64_decode($parti_del_cookie[1]);
    $this->e_cookie = true;
   } //if
  } //function lettura_login

  function registra_visita($login, $pass) {
   global $db;
   $sql_numvis = sprintf("SELECT numero_visite FROM %s WHERE login = '%s' AND pwd = '%s'", $this->nome_tabella, $this->utente, md5($this->pwd_utente));
   
   $ins_res = $db->Prepare($sql_numvis);  //&$db
   $ins_res->Execute();
   $row_fetched = $ins_res->Fetch();

   $num_vis = $row_fetched[0];
   $sql_visite = sprintf("UPDATE %s SET ultimo_accesso = '%s', numero_visite='%s' WHERE login = '%s' AND pwd = '%s'", $this->nome_tabella, date("Y-m-d H:i:s"), ($num_vis+1), $login, md5($pass));
   $ins_res = $db->Prepare($sql_visite); //&$db
   $ins_res->Execute();
  } //function registra_visita

  function log_out() {
   if (isset($_SESSION['utente'])) {
    $Log_1 = new Logger();
	$Log_1->addLog("LOGOUT EFFETTUATO:".$_SESSION['utente']);
   } //if
   foreach ($_SESSION as $k => $v) {
    unset($_SESSION[$k]);
   } //foreach
   session_write_close();
   header("Location: ".$this->pagina_logout);
   exit;
  } //function log_out

  function ip_ok($lista_ip) {
   $ip_utente = $_SERVER["REMOTE_ADDR"];
   $trattino = '-';
   $ip_abil = false;
   $array_ip = explode(",",$lista_ip);
   foreach ($array_ip as $val) {
    $pos = strpos($val, $trattino);
    if ($pos === false) {
     if ($ip_utente == $val) {
      $ip_abil = true;
     } //if
    } //if
    else {
     $str_inizio_int = substr($val, 0 ,$pos);
     $str_fine_int = substr($val, $pos+1, strlen($val)-$pos);
     if (($ip_utente >= $str_inizio_int) AND ($ip_utente <= $str_fine_int)) {
      $ip_abil = true;
     } //if
    } //else
   } //foreach
   return $ip_abil;
  } //function ip_ok

  function verifica_scadenza_password() {
   global $db;
   $sql = sprintf("SELECT data_modifica_password FROM %s WHERE login = '%s' AND attivo = 's'", $this->nome_tabella, $this->utente);
   $this->password_scaduta = false;
   
   $rs_sql = $db->Prepare($sql);

   if (!$rs_sql->Execute()) {
    $this->messaggio = $this->messaggi(14);
   } //if
   else {
    $rs_data_modifica = $rs_sql->Fetch();
    $data_modifica = getdate(strtotime($rs_data_modifica['data_modifica_password']));
    $data_modifica_ore = $data_modifica['hours'];
    $data_modifica_minuti = $data_modifica['minutes'];
    $data_modifica_secondi = $data_modifica['seconds'];
    $data_modifica_mese = $data_modifica['mon'];
    $data_modifica_giorno = $data_modifica['mday'];
    $data_modifica_anno = $data_modifica['year'];
    $timestamp_modifica = mktime($data_modifica_ore, $data_modifica_minuti, $data_modifica_secondi, $data_modifica_mese, $data_modifica_giorno, $data_modifica_anno);
    $scadenza = $timestamp_modifica+(PWD_POLICY_EXPIRE-1)*24*3600;
    $scadenza = floor((time()-$scadenza)/24/60/60);
    if ($scadenza>0) {
     $this->password_scaduta = true;
    } //if
   } //else
  } //function verifica_scadenza_password

  function pagina_accesso($referente = "", $qs = "", $livello = LIVELLO_ACCESSO_DEFAULT) {
   $referente_qs = $referente;
   $referente_qs .= ($qs != "") ? "?".$qs : "";
   if (isset($_SESSION['utente']) && isset($_SESSION['pwd_utente'])) {
    $this->utente = $_SESSION['utente'];
    $this->pwd_utente = $_SESSION['pwd_utente'];
    if ($referente != $this->pagina_modifica_password) {
     $this->verifica_scadenza_password();
     if ($this->password_scaduta) {
      header("Location: ".$this->pagina_modifica_password);
      exit;
     } //if
    } //if
    $this->recupera_livello_accesso();
    if ($this->controllo_ip) {
     if ($this->ip_ok($this->ip_abilitati)) {
      if (!$this->controllo_utente()) {
       $_SESSION['riferimento'] = $referente_qs;
       header("Location: ".$this->pagina_login);
       exit;
      } //if
      if ($this->livello_accesso < $livello) {
       header("Location: ".$this->pagina_accesso_negato);
       exit;
      } //if
     } //if
     else {
      unset($_SESSION['utente']);
      unset($_SESSION['pwd_utente']);
      header("Location: ".$this->pagina_ip_non_consentito);
      exit;
     } //else
    }//if
    if (!$this->controllo_utente()) {
     $_SESSION['riferimento'] = $referente_qs;
     header("Location: ".$this->pagina_login);
     exit;
    } //if
    if ($this->livello_accesso < $livello) {
     header("Location: ".$this->pagina_accesso_negato);
     exit;
    } //if
   } //if
   else {
    $_SESSION['riferimento'] = $referente_qs;
    header("Location: ".$this->pagina_login);
    exit;
   } //else
  } //function pagina_accesso

  function recupera_info_utente() {
   global $db;
   $sql_info = sprintf("SELECT ultimo_accesso, numero_visite, email, id, cognome, nome, data_modifica_password, pwd_expired_mail_sended, indirizzo, cap, comune, provincia, stato, telefono, fax, ip_abilitati FROM %s WHERE login = '%s' AND pwd = '%s'", $this->nome_tabella, $this->utente, md5($this->pwd_utente));
   $ins_res = $db->Prepare($sql_info);
   $ins_res->Execute();
   $risultato_info = $ins_res->Fetch();
   $this->ultimo_accesso = $risultato_info[0];
   $this->numero_visite = $risultato_info[1];
   $this->email_utente = $risultato_info[2];
   $this->id = $risultato_info[3];
   $this->cognome_utente = $risultato_info[4];
   $this->nome_utente = $risultato_info[5];
   $this->ragione_sociale_utente = "";
   if ($risultato_info[5] != "") {
    $this->ragione_sociale_utente = $risultato_info[5];
   } //if
   if ($risultato_info[4] != "") {
    if ($this->ragione_sociale_utente != "") {
     $this->ragione_sociale_utente = $this->ragione_sociale_utente." ".$risultato_info[4];
    } //if
    else {
     $this->ragione_sociale_utente = $risultato_info[4];
    } //else
   } //if
   //$this->cf_utente = $risultato_info["CF"];
   //$this->pi_utente = $risultato_info["PI"];
   $this->indirizzo_utente = $risultato_info["indirizzo"];
   $this->cap_utente = $risultato_info["cap"];
   $this->comune_utente = $risultato_info["comune"];
   $this->provincia_utente = $risultato_info["provincia"];
   $this->stato_utente = $risultato_info["stato"];
   $this->telefono_utente = $risultato_info["telefono"];
   $this->fax_utente = $risultato_info["fax"];
   $this->ip_abilitati = $risultato_info["ip_abilitati"];
  } //function recupera_info_utente

  function aggiorna_password($nuova_password, $re_nuova_password, $old_password) {
   global $db;
   $this->recupera_info_utente();
   $this->lettura_login();
   $password_usata_in_precedenza = false;
   $nuova_password_md5 = md5($nuova_password);
   $sql_verifica = sprintf("SELECT COUNT(*) FROM %s WHERE (id_utente = %d AND pwd = %s)", $this->nome_tabella_old_pwd, $this->id, htmlspecialchars($db->qstr($nuova_password_md5,get_magic_quotes_gpc())));
   $res_ultime_pwd_verifica = $db->Prepare($sql_verifica); 
   $res_ultime_pwd_verifica->Execute();
   $row_fetched_verifica = $res_ultime_pwd_verifica->Fetch();
   $num_verifica_old_pwd = $row_fetched_verifica[0];
   if ($num_verifica_old_pwd > 0) {
    $password_usata_in_precedenza = true;
   } //if
   if (($old_password == "") OR ($nuova_password == "") OR ($re_nuova_password == "")) {
    $this->messaggio = $this->messaggi(41);
    $modifica_password = false;
    return;
   } //if

   elseif ($this->pwd_utente != $old_password) {
    $this->messaggio = $this->messaggi(39);
    $modifica_password = false;
    return;
   } //if
   elseif ((strlen($nuova_password) < PWD_POLICY_MIN_LEN) OR (strlen($re_nuova_password) < PWD_POLICY_MIN_LEN) OR ($re_nuova_password != $nuova_password)) {
    $this->messaggio = $this->messaggi(40);
    $modifica_password = false;
    return;
   } //elseif
   elseif ($password_usata_in_precedenza == true) {
    $this->messaggio = $this->messaggi(42);
    $modifica_password = false;
    return;
   } //elseif
   else {
    $ins_password = $nuova_password;
    $modifica_password = true;
   } //else
   if ($modifica_password == true) {;
    $sql_mod = sprintf("UPDATE %s SET pwd = %s, data_modifica_password = %s, pwd_expired_mail_sended = '' WHERE id = %d", $this->nome_tabella, htmlspecialchars($db->qstr(md5($ins_password),get_magic_quotes_gpc())), $db->qstr(date("Y-m-d H:i:s")), $this->id);
    $mod_res = $db->Prepare($sql_mod); 
    $mod_res->Execute(); 
    if (!$mod_res) {
     $this->messaggio = $this->messaggi(15);
    } //if
    else {
     if ($modifica_password) {
      $_SESSION['pwd_utente'] = $this->pwd_utente = $ins_password;
      if (isset($_COOKIE[$this->nome_cookie])) {
       $this->salva_login = "si";
       $this->salvataggio_login();
      } //if
     } //if
     $sql_conta_old_pwd = sprintf("SELECT COUNT(*) AS num_old_pwd FROM %s WHERE id_utente = %d", $this->nome_tabella_old_pwd, $this->id);
     $res_sql_conta_old_pwd = $db->Prepare($sql_conta_old_pwd);  //&
     $res_sql_conta_old_pwd->Execute();
     $row_fetched = $res_sql_conta_old_pwd->Fetch();
     $num_righe_old_pwd = $row_fetched[0];
     if ($num_righe_old_pwd < PWD_POLICY_LAST_PWDS_TO_CHECK) {
      $sql_ins_old_pwd = sprintf("INSERT INTO %s (data_ins, pwd, id_utente) VALUES (%s, %s, %d)", $this->nome_tabella_old_pwd, $db->qstr(date("Y-m-d H:i:s")), htmlspecialchars($db->qstr(md5($ins_password),get_magic_quotes_gpc())), $this->id);
      $ins_old_pwd_res = $db->Prepare($sql_ins_old_pwd);  //&
      $ins_old_pwd_res->Execute();  //&
     } //if
     else {
      $sql_ultime_pwd = sprintf("SELECT id FROM %s WHERE id_utente = %d ORDER BY data_ins ASC, id DESC", $this->nome_tabella_old_pwd, $this->id);
      $res_ultime_pwd = $db->Prepare($sql_ultime_pwd); //&
      $res_ultime_pwd->Execute();
      $row_password_older = $res_ultime_pwd->Fetch();
      $id_pwd_older = $row_password_older['id'];
      $sql_mod_old_pwd = sprintf("UPDATE %s SET pwd = %s, data_ins = %s WHERE id = %d", $this->nome_tabella_old_pwd, htmlspecialchars($db->qstr(md5($ins_password),get_magic_quotes_gpc())), $db->qstr(date("Y-m-d H:i:s")), $id_pwd_older);
      $mod_old_pwd_res = $db->Prepare($sql_mod_old_pwd);  //&
      $mod_old_pwd_res->Execute();
     } //else

     $this->messaggio = $this->messaggi(30);
    } //else
   } //if
  } //function aggiorna_password

  function aggiorna_utente($nuova_email, $nuovo_nome, $nuovo_cognome) {
   global $db;
   $this->recupera_info_utente();
   $this->recupera_livello_accesso();
   //if (trim($nuova_email) <> $this->email_utente) {
    if ($this->controllo_email($nuova_email)) {
     $this->email_utente = $nuova_email;
     $this->nome_utente = $nuovo_nome;
     $this->cognome_utente = $nuovo_cognome;
     /*
     if (!$this->controllo_utente("persa")) {
      $modifica_email = true;
     } //if
     else {
      $this->messaggio = $this->messaggi(31);
      return;
     } //else
     */
    } //if
    else {
     $this->messaggio = $this->messaggi(16);
     return;
    } //else
   /*
   } //if
   else {
    $modifica_email = false;
    $nuova_email = "";
   } //else
   */
   if ($this->livello_accesso < 10) {
    $sql_mod = sprintf("UPDATE %s email_temp = %s, nome = %s, cognome = %s WHERE id = %d", $this->nome_tabella, htmlspecialchars($db->qstr($nuova_email,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($nuovo_nome,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($nuovo_cognome,get_magic_quotes_gpc())), $this->id);
   } //if
   else {
    $sql_mod = sprintf("UPDATE %s SET email = %s, nome = %s, cognome = %s WHERE id = %d", $this->nome_tabella, htmlspecialchars($db->qstr($nuova_email,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($nuovo_nome,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($nuovo_cognome,get_magic_quotes_gpc())), $this->id);
   } //else
   $mod_res = $db->Prepare($sql_mod); //&
   $mod_res->Execute(); //&
   if (!$mod_res) {
    $this->messaggio = $this->messaggi(15);
   } //if
   else {
    $this->messaggio = $this->messaggi(30);
    /*
    if ($modifica_email) {
     if ($this->livello_accesso < 10) {
      if ($this->invia_mail($nuova_email, 33)) {
       $this->messaggio = $this->messaggi(27);
      } //if
      else {
       $sql_upd = sprintf("UPDATE %s SET email_temp = '' WHERE id = %d", $this->nome_tabella, $this->id);
       $upd_res = &$db->Execute($sql_upd);
       if (!$upd_res) {
        $this->messaggio = $this->messaggi(14);
       } //if
      } //else
     } //if
    } //if
    */
   } //else
  } //function aggiorna_utente

  function controllo_email($indirizzo_email) {
   if (preg_match("/^[0-9a-z]+(([\.\-_])[0-9a-z]+)*@[0-9a-z]+(([\.\-])[0-9a-z-]+)*\.[a-z]{2,4}$/i", $indirizzo_email)) {
    return true;
   } //if
   else {
    return false;
   } //else
  } //function controllo_email

  function stringa_ins($valore, $tipo = "") {
   $valore = (!get_magic_quotes_gpc()) ? addslashes($valore) : $valore;
   switch ($tipo) {
    case "int":
     $valore = ($valore != "") ? intval($valore) : NULL;
    break;

    default:
     $valore = ($valore != "") ? "'" . $valore . "'" : "''";
    break;
   } //switch
   return $valore;
  } //function stringa_ins

  function registrazione_utente($nuovo_login, $nuova_password, $re_nuova_password, $nuovo_nome, $nuovo_cognome, $nuova_email, $nuovo_livello_accesso) {
   global $db, $driver;
   if ((strlen($nuova_password) < PWD_POLICY_MIN_LEN) OR (strlen($re_nuova_password) < PWD_POLICY_MIN_LEN) OR ($re_nuova_password != $nuova_password)) {
    $this->messaggio = $this->messaggi(40);
    return;
   } //elseif
   elseif (strlen($nuovo_login) < 6 && strlen($nuova_password) < PWD_POLICY_MIN_LEN) {
    $this->messaggio = $this->messaggi(17);
    return;
   } //elseif
   elseif ($nuovo_livello_accesso == '') {
    $this->messaggio = $this->messaggi(44);
    return;
   } //elseif
   elseif (($nuovo_livello_accesso > 10) OR ($nuovo_livello_accesso < 1)) {
    $this->messaggio = $this->messaggi(46);
    return;
   } //elseif
   elseif ($nuovo_cognome == '') {
    $this->messaggio = $this->messaggi(45);
    return;
   } //elseif
   else {
    echo $nuova_email."<BR>";
    $this->email_utente = $nuova_email;
    $this->utente = $nuovo_login;
    $this->nome_utente = $nuovo_nome;
    $this->cognome_utente = $nuovo_cognome;
    $this->nuova_password = md5($nuova_password);
    $this->livello_accesso = $nuovo_livello_accesso;
    if ($this->controllo_utente("nuova")) {
     $this->messaggio = $this->messaggi(12);
     return;
    } //if
    elseif (!$this->controllo_email($nuova_email)) {
     $this->messaggio = $this->messaggi(16);
     return;
    } //elseif
    else {
     $sql = sprintf("INSERT INTO %s (login, cognome, nome, pwd, email, attivo, livello_accesso, data_modifica_password, pwd_expired_mail_sended) VALUES (%s, %s, %s, %s, %s, 's', %d, %s, '')", $this->nome_tabella, htmlspecialchars($db->qstr($this->utente,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($this->cognome_utente,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($this->nome_utente,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($this->nuova_password,get_magic_quotes_gpc())), htmlspecialchars($db->qstr($this->email_utente,get_magic_quotes_gpc())), $this->livello_accesso, $db->qstr(date("Y-m-d H:i:s")));
     //echo $sql;
     $ins_res = $db->Execute($sql);  //&
     if ($ins_res === false) {
      $this->messaggio = $this->messaggi(15);
     }
     else {
      if ($driver != "oci8") {
       $this->id = $db->Insert_id();  //&
      } //if
      else {
       $sql_last_id = sprintf("SELECT id FROM utenti WHERE login = %s", htmlspecialchars($db->qstr($this->utente,get_magic_quotes_gpc())));
       $rs_last_id = $db->Execute($sql_last_id); //&
       $arr_last_id = $rs_last_id->FetchRow();
       $last_id = $arr_last_id['id'];
       $this->id = $last_id;
      } //else
      $sql_ins_old_pwd = sprintf("INSERT INTO %s (data_ins, pwd, id_utente) VALUES (%s, %s, %d)", $this->nome_tabella_old_pwd, $db->qstr(date("Y-m-d H:i:s")), htmlspecialchars($db->qstr(md5($this->nuova_password),get_magic_quotes_gpc())), $this->id);
      $ins_old_pwd_res = $db->Execute($sql_ins_old_pwd); //&

      $this->pwd_utente = $nuova_password;
      $this->messaggio = $this->messaggi(43);

      //if ($this->invia_mail($this->email_utente, 29, true)) {
      // $this->messaggio = $this->messaggi(13);
      //} //if
      //else {
      // $this->messaggio = $this->messaggi(14);
      //} //else
     } //else
    } //else
   } //else
  } //function registrazione_utente

  function validazione_email($chiave_validazione, $id_chiave) {
   global $db;
   if ($chiave_validazione != "" && strlen($chiave_validazione) == 32 && $id_chiave > 0) {
    $this->id = $id_chiave;
    if ($this->controllo_utente("validazione")) {
     $sql_mod = sprintf("UPDATE %s SET email = email_temp, email_temp = '' WHERE id = %d AND pwd = '%s'", $this->nome_tabella, $id_chiave, $chiave_validazione);
     if (mysql_query($sql_mod)) {
      $this->messaggio = $this->messaggi(18);
     } //if
     else {
      $this->messaggio = $this->messaggi(19);
     } //else
    } //if
    else {
     $this->messaggio = $this->messaggi(34);
    } //else
   } //if
   else {
    $this->messaggio = $this->messaggi(21);
   } //else
  } //function validazione_email

  function attivazione_account($chiave_attivazione, $id_chiave) {
   global $db;
   if ($chiave_attivazione != "" && strlen($chiave_attivazione) == 32 && $id_chiave > 0) {
    $this->id = $id_chiave;
    if ($this->controllo_utente("attivo")) {
     if ($this->attivazione_automatica) {
      $sql_mod = sprintf("UPDATE %s SET attivo = 's' WHERE id = %s AND pwd = '%s'", $this->nome_tabella, $id_chiave, $chiave_attivazione);
      if (mysql_query($sql_mod)) {
       if ($this->invia_mail_conferma($id_chiave)) {
        $this->messaggio = $this->messaggi(18);
       }
       else {
        $this->messaggio = $this->messaggi(14);
       }
      }
      else {
       $this->messaggio = $this->messaggi(19);
      }
     }
     else {
      if ($this->invia_mail($this->email_amministratore, 36, true)) {
       $this->messaggio = $this->messaggi(36);
      }
      else {
       $this->messaggio = $this->messaggi(14);
      }
     }
    }
    else {
     $this->messaggio = $this->messaggi(20);
    }
   }
   else {
    $this->messaggio = $this->messaggi(21);
   }
  } //function attivazione_account

  function invia_mail_conferma($id) {
   global $db;
   $sql = sprintf("SELECT email FROM %s WHERE id = %d", $this->nome_tabella, $id);
   //$email_utente = mysql_result(mysql_query($sql), 0, "email");
   $risultato_sql = $db->Execute($sql_pwd_dim); //&
   $row_fetched = $risultato_sql->FetchRow();
   $email_utente = $row_fetched[0];
   if ($this->invia_mail($email_utente, 37)) {
    return true;
   } //if
   else {
    return false;
   } //else
  } //function invia_mail_conferma

  function invia_mail($indirizzo_email, $num = 29, $invia_mail_amm = false) {
   $intestazione = "From: \"".$this->nome_webmaster."\" <".$this->email_webmaster.">\r\n";
   $intestazione .= "MIME-Version: 1.0\r\n";
   $intestazione .= "Mailer: Mailer ETI 0.10\r\n";
   $intestazione .= "Content-Type: text/plain; charset=\"iso-8859-1\"\r\n";
   $intestazione .= "Content-Transfer-Encoding: 7bit\r\n";
   if ($invia_mail_amm) {
    $oggetto = "Nuova richiesta registrazione utente...";
    $corpo = "Una nuova richiesta di registrazione e' stata effettuata il ".date("d-m-Y").":\r\n\r\nCliccare qui per accedere alla pagina amministrazione:\r\n\r\n"."http://".$_SERVER['HTTP_HOST'].$this->pagina_amministrazione."?id_login=".$this->id;
    mail($this->email_amministratore, $oggetto, $corpo, $intestazione);
   } //if
   $oggetto = $this->messaggi(28);
   $corpo = $this->messaggi($num);
   if (mail($indirizzo_email, $oggetto, $corpo, $intestazione)) {
    return true;
   } //if
   else {
    return false;
   } //else
  } //function invia_mail

  function dimenticata_password($email_invio_password) {
   global $db;
   if ($this->controllo_email($email_invio_password)) {
    $this->email_utente = $email_invio_password;
    if (!$this->controllo_utente("persa")) {
     $this->messaggio = $this->messaggi(22);
    } //if
    else {
     $sql_pwd_dim = sprintf("SELECT id, pwd FROM %s WHERE email = '%s'", $this->nome_tabella, $this->email_utente);
     $risultato_sql = $db->Execute($sql_pwd_dim); //&
     if ($risultato_sql) {
      $row_fetched = $risultato_sql->FetchRow();
      $this->id = $row_fetched[0];
      $this->pwd_utente = $row_fetched[1];
      if ($this->invia_mail($this->email_utente, 35)) {
       $this->messaggio = $this->messaggi(23);
      } //if
      else {
       $this->messaggio = $this->messaggi(14);
      } //else
     } //if
     else {
      $this->messaggio = $this->messaggi(15);
     } //else
    } //else
   } //if
   else {
    $this->messaggio = $this->messaggi(16);
   } //else
  } //function dimenticata_password

  function controllo_attivazione_password($stringa_controllo, $id) {
   global $db;
   if ($stringa_controllo != "" && strlen($stringa_controllo) == 32 && $id > 0) {
    $this->pwd_utente = $stringa_controllo;
    $this->id = $id;
    if ($this->controllo_utente("nuova_password")) {
     $sql_prendi_utente = sprintf("SELECT login FROM %s WHERE pwd = '%s' AND id = %d", $this->nome_tabella, $this->pwd_utente, $this->id);
     $ris_prendi_utente = mysql_query($sql_prendi_utente);
     $this->utente = mysql_result($ris_prendi_utente, 0, "login");
     return true;
    } //if
    else {
     $this->messaggio = $this->messaggi(21);
     return false;
    } //else
   } ///if
   else {
    $this->messaggio = $this->messaggi(21);
    return false;
   } //else
  } //function controllo_attivazione_password

  function attivazione_nuova_password($nuova_pass, $vecchia_pass, $id_utente) {
   global $db;
   if (strlen($nuova_pass) >= PWD_POLICY_MIN_LEN) {
    $sql_new_pass = sprintf("UPDATE %s SET pwd = '%s' WHERE pwd = '%s' AND id = %d", $this->nome_tabella, md5($nuova_pass), $vecchia_pass, $id_utente);
    if (mysql_query($sql_new_pass)) {
     $this->messaggio = $this->messaggi(30);
     return true;
    } //if
    else {
     $this->messaggio = $this->messaggi(14);
     return false;
    } //else
   } //if
   else {
    $this->messaggio = $this->messaggi(32);
    return false;
   } //else
  } //function attivazione_nuova_password

  function crea_form_campi($elemento_form, $etichetta, $obbl="", $lunghezza = 25) {
   $campo_form = "";
   $campo_form .= "<TR>\n<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n";
   $campo_form .= "<TD CLASS=\"testo10\">".$etichetta."</TD>\n";
   $campo_form .= "<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n";
   $campo_form .= "<TD CLASS=\"testo10\"><INPUT TYPE=\"text\" CLASS=\"testo10\" NAME=\"".$elemento_form."\" SIZE=\"".$lunghezza."\" VALUE=\"";
   if (isset($_REQUEST[$elemento_form])) {
    $campo_form .= $_REQUEST[$elemento_form];
   } //if
   elseif (isset($this->$elemento_form) && !isset($_REQUEST[$elemento_form])) {
    $campo_form .= $this->$elemento_form;
   } //elseif
   else {
    $campo_form .= "";
   } //else
   $campo_form .= "\">";
   if ($obbl == true) {
    $campo_form .= " *";
   } //if
   $campo_form .= "</TD>\n";
   $campo_form .= "<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n</TR>\n";
   return $campo_form;
  } //function crea_form_campi

  function crea_area_testo($campo_testo, $etichetta) {
   $areatesto = "";
   $areatesto .= "<TR>\n<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n";
   $areatesto .= "<TD CLASS=\"testo10\">".$etichetta."</TD>\n";
   $areatesto .= "<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n";
   $areatesto .= "<TD CLASS=\"testo10\"><TEXTAREA NAME=\"".$campo_testo."\" CLASS=\"testo10\">";
   if (isset($_REQUEST[$campo_testo])) {
    $areatesto .= $_REQUEST[$campo_testo];
   } //if
   elseif (isset($this->$campo_testo)) {
    $areatesto .= $this->$campo_testo;
   } //elseif
   else {
    $areatesto .= "";
   } //else
   $areatesto .= "</TEXTAREA></TD>\n";
   $areatesto .= "<TD CLASS=\"testo10\"><IMG SRC=\"/images/spaziatore.gif\" WidTH=\"8\"></TD>\n</TR>\n";
   return $areatesto;
  } //function crea_area_testo

  function messaggi($num) {
   $host = "http://".$_SERVER['HTTP_HOST'];
   switch ($this->lingua) {
    case "en":
     $msg[10] = "<FONT CLASS=\"rosso10\">Login and/or password did not match to the database.</FONT>";
     $msg[11] = "<FONT CLASS=\"rosso10\">Login and/or password is empty!</FONT>";
     $msg[12] = "<FONT CLASS=\"rosso10\">Sorry, a user with this login and/or e-mail address already exist.</FONT>";
     $msg[13] = "<FONT CLASS=\"rosso10\">Please check your e-mail and follow the instructions.</FONT>";
     $msg[14] = "<FONT CLASS=\"rosso10\">Sorry, an error occurred please try it again.</FONT>";
     $msg[15] = "<FONT CLASS=\"rosso10\">Sorry, an error occurred please try it again later.</FONT>";
     $msg[16] = "<FONT CLASS=\"rosso10\">The e-mail address is not valid.</FONT>";
     $msg[17] = "<FONT CLASS=\"rosso10\">The fields login (min. 6 char.) <br>and password (min. ".PWD_POLICY_MIN_LEN." char) are required.</FONT>";
     $msg[18] = "<FONT CLASS=\"testo10\">Your request is processed. Login to continue.</FONT>";
     $msg[19] = "<FONT CLASS=\"rosso10\">Sorry, cannot activate your account.</FONT>";
     $msg[20] = "<FONT CLASS=\"rosso10\">There is no account to activate.</FONT>";
     $msg[21] = "<FONT CLASS=\"rosso10\">Sorry, this activation key is not valid!</FONT>";
     $msg[22] = "<FONT CLASS=\"rosso10\">Sorry, there is no active account which match with this e-mail address.</FONT>";
     $msg[23] = "<FONT CLASS=\"testo10\">Please check your e-mail to get your new password.</FONT>";
     $msg[25] = "<FONT CLASS=\"rosso10\">Sorry, cannot activate your password.</FONT>";
     $msg[26] = "<FONT CLASS=\"rosso10\">The field e-mail and/or password are not valid, <br>please enter a valid e-mail address and password (min. 4 char)</FONT>";
     $msg[27] = "<FONT CLASS=\"rosso10\">Please check your e-mail and active your modifikation(s).</FONT>";
     $msg[28] = "Your request must be processed...";
     $msg[29] = "Hello,\r\n\r\nto attivo your request click the following link:\r\n".$host.$this->pagina_login."?ident=".$this->id."&attivo=".md5($this->pwd_utente)."&lingua=".$this->lingua;
     $msg[30] = "<FONT CLASS=\"testo10\">Your account is modified.</FONT>";
     $msg[31] = "<FONT CLASS=\"rosso10\">This e-mail address already exist, please use another one.</FONT>";
     $msg[32] = "<FONT CLASS=\"rosso10\">The field password (min. ".PWD_POLICY_MIN_LEN." char) is required.</FONT>";
     $msg[33] = "Hello,\r\n\r\nthe new e-mail address must be validated, click the following link:\r\n".$host.$this->pagina_login."?id=".$this->id."&validazione=".md5($this->pwd_utente)."&lingua=".$this->lingua;
     $msg[34] = "<FONT CLASS=\"rosso10\">There is no e-mail address for validation.</FONT>";
     $msg[35] = "Hello,\r\n\r\nEnter your new password next, please click the following link to enter the form:\r\n".$host.$this->password_page."?id=".$this->id."&attivo=".$this->pwd_utente."&lingua=".$this->lingua;
     $msg[36] = "Your request is processed and is pending for validation by the admin \r\nYou will get an e-mail if this is done.";
     $msg[37] = "Hello ".$this->utente.",\r\n\r\nThe account is active and it's possible to login now.\r\n\r\nAfter Login please fill data about Profile and Billing.\r\n\r\nClick on this link to access the login page:\r\n".$host.$this->pagina_login."\r\n\r\nkind regards\r\n".$this->nome_amministratore;
     $msg[38] = "<FONT CLASS=\"rosso10\">Select an account type!</FONT>";
     $msg[39] = "<FONT CLASS=\"rosso10\">Old Password not right!</FONT>";
     $msg[40] = "<FONT CLASS=\"rosso10\">Two new passwords don't match, please retype them!</FONT>";
     $msg[40] = "<FONT CLASS=\"rosso10\">Nuova Password and Ridigita Nuova Password must match and must be ".PWD_POLICY_MIN_LEN." char lenght.</FONT>";
     $msg[41] = "<FONT CLASS=\"rosso10\">All fields are mandatory!</FONT>";
     $msg[42] = "<FONT CLASS=\"rosso10\">Password already used. The password must be different from the latest ".PWD_POLICY_LAST_pwdS_TO_CHECK."!</FONT>";
     $msg[43] = "User loaded!";
     $msg[44] = "<FONT CLASS=\"rosso10\">The field Livello Accesso is mandatory!</FONT>";
     $msg[45] = "<FONT CLASS=\"rosso10\">The field Cognome is mandatory!</FONT>";
     $msg[46] = "<FONT CLASS=\"rosso10\">The field Livello Accesso must be in [1-10]!</FONT>";
    break;

    default:
     $msg[10] = "<FONT CLASS=\"rosso10\">Login e/o password non corretti.</FONT>";
     $msg[11] = "<FONT CLASS=\"rosso10\">Login e/o password vuoti!</FONT>";
     $msg[12] = "<FONT CLASS=\"rosso10\">Spiacenti, un utente con questa login e/o indirizzo e-mail esiste gi&agrave;.</FONT>";
     $msg[13] = "<FONT CLASS=\"rosso10\">Si prega di controllare la casella di posta e seguire le istruzioni.</FONT>";
     $msg[14] = "<FONT CLASS=\"rosso10\">Spiacenti, si &egrave; verificato un errore, si prega di riprovare.</FONT>";
     $msg[15] = "<FONT CLASS=\"rosso10\">Spiacenti, si &egrave; verificato un errore, si prega di riprovare pi&ugrave; tardi.</FONT>";
     $msg[16] = "<FONT CLASS=\"rosso10\">L&acute;indirizzo email non &egrave; valido.</FONT>";
     $msg[17] = "<FONT CLASS=\"rosso10\">I campi login (min. 6 caratteri) <br>e password (min. ".PWD_POLICY_MIN_LEN." caratteri) sono obbligatori.</FONT>";
     $msg[18] = "<FONT CLASS=\"testo10\">L&acute;account &egrave; stato attivato. Ora &egrave; possibile fare login e accedere all&acute;area riservata.</FONT>";
     $msg[19] = "<FONT CLASS=\"rosso10\">Spiacenti, impossibile attivare l&acute;account.</FONT>";
     $msg[20] = "<FONT CLASS=\"rosso10\">Nessun account da attivare.</FONT>";
     $msg[21] = "<FONT CLASS=\"rosso10\">Spiacenti, questa chiave di attivazione non &egrave; corretta!</FONT>";
     $msg[22] = "<FONT CLASS=\"rosso10\">Spiacenti, non esiste alcun account attivo corrispondente a questo indirizzo e-mail.</FONT>";
     $msg[23] = "<FONT CLASS=\"testo10\">Si prega di controllare la casella di posta per l&acute;attivazione della nuova password.</FONT>";
     $msg[25] = "<FONT CLASS=\"rosso10\">Spiacenti, impossibile attivare la password.</FONT>";
     $msg[26] = "<FONT CLASS=\"rosso10\">Il campo e-mail e/o password non sono validi, <br>si prega di inserire un indirizzo e-mail valido ed una password valida(min. 4 caratteri)</FONT>";
     $msg[27] = "<FONT CLASS=\"testo10\">Si prega di controllare la casella di posta e attivare le modifiche.</FONT>";
     $msg[28] = "La tua richiesta e' stata inoltrata.";
     $msg[29] = "Salve,\r\n\r\nper attivare il nuovo account si prega di cliccare sul link:\r\n\n".$host.$this->pagina_login."?ident=".$this->id."&attivo=".md5($this->pwd_utente)."&lingua=".$this->lingua;
     $msg[30] = "<FONT CLASS=\"testo10\">Il tuo account &egrave; stato modificato.</FONT>";
     $msg[31] = "<FONT CLASS=\"rosso10\">Questo indirizzo e-mail esite gi&agrave;, si prega di inserirne un altro.</FONT>";
     $msg[32] = "<FONT CLASS=\"rosso10\">Il campo password (min. ".PWD_POLICY_MIN_LEN." caratteri) &egrave; obbligatorio.</FONT>";
     $msg[33] = "Salve,\r\n\r\nil nuovo indirizzo e-mail deve essere validato, si prega di cliccare sul link:\r\n\n".$host.$this->pagina_login."?id=".$this->id."&validazione=".md5($this->pwd_utente)."&lingua=".$this->lingua;
     $msg[34] = "<FONT CLASS=\"rosso10\">Non esiste alcun indirizzo e-mail da validare.</FONT>";
     $msg[35] = "Salve,\r\n\r\nper inserire la nuova password si prega di cliccare sul seguente link:\r\n\n".$host.$this->password_page."?id=".$this->id."&attivo=".$this->pwd_utente."&lingua=".$this->lingua;
     $msg[36] = "La tua richiesta e' stata processata ed &egrave; in attesa di essere approvata dall&acute;amministratore\r\nRiceverai un&acute;e-mail ad approvazione avvenuta.";
     $msg[37] = "Salve,\r\n\r\nL'account e' attivo ed ora e' possibile effettuare il login.\r\n\r\nUna volta effettuato il Login si consiglia di inserire i dati relativi al Profilo Utente ed alla Fatturazione.\r\n\r\nCliccare sul seguente link per arrivare alla pagina di login:\r\n".$host.$this->pagina_login."\r\n\r\nGrazie per la registrazione\r\n".$this->nome_amministratore;
     $msg[38] = "<FONT CLASS=\"rosso10\">Selezionare un tipo di account!</FONT>";
     $msg[39] = "<FONT CLASS=\"rosso10\">Vecchia Password non corretta!</FONT>";
     $msg[40] = "<FONT CLASS=\"rosso10\">Il campo Nuova Password ed il campo Ridigita Nuova Password devono coincidere ed avere una lunghezza minima di ".PWD_POLICY_MIN_LEN." caratteri.</FONT>";
     $msg[41] = "<FONT CLASS=\"rosso10\">Tutti i campi sono obbligatori!</FONT>";
     $msg[42] = "<FONT CLASS=\"rosso10\">Password gi&agrave;  usata in precedenza. La password deve essere diversa dalle ultime ".PWD_POLICY_LAST_PWDS_TO_CHECK." usate!</FONT>";
     $msg[43] = "Utente caricato!";
     $msg[44] = "<FONT CLASS=\"rosso10\">Il campo Livello Accesso &egrave; obbligatorio!</FONT>";
     $msg[45] = "<FONT CLASS=\"rosso10\">Il campo Cognome &egrave; obbligatorio!</FONT>";
     $msg[46] = "<FONT CLASS=\"rosso10\">Il campo Livello Accesso deve essere compreso tra 1 e 10!</FONT>";
    break;
   } //switch
   return $msg[$num];
  } //function messaggi
 } //class Accesso_utente
?>
