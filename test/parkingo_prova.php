<?php

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"https://www.parkingo.com/api.php");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=getLocation");
//curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=getParks&type=prt&apt=CAX");
//curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=getPrice&idPark=6&dateFrom=2019-11-29 10:00:00&dateTo=2019-12-02 17:30:00&veichle_type=0");
//curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=sendBooking&idPark=5&dateFrom=2018-11-29 10:00:00&dateTo=2018-12-02 17:30:00&veichle_type=0&name=test&surname=test&email=test@test.com&cell=3331112225&passenger_number=4&veichle=Renault Clio&license_plate=TE000ST");
//curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=sendDelete&booking_number=4318337&notes=Era una prova");

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);
//echo $server_output;
curl_close ($ch);
$location = json_decode($server_output);
foreach ($location as $value) {
	$chParks = curl_init();

	curl_setopt($chParks, CURLOPT_URL,"https://www.parkingo.com/api.php");
	curl_setopt($chParks, CURLOPT_POST, 1);
	curl_setopt($chParks, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=getParks&type=".$value->type."&apt=".$value->iso);
	//curl_setopt($ch, CURLOPT_POSTFIELDS,"key=EuZXVyb3RvdXJzaXRhbGlhrs&op=getPrice&idPark=6&dateFrom=2019-11-29 10:00:00&dateTo=2019-12-02 17:30:00&veichle_type=0");

	// Receive server response ...
	curl_setopt($chParks, CURLOPT_RETURNTRANSFER, true);

	$server_outputParks = curl_exec($chParks);
	//echo $server_output;
	$parks = json_decode($server_outputParks);
	foreach ($parks as $park){
		foreach ($park->additional_services as $services) {
	        echo $services->id.";".$services->name.";".$value->iso."<br>";
	      }
	}
	curl_close ($chParks);
}

?>