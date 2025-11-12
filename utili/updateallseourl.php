<?php
//error_reporting(0); 

//require_once('/var/www/ftpeurotours/backoffice.eurotoursitalia.it/include/parametri_eti.inc.php');
require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");
require_once('../menu/gestione_offerte/funzione_inserisci_seo.php');



	
	$query_controllo_offerta= "select id_offerta,seo_url from offerte where 1 order by id_offerta desc";
	
	
	$rs_offerta = $db->Execute($query_controllo_offerta);
	$conta=0;
	while ($row= $rs_offerta->FetchRow()) {
		$seo_url_new=componiSeoUrl($db,$row["id_offerta"]);
		

		if($seo_url_new!=$row["seo_url"]){
			echo $row["id_offerta"]." CURRENT SEO:".$row["seo_url"]." NEW SEO URL:".$seo_url_new."<br>\n";
		}
		$conta++;
		if($conta==1000) break;
	} 
	
	
	
	
	
	






?>