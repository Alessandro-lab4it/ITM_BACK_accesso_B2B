<?php

$xml='<?xml version="1.0" encoding="UTF-8"?><OnMessage_offercodesAvailability_InputVariable>
<part xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" name="payload">
<ns3:offercodesAvailability xmlns:ns3="http://xmlsoap.grimaldiwebservices.it" xmlns:ns2="http://schemas.xmlsoap.org/ws/2003/03/addressing">
<ns3:GRI_OfferCodesRQ>
<ns3:userinfo>
<ns3:user>TESTEURO</ns3:user>
<ns3:password>Gr1M4Ld1!</ns3:password>
<ns3:language>ITALIAN</ns3:language>
</ns3:userinfo>
<ns3:offercodesearch>
<ns3:departureport>ITLIV</ns3:departureport>
<ns3:arrivalport>ITOLB</ns3:arrivalport>
<ns3:departuredatefrom>20180910</ns3:departuredatefrom>
<ns3:departuredateto>20180915</ns3:departuredateto>
</ns3:offercodesearch>
</ns3:GRI_OfferCodesRQ>
</ns3:offercodesAvailability>
</part>
</OnMessage_offercodesAvailability_InputVariable>';

/*<ns1:password>Gr1M4Ld1!</ns1:password>
               <ns1:language>ITALIAN</ns1:language>*/
               
			   

$xml=
'<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
        <ns1:offercodesAvailability xmlns:ns1="http://xmlsoap.grimaldiwebservices.it">
            <ns1:GRI_OfferCodesRQ>
            <ns1:userinfo>               
               <ns1:user>TESTEURO</ns1:user>
			   <ns1:user>EUROTOURS</ns1:user>
               <ns1:password>3UT0Xm7S!</ns1:password>
            </ns1:userinfo>
            <ns1:offercodesearch>
               <ns1:departureport>ITLIV</ns1:departureport>
               <ns1:arrivalport>ITOLB</ns1:arrivalport>
               <ns1:departuredatefrom>20181001</ns1:departuredatefrom>
               <ns1:departuredateto>20181015</ns1:departuredateto>
            </ns1:offercodesearch>
         </ns1:GRI_OfferCodesRQ>
         </ns1:offercodesAvailability>
    </soap:Body>
</soap:Envelope>';


$url="http://soatest.grimaldiwebservices.it/soa-infra/services/xmlsoap/SoapServices/bpelsoapavailability_client_ep?wsdl";

$url="https://soagds.grimaldi-app.com/GdsSoap/SoapServices/bpelsoapavailability_client_ep?wsdl";

$ch = curl_init();
$boolean_curlopt_ssl_verifypeer = false;     
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml; charset=utf8'));
curl_setopt($ch, CURLOPT_VERBOSE, true); // output to command line
//curl_setopt($ch, CURLOPT_USERPWD, "SOAPTEST:GRIMALDI13"); // Eventuali credenziali di primo livello
curl_setopt($ch, CURLOPT_USERPWD, "SOAPLIVE:3UT0Xm7S!"); // Eventuali credenziali di primo livello
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $boolean_curlopt_ssl_verifypeer);
$response = curl_exec($ch);
curl_close($ch);

var_dump($response);

 ?>