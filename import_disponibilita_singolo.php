<?php
require_once('include/parametri_eti.inc.php');

set_time_limit (60000);


//servizio viaggi
//$codice = 'b8ac4414ed78205c46eabb63d646f07f';
//$id_cliente = 10;

$clienti = array(
	6 =>'a3ae744b30f3f429af59cf52fe0d028a',
	10 =>'b8ac4414ed78205c46eabb63d646f07f',
	18 =>'fd2s44ws28ghbb63fsf46ghTggf07f5N'
);



$only_off= array();


//$url="http://192.168.55.15:8111";
$url="http://xml2.eurotoursitalia.it:8870";



$username='service';
$password='el3dsj3n';





try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    die;
}


	

	  $xmlcontent="<?xml version=\"1.0\" encoding=\"UTF-8\"?>
	  <objectAvailabilityRQ>
	  <objectId>132061</objectId>
	  <psvno>9384462</psvno>
	  <clientCode>b8ac4414ed78205c46eabb63d646f07f</clientCode>
	  </objectAvailabilityRQ>";
	  $command="/objectAvailabilityRQ/";

	  $ch = curl_init($url.$command);
	  header('Content-Type: text/xml');

	  curl_setopt($ch, CURLOPT_POST, 1);
	  curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlcontent);
	  curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
	  curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, 'TLSv1');
	  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


	  $output = curl_exec($ch);
	  if(curl_errno($ch))
	  	print curl_error($ch);
	  else
	  	curl_close($ch);
	   $xml = simplexml_load_string($output);
	   
	   //echo "Ciao";	   
	   echo var_export($xml,true);

