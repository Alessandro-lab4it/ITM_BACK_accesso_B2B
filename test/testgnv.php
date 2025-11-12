<?php

$url="http://ws2.gnv.it:8090/OLTAService.asmx";
/*

http://ws2.gnv.it:8090/OLTAService.asmx
http://ws2.gnv.it:8090/OLTAService
*/

$pin="5787989248";
$codice="KNF6";

function get_string_between($string, $start, $end)
{
	$string = ' ' . $string;
	$ini = strpos($string, $start);
	if ($ini == 0) return '';
	$ini += strlen($start);
	$len = strpos($string, $end, $ini) - $ini;
	return substr($string, $ini, $len);
}


function CallSoapGNV($action, $xmlcontent,$SessionID=false)
{
        global $url;


        if($SessionID==false){
            $headers = array(
                "Content-type: text/xml;charset=\"utf-8\"",
                "Accept: text/xml",
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "Content-length: " . strlen($xmlcontent)                
            ); //SOAPAction: your op URL
        }else{
            $strCookie="ASP.NET_SessionId=".$SessionID."; path=/;";
            $headers = array(
                "Content-type: text/xml;charset=\"utf-8\"",
                "Accept: text/xml",
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "Content-length: " . strlen($xmlcontent),                
                //"Cookie: ".$strCookie
            ); //SOAPAction: your op URL

            //echo var_export($headers,true);
            //die;
        }
        
       
        



        // PHP cURL  for https connection with auth
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        

        //curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlcontent); // the SOAP request
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        if($SessionID!=false){
            $strCookie="ASP.NET_SessionId=".$SessionID."; path=/;";
            curl_setopt( $ch, CURLOPT_COOKIE, $strCookie );
            //echo "QUI COOKIE:".$strCookie;
            //die;
        }


        $output = curl_exec($ch);

        $info = curl_getinfo($ch);
        //$info = curl_getinfo($ch, CURLINFO_HEADER_OUT);
        //print_r($headers);
        if($SessionID!=false){
           echo "CURLINFO:\n";
           echo var_export($info,true);
           die;
        }

        if (curl_errno($ch)) {
            echo "ERRORE CURL";
            print curl_error($ch);
        } else {
            curl_close($ch);
        }


        return $output;
    }

function CallSoapGNV_old($action,$xmlcontent){
    global $url;

    $headers = array(
        "Content-type: text/xml;charset=\"utf-8\"",
        "Accept: text/xml",
        "Cache-Control: no-cache",
        "Pragma: no-cache",    
        "Content-length: ".strlen($xmlcontent),
    ); //SOAPAction: your op URL
    
    $fp = fopen('sequence.txt', 'a');

    $date = new DateTime();
    fwrite($fp,"RQ:".$action. " TIME:". $date->format('d-m-Y')." ".$date->format('H:m:s')."\n");    
    fwrite($fp,$xmlcontent."\n");
    
    // PHP cURL  for https connection with auth
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlcontent); // the SOAP request
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                            
    $output = curl_exec($ch);
    if(curl_errno($ch)){
        print curl_error($ch);
    }	  	
    else{
        curl_close($ch);	  
    }    
                      
    
    fwrite($fp,"\n\nRS:".$action. " TIME:". $date->format('d-m-Y')." ".$date->format('H:m:s')."\n\n\n");
    fwrite($fp,$output);
    fclose($fp);	

    return $output;
}








/*



$xmlcontent3='<env:Envelope xmlns:S="http://www.w3.org/2003/05/soap-envelope" xmlns:env="http://www.w3.org/2003/05/soap-envelope">
<env:Body>
    <GetTicketPDF xmlns="http://ws2.gnv.it:8090/OLTAService">
        <Request>
            <AgencyCode>KNF6</AgencyCode>
            <AgencyPIN>5787989248</AgencyPIN>
            <IPaddress>5.150.130.228</IPaddress>
            <Language>IT</Language>
            <TicketPfx>GN</TicketPfx>
            <TicketNo>06189160</TicketNo>
        </Request>
    </GetTicketPDF>
</env:Body>
</env:Envelope>';


$res=CallSoapGNV("GetTicketPDF",$xmlcontent3);


$list=get_string_between($res,"<CharacterStream>","</CharacterStream>");

$listchar=explode("\n",$list);

$fp = fopen('ticket_06189160.pdf', 'a');

foreach($listchar as $char){

  if (is_numeric($char)){
    fwrite($fp,chr($char));
  }
  
}
fclose($fp);	

die;
*/


/*
$xmlcontent='<env:Envelope xmlns:S="http://www.w3.org/2003/05/soap-envelope" xmlns:env="http://www.w3.org/2003/05/soap-envelope">
<env:Body>
    <GetTables xmlns="http://ws2.gnv.it:8090/OLTAService">
        <Request>
            <AgencyCode>P999</AgencyCode>
            <AgencyPIN>0082010491</AgencyPIN>
            <IPaddress>5.150.130.228</IPaddress>
            <Language>IT</Language>            
        </Request>
    </GetTables>
</env:Body>
</env:Envelope>';

$xmlcontent='<env:Envelope xmlns:S="http://www.w3.org/2003/05/soap-envelope" xmlns:env="http://www.w3.org/2003/05/soap-envelope">
<env:Body>
    <GetScheduleByLine xmlns="http://ws2.gnv.it:8090/OLTAService">
        <Request>
            <AgencyCode>P999</AgencyCode>
            <AgencyPIN>0082010491</AgencyPIN>
            <IPaddress>5.150.130.228</IPaddress>
            <Language>IT</Language>            
            <LineCode>GT</LineCode>            
            <Year>2024</Year>            
        </Request>
    </GetScheduleByLine>
</env:Body>
</env:Envelope>';

 
echo "GET SCHEDULE";
$res=CallSoapGNV("GetScheduleByLine",$xmlcontent);
echo $res;

die;
*/

/*$ip_server = $_SERVER['SERVER_ADDR'];
echo "IP SERVER:".$ip_server;*/


echo "INIT SESSION";

$xmlcontent_init_session='<env:Envelope xmlns:S="http://www.w3.org/2003/05/soap-envelope" xmlns:env="http://www.w3.org/2003/05/soap-envelope">
<env:Body>
    <InitSession xmlns="http://ws2.gnv.it:8090/OLTAService">
        <Request>
            <AgencyCode>'.$codice.'</AgencyCode>
            <AgencyPIN>'.$pin.'</AgencyPIN>
            <IPaddress>5.150.130.228</IPaddress>
            <Language>IT</Language>
        </Request>
    </InitSession>
</env:Body>
</env:Envelope>';

$res=CallSoapGNV("InitSession",$xmlcontent_init_session);

$SessionID=get_string_between($res,"<SessionID>","</SessionID>");

echo "SESSIONID:".$SessionID;

die;




$xmlcontentGetPrices='<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="http://ws2.gnv.it:8090/OLTAService">
<SOAP-ENV:Body>
  <ns1:GetPrices>
    <ns1:Request>
      <AgencyCode>'.$codice.'</AgencyCode>
      <AgencyPIN>'.$pin.'</AgencyPIN>
      <ns1:SessionID>'.$SessionID.'</ns1:SessionID>      
      <ns1:Language>IT</ns1:Language>
      <ns1:OutwardRoute>SN</ns1:OutwardRoute>
      <ns1:OutwardDate>30/06/2024</ns1:OutwardDate>
      <ns1:OutwardAdults>2</ns1:OutwardAdults>
      <ns1:OutwardChildren>1</ns1:OutwardChildren>
      <ns1:OutwardInfants>0</ns1:OutwardInfants>
      <ns1:OutwardCabins>0</ns1:OutwardCabins>
      <ns1:OutwardSeatAdults>0</ns1:OutwardSeatAdults>
      <ns1:OutwardSeatChildren>0</ns1:OutwardSeatChildren>
      <ns1:OutwardVehicles>
        <ns1:VehicleForPricing>
          <ns1:Length>4.99</ns1:Length>
          <ns1:Height>1.89</ns1:Height>
          <ns1:IsCamper>false</ns1:IsCamper>
          <ns1:HasTrailer>false</ns1:HasTrailer>
        </ns1:VehicleForPricing>
      </ns1:OutwardVehicles>
      <ns1:OutwardMotorbikes>0</ns1:OutwardMotorbikes>
      <ns1:OutwardDogs>0</ns1:OutwardDogs>
      <ns1:OutwardPets>0</ns1:OutwardPets>
      <ns1:ReturnRoute>NS</ns1:ReturnRoute>
      <ns1:ReturnDate>06/07/2024</ns1:ReturnDate>
      <ns1:ReturnAdults>2</ns1:ReturnAdults>
      <ns1:ReturnChildren>1</ns1:ReturnChildren>
      <ns1:ReturnInfants>0</ns1:ReturnInfants>
      <ns1:ReturnCabins>0</ns1:ReturnCabins>
      <ns1:ReturnSeatAdults>0</ns1:ReturnSeatAdults>
      <ns1:ReturnSeatChildren>0</ns1:ReturnSeatChildren>
      <ns1:ReturnVehicles>
        <ns1:VehicleForPricing>
          <ns1:Length>4.99</ns1:Length>
          <ns1:Height>1.89</ns1:Height>
          <ns1:IsCamper>false</ns1:IsCamper>
          <ns1:HasTrailer>false</ns1:HasTrailer>
        </ns1:VehicleForPricing>
      </ns1:ReturnVehicles>
      <ns1:ReturnMotorbikes>0</ns1:ReturnMotorbikes>
      <ns1:ReturnDogs>0</ns1:ReturnDogs>
      <ns1:ReturnPets>0</ns1:ReturnPets>
      <ns1:EU_ResidentHolder>false</ns1:EU_ResidentHolder>
      <ns1:PaxInsurance>false</ns1:PaxInsurance>
      <ns1:VehicleInsurance>false</ns1:VehicleInsurance>
      <ns1:MyGNV></ns1:MyGNV>
      <ns1:Coupon></ns1:Coupon>
      <ns1:ApplyPromos>A</ns1:ApplyPromos>
    </ns1:Request>
  </ns1:GetPrices>
</SOAP-ENV:Body>
</SOAP-ENV:Envelope>';

$res=CallSoapGNV("GetPrices",$xmlcontentGetPrices,$SessionID);

echo "GETPRICES\n";
echo $res;


die;

$OutwardSailings=get_string_between($res,"<OutwardSailings>","</OutwardSailings>");
$ReturnSailings=get_string_between($res,"<ReturnSailings>","</ReturnSailings>");

$ID_A=get_string_between($OutwardSailings,"<SailingID>","</SailingID>");
$ID_R=get_string_between($ReturnSailings,"<SailingID>","</SailingID>");



$xmlcontentConfirm='
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="http://ws2.gnv.it:8090/OLTAService">
  <SOAP-ENV:Body>
    <ns1:ConfirmBooking>
      <ns1:Request>
        <ns1:AgencyCode>P999</ns1:AgencyCode>
        <ns1:AgencyPIN>0082010491</ns1:AgencyPIN>
        <ns1:SessionID>'.$SessionID.'</ns1:SessionID>
        <ns1:Language>IT</ns1:Language>
        <ns1:PurchaseType>T</ns1:PurchaseType>
        <ns1:OutwardSailingID>'.$ID_A.'</ns1:OutwardSailingID>
        <ns1:OutwardSelectedOptionIndex>1</ns1:OutwardSelectedOptionIndex>
        <ns1:OutwardVehicles>
          <ns1:VehicleForBooking>
            <ns1:Index>2</ns1:Index>
            <ns1:PlateNumber>CB-791-TF</ns1:PlateNumber>
            <ns1:Description>BMW</ns1:Description>
            <ns1:Nationality>IT</ns1:Nationality>
            <ns1:GPLSupply>false</ns1:GPLSupply>
          </ns1:VehicleForBooking>
        </ns1:OutwardVehicles>
        <ns1:OutwardCountryPrefix>IT</ns1:OutwardCountryPrefix>
        <ns1:OutwardPhonePrefix>+39</ns1:OutwardPhonePrefix>
        <ns1:OutwardPhoneNumber>3401234567</ns1:OutwardPhoneNumber>
        <ns1:ReturnSailingID>'.$ID_R.'</ns1:ReturnSailingID>
        <ns1:ReturnSelectedOptionIndex>1</ns1:ReturnSelectedOptionIndex>
        <ns1:ReturnVehicles>
          <ns1:VehicleForBooking>
            <ns1:Index>2</ns1:Index>
            <ns1:PlateNumber>CB-791-TF</ns1:PlateNumber>
            <ns1:Description>BMW</ns1:Description>
            <ns1:Nationality>IT</ns1:Nationality>
            <ns1:GPLSupply>false</ns1:GPLSupply>
          </ns1:VehicleForBooking>
        </ns1:ReturnVehicles>
        <ns1:ReturnCountryPrefix>IT</ns1:ReturnCountryPrefix>
        <ns1:ReturnPhonePrefix>+39</ns1:ReturnPhonePrefix>
        <ns1:ReturnPhoneNumber>3401234567</ns1:ReturnPhoneNumber>
        <ns1:Email>aa@bb.com</ns1:Email>
        <ns1:PaxList>
          <ns1:Passenger>
            <ns1:Surname>TEST</ns1:Surname>
            <ns1:Name>AAA</ns1:Name>
            <ns1:Type>A</ns1:Type>
            <ns1:TicketHolder>true</ns1:TicketHolder>
            <ns1:Sex>M</ns1:Sex>
            <ns1:PMR>false</ns1:PMR>
            <ns1:Nationality>IT</ns1:Nationality>
            <ns1:DocumentType>PP</ns1:DocumentType>
            <ns1:DocumentNumber>ddddddddd</ns1:DocumentNumber>
            <ns1:DateOfBirth>16/06/1971</ns1:DateOfBirth>
            <ns1:PlaceOfBirth>ROMA</ns1:PlaceOfBirth>
            <ns1:LegIndicator>0</ns1:LegIndicator>
          </ns1:Passenger>
          <ns1:Passenger>
            <ns1:Surname>TEST</ns1:Surname>
            <ns1:Name>BBB</ns1:Name>
            <ns1:Type>A</ns1:Type>
            <ns1:TicketHolder>false</ns1:TicketHolder>
            <ns1:Sex>F</ns1:Sex>
            <ns1:PMR>false</ns1:PMR>
            <ns1:Nationality>IT</ns1:Nationality>
            <ns1:DocumentType>PP</ns1:DocumentType>
            <ns1:DocumentNumber>ddddddddd</ns1:DocumentNumber>
            <ns1:DateOfBirth>06/09/1974</ns1:DateOfBirth>
            <ns1:PlaceOfBirth>PISA</ns1:PlaceOfBirth>
            <ns1:LegIndicator>0</ns1:LegIndicator>
          </ns1:Passenger>
          <ns1:Passenger>
            <ns1:Surname>TEST</ns1:Surname>
            <ns1:Name>CCC</ns1:Name>
            <ns1:Type>C</ns1:Type>
            <ns1:TicketHolder>false</ns1:TicketHolder>
            <ns1:Sex>F</ns1:Sex>
            <ns1:PMR>false</ns1:PMR>
            <ns1:Nationality>IT</ns1:Nationality>
            <ns1:DocumentType>PP</ns1:DocumentType>
            <ns1:DocumentNumber>ddddddddd</ns1:DocumentNumber>
            <ns1:DateOfBirth>06/09/2015</ns1:DateOfBirth>
            <ns1:PlaceOfBirth>PISA</ns1:PlaceOfBirth>
            <ns1:LegIndicator>0</ns1:LegIndicator>
          </ns1:Passenger>
        </ns1:PaxList>
      </ns1:Request>
    </ns1:ConfirmBooking>
  </SOAP-ENV:Body>
</SOAP-ENV:Envelope>
';

$res=CallSoapGNV("ConfirmBooking",$xmlcontentConfirm);




?>