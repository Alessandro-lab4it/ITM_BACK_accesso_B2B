<?php

function get_string_between($string, $start, $end)
{
	$string = ' ' . $string;
	$ini = strpos($string, $start);
	if ($ini == 0) return '';
	$ini += strlen($start);
	$len = strpos($string, $end, $ini) - $ini;
	return substr($string, $ini, $len);
}

$filename = "../log_traghetti/gettables.txt";
$handle = fopen($filename, "r");
$contents = fread($handle, filesize($filename));
fclose($handle);

//echo $contents;



$res=get_string_between($contents,'<GetTablesResponse xmlns="http://ws2.gnv.it:8090/OLTAService">',"</GetTablesResponse>");
$xml = simplexml_load_string($res);
foreach($xml->Ports->Port as $port){
    echo $port->Description."\n";
    echo $port->Code."\n";
}
//echo var_export($xml,true);

?>