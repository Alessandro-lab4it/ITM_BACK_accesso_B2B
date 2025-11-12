<?php
require_once($_SERVER['DOCUMENT_ROOT']."/include/funzioniprincipali.php");
require_once('../menu/gestione_offerte/funzione_inserisci_seo.php');
set_time_limit (60000); //$username='service'; //$password='el3dsj3n';

/* try { $db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
	echo "CONNESSIONE DB FALLITA";
    die;
}
*/
/********************************************************************************************/
$query = 'Select id_offerta ,portale_prenotazione , seo_description, seo_keywords	
from offerte
WHERE portale_prenotazione IN (2,3,4,5) AND (seo_description IS NULL OR seo_description = "") AND (seo_keywords IS NULL OR seo_keywords = "") AND enable_automatic_seo="s"';

//$query = 'SELECT id_offerta ,portale_prenotazione , seo_description, seo_keywords FROM offerte WHERE portale_prenotazione IN (2,3,4,5) AND enable_automatic_seo="s"';

$rs_offerta = $db->Execute($query);

//echo var_export($rs_offerta,true);



while ($arr_offerta = $rs_offerta->FetchRow()) {
    aggiungiSeo($db,$arr_offerta['id_offerta'], "-" , false);
    //$query2 = 'SELECT id_offerta_cliente FROM offerte_cliente WHERE id_offerta = '.$arr_offerta['id_offerta'].' AND (seo_description_cli IS NULL OR seo_description_cli = "") AND (seo_keywords_cli IS NULL OR seo_keywords_cli = "")';
    $query2 = 'SELECT id_offerta_cliente FROM offerte_cliente WHERE id_offerta = '.$arr_offerta['id_offerta'];

    $rs_offerta_cliente = $db->Execute($query2);


    while ($arr_offerta_cliente = $rs_offerta_cliente->FetchRow()) {
        aggiungiSeo($db,$arr_offerta['id_offerta'], $arr_offerta_cliente['id_offerta_cliente'] , false);
        //  echo $arr_offerta['id_offerta'] . ' '. $arr_offerta_cliente['id_offerta_cliente'];
    
    }

}
