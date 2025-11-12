<?php
// ****************************************
// INIZIO PARAMETRI ETI
// ****************************************

// ****************************************
// FINE PARAMETRI ETI
// ****************************************


// ****************************************
// INIZIO PARAMETRI POLICY
// ****************************************

 define("PWD_POLICY_EXPIRE", 90);
 //Lifetime: PWD_POLICY_EXPIRE giorni di durata della password presente
 define("PWD_POLICY_WARNING_BEFORE_EXPIRE", 10);
 //Expire Info & Expire Email: Preavviso di PWD_POLICY_WARNING_BEFORE_EXPIRE giorni con email di scadenza password
 define("PWD_POLICY_MIN_LEN", 6);
 //Min Length: minima lunghezza della password PWD_POLICY_MIN_LEN caratteri
 define("PWD_POLICY_LAST_PWDS_TO_CHECK", 3);
 //History Number: nuova password diversa dalle ultime PWD_POLICY_LAST_PWDS_TO_CHECK password inserite
 define("NOME_SITO_MAIL_EXPIRED", "BACK OFFICE EUROTOURS ITALIA");
 //Nome sito indicato nella mail di password expire
 define("MAIL_EXPIRED_PASSWORD_FROM", "info@eurotoursitalia.it");

// ****************************************
// FINE PARAMETRI POLICY
// ****************************************


// ****************************************
// INIZIO ACCESSO UTENTI
// ****************************************

 //usare questi percorsi e/o definire i percorsi della pagine "standard"
 define("PERCORSO_CLASSE", dirname($_SERVER['PHP_SELF'])."/"); //posizione dalla quale viene eseguita la classe
 $sec_path = "/accesso/"; //seconda posizione dove si trovano gli scripts
 define("PERCORSO_SCRIPTS", $sec_path);
 //nomi standard delle tabelle
 define("TABELLA_UTENTI", "utenti");
 define("TABELLA_OLD_PWD", "old_pwd");
 //variabili (percorsi) delle pagine standard (combinare i percorsi con quelli in cima alla pagina)
 define("PAGINA_LOGIN", PERCORSO_SCRIPTS."loginlab.php");
 define("PAGINA_LOGOUT", PERCORSO_SCRIPTS."logoutlab.php");
 define("PAGINA_PRINCIPALE", "/menu/index.php");
 define("PAGINA_ATTIVAZIONE_PASSWORD", PERCORSO_SCRIPTS."attivazione_password.php");
 define("PAGINA_ACCESSO_NEGATO", PERCORSO_SCRIPTS."accesso_negato.php");
 define("PAGINA_IP_NON_CONSENTITO", PERCORSO_SCRIPTS."ip_non_consentito.php");
 define("PAGINA_AMMINISTRAZIONE", PERCORSO_SCRIPTS."amministrazione_utenti.php");
 define("PAGINA_MODIFICA_PASSWORD", PERCORSO_SCRIPTS."cambio_password.php");
 //il percorso deve essere relativo alla root del sito
 //costanti per il settaggio email
 define("EMAIL_WEBMASTER", "assistenza@lab4it.com");
 define("NOME_WEBMASTER", "Assistenza BACK OFFICE EUROTOURS ITALIA");
 define("EMAIL_AMMINISTRATORE", "info@lab4it.com");
 define("NOME_AMMINISTRATORE", "Amministratore BACK OFFICE EUROTOURS ITALIA");
 define("NOME_COOKIE", "utente");
 define("PERCORSO_COOKIE", PERCORSO_SCRIPTS);
 define("LIVELLO_MINIMO_DI_ACCESSO", 1);
 define("LIVELLO_MASSIMO_DI_ACCESSO", 10);
 define("LIVELLO_ACCESSO_DEFAULT", 1);
 define("LIVELLO_AMMINISTRATORE_DEFAULT", 10);
 define("CONTROLLO_IP", false);

// ****************************************
// FINE ACCESSO UTENTI
// ****************************************


// ****************************************
// INIZIO DATABASE
// ****************************************

 // DRIVER MOTORE DI DATABASE DA UTILIZZARE
 //
 // $driver
 // Valori della variabile $driver:
 	// ORACLE -> oci8
 	// MYSQL -> mysql
 	// MYSQL IMPROVED -> mysqli (Mysql >4.1.3 - PHP >5)

 // VARIABILI DI CONNESSIONE AL DATABASE
 //
 // $host
 // $userid
 // $pwd
 // $database
 // Nota ADO:
 	// Si si utilizza Microsoft ADO e non OLEDB, è possibile impostare
 	// il parametro $database al data provider OLEDB che si sta usando.
 // Nota POSTGRESQL:
 	// Un'alternativa di connessione database è quella di passare la
 	// stringa standard di connessione PostgreSQL come parametro $host,
 	// gli altri parametri verranno ignorati.
 // Nota ORACLE e OCI8:
 	// Esistono due metodi per connettersi:
 	// 1)	Usare il nome TNS definito nel file tnsnames.ora locale
 	//	(o ONAMES o HOSTNAMES). Settare il nome nel parametro
 	//	$database, ed impostare il parametro $host a false.
 	//	# $oraname impostato in tnsnames.ora/ONAMES/HOSTNAMES
 	//	$host= false
	//	$userid = Nome Utente
	//	$pwd = Password
 	//	$database  = Nome TNS
 	// 2)	Impostare il parametro $host con l'indirizzo del server
 	//	Oracle, e il parametro $database al SID del database,
 	//	questo metodo bypassa tnsnames.ora
 	//	# bypassa tnsnames.ora
 	//	$host= Server:1521
	//	$userid = Nome Utente
	//	$pwd = Password
 	//	$database  = Nome Servizio (es. ora92, XE, ...)


 //ORACLE
 /*$base_dati="oracle";
 $host= "192.168.1.8:1521";
 $userid = "eurotours";
 $pwd = "eur658italia321";
 $database = "FERDBS";
 $driver = "oci8";
 $formato_data_oracle = "yyyy-mm-dd hh24:mi:ss";
 $lingua_oracle = "italian";*/

 //MYSQL
 $base_dati="mysql";
 $host= "localhost";
 $userid = "root";
 $pwd = "BFE468ujm";

 $host= "db";
 $userid = "usr_test";
 $pwd = "mypass123";

 $database  = "gestione_offerte";
 $database_traghetti  = "traghetti";
 $driver = "mysql";


 
 //POSTGRESQL
 /*$base_dati="postgresql";
 $host= "localhost";
 $userid = "eurotours";
 $pwd = "eur658italia321";
 $database  = "eurotours";
 $driver = "postgres";*/

// ****************************************
// FINE DATABASE
// ****************************************
?>
