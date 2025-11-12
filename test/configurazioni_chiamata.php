<?php
/*
	0 => 'Corsica Ferries',
	1 => 'Moby Tirrenia',
	2 => 'Grimaldi',

	Corsica:
	I codici da utilizzare: Tariffa TO 180338001
 	Tariffa Standard 180339001

 	Grimaldi
 	TESTEURO / Gr1M4Ld1!
*/
require_once("chiamataWebServices.php");

$array_settings = array(
    'curl_company' => 2,
    'curl_xml' => "<soap:Envelope xmlns:soap='http://schemas.xmlsoap.org/soap/envelope/'>
            <soap:Body>
                <ns1:linesAvailability xmlns:ns1='http://xmlsoap.grimaldiwebservices.it'>
                    <ns1:GRI_LinesAvailRQ>
                        <ns1:userinfo>
                            <ns1:user>EUROTOURS</ns1:user>
                            <ns1:password>3UT0Xm7S!</ns1:password>
                        </ns1:userinfo>
                    </ns1:GRI_LinesAvailRQ>
                </ns1:linesAvailability>
            </soap:Body>
        </soap:Envelope>",
    'curl_url' => "https://soagds.grimaldi-app.com/GdsSoap/SoapServices/bpelsoapavailability_client_ep?wsdl",
    'curl_method' => '',
);
$array_settings_optionCurl = array(
    'CURLOPT_VERBOSE' => true,
    'CURLOPT_USERPWD' => 'SOAPLIVE:19GrS04p72!', // credenziali di primo livello, SOLO PER GRIMALDI
);
$ris = new getInfoByMethod($array_settings['curl_company'], $array_settings['curl_xml'], $array_settings['curl_url'], $array_settings['curl_method'], $array_settings_optionCurl);
echo ($ris->response);

?>