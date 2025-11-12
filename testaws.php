<?php
require 'aws-sdk/aws-autoloader.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;



$bucketName = 'imgeti';
$s3 = new S3Client(array(
    'version' => 'latest',
    'region'  => 'eu-central-1',
    'credentials' => array(
        'key'    => '',
        'secret' => '',
    )
));


//aws s3 cp 
/*
/home/lab4it/progetti_web/backoffice.eurotoursitalia.it/menu/gestione_offerte/servizioviaggi.it/temi/wide/testaws_mare_estate.jpg 

s3://imgeti/menu/gestione_offerte/servizioviaggi.it/temi/wide/testaws_mare_estate.jpg --acl public-read
*/



$keyname = 'menu/gestione_offerte/servizioviaggi.it/temi/wide/testaws_mare_estate.jpg';
// $filepath should be absolute path to a file on disk						
$filepath = '/home/lab4it/progetti_web/backoffice.eurotoursitalia.it/menu/gestione_offerte/servizioviaggi.it/temi/wide/testaws_mare_estate.jpg';
						
// Instantiate the client.
//$s3 = S3Client::factory();

// Upload a file.
$result = $s3->putObject(array(
    'Bucket'       => $bucketName,
    'Key'          => $keyname,
    'SourceFile'   => $filepath,
    'ACL'          => 'public-read',
    
));

echo $result['ObjectURL'];