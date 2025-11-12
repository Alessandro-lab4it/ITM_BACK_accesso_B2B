<?php
/*$db_hostname2 = "localhost";
$db_username2 = "dbeurotours";
$db_password2 = "30+ejn(Q0dK=MsF2GsIl[zn";
$db_database2 = "dbpeakwork";



try {
   $db2=new PDO( 'mysql:dbname='.$db_database2.';host='.$db_hostname2,$db_username2,$db_password2 );
   $db2->exec("set names utf8");
   //$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
   $db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   

} catch (PDOException $e) {
    echo "ERRORE CONNESSIONE DATABASE";
    die;
}
*/




$url="http://34.90.136.219:8200/pws/rest/hotelmatrix";

for($i=1;$i<=1;$i++){

  $dateStart="2022-04-01";
  $dateEnd="2022-12-31";

    /*$myDateTime = DateTime::createFromFormat('Y-m-d', $date_from);
	$dateTemp = $myDateTime->format('Y-m-d');
    $date_to = date('Y-m-d', strtotime($dateTemp ." + 7 day"));
    $searchTo = date('d.m.Y', strtotime($dateTemp ." + 7 day"));*/

$request_xml='<?xml version="1.0" encoding="UTF-8"?>
<HotelMatrixRequest xmlns="http://www.peakwork.net/pws/2010/03" AuthKey="2085d0dfc431dc7a39a0c1a116a9f11d" Lang="en_GB" Currency="EUR" OnRequestBookable="true" TransferIncluded="0" PricesByPax="1" PriceType="discount" ShowAsLocalTime="1" ShowAllotment="true" ShowRatings="0" VariantX="roomCode" VariantY="date">
  <TravelPeriod DurationAppliance="hotel">
    <DepartureDate>'.$dateStart.'</DepartureDate>
    <ReturnDate>'.$dateEnd.'</ReturnDate>
    <Duration>2147483646</Duration>
  </TravelPeriod>
  <Travellers>
    <Adult Age="30" RefId="1"/>
    <Adult Age="30" RefId="2"/>
  </Travellers>
  <Location/>
  <Hotel>
    <References>      
      <GiataCode>63812</GiataCode>
    </References>
    <HotelAttributeCodeList AttributeOperator="and" FQN="true"/>
    <Rooms>
      <Room>
        <PersonAssignments>
          <PersonAssignment RefId="1"/>
          <PersonAssignment RefId="2"/>
        </PersonAssignments>
      </Room>
    </Rooms>
    <GlobalTypeList Operator="or" ReturnAs="separate"/>
  </Hotel>
</HotelMatrixRequest>';

  
$curl = curl_init($url);        

curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
    "Content-Type: application/xml",
    "Accept: application/xml",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_POSTFIELDS, $request_xml);
//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($curl);



if(curl_errno($curl)){
    print curl_error($curl);
    curl_close($curl);
    die;
}            
else
{
    $valid_xml=true;
    curl_close($curl);    
}


$res_xml=simplexml_load_string($result);

foreach($res_xml->Hotel as $hotel){
    echo $hotel->Name."\n";
    foreach($hotel->Offers->Offer as $offer){
        echo $offer["ArrivalDate"]." DAYS:".$offer["LengthOfStay"];
        foreach($offer->Price->PriceByPax as $Price){
            echo " Prezzo per adulto:". $Price["Amount"];
            break;
        }         
        echo "\n";
    }    
}    
}
?>