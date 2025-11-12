<?php
ini_set('user_agent', 'My-Application/2.5');

function save_image($inPath,$outPath)
{ //Download images from remote server
    /*$in=    fopen($inPath, "rb");
    $out=   fopen($outPath, "wb");
    while ($chunk = fread($in,8192))
    {
        fwrite($out, $chunk, 8192);
    }
    fclose($in);
    fclose($out);*/

    //file_put_contents($outPath, file_get_contents($inPath));
    /*$ch = curl_init($inPath);
    $fp = fopen($outPath, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);*/

    $immagine = file_get_contents($inPath);
    //$nome_file = basename($url );
    file_put_contents( $outPath, $immagine);


}
$image_link=$_REQUEST["image_link"];
//https://storage.googleapis.com/cmsimages/cmsstructure/922/nicolaus-club-cala-della-torre-1578656185-287570473.jpg
//https://backoffice.eurotoutsitalia.it/utili/import_image.php?id_offerta=99999&number_image=1&image_link=https://storage.googleapis.com/cmsimages/cmsstructure/922/nicolaus-club-cala-della-torre-1578656185-287570473.jpg


require_once('/var/www/ftpeurotours/backoffice.eurotoursitalia.it/include/parametri_eti.inc.php');
require_once('/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/template_img.php');


try {
	$db=new PDO( 'mysql:dbname='.$database.';host='.$host,$userid,$pwd );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
	echo "CONNESSIONE DB FALLITA";
    die;
}


try {
    $id_offerta=$_REQUEST["id_offerta"];
    $image_link=$_REQUEST["image_link"];
    $number_image=$_REQUEST["number_image"];

    $directory2copy = '/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/images/offerte/';

    $folder_big= $directory2copy."big/";
    $folder_thumb= $directory2copy."thumb/";

    $fileatt_name="off_".$id_offerta.'_'.$number_image.'.jpg';

    save_image($image_link,$folder_big.$fileatt_name);


    perfectFormat($folder_big.$fileatt_name, $folder_big, $fileatt_name);

    //function create_img_template($fileatt,$fileatt_name,$folder_dest,$image_wide=false,$generate_thumb=true){
    create_img_template($fileatt_name,$fileatt_name,$folder_big);


    if($number_image>=1 && $number_image<=8){
        $query="update offerte set foto_0".$number_image."_thumb=?,foto_0".$number_image."_big=? where  id_offerta=?";
        $stmtQuery = $db->prepare($query);
        $stmtQuery->execute(array($fileatt_name,$fileatt_name,$id_offerta));
    }

    $query="INSERT INTO offerte_immagini(data_caricamento_record, utente_caricamento_record,data_modifica_record, utente_modifica_record, img_name_file,   img_type, id_offerta, ordine) 
            VALUES (NOW(),?,NOW(),?,?,?,?,?)";
    $stmtQuery = $db->prepare($query);
    $stmtQuery->execute(array("SYSTEM","SYSTEM",$fileatt_name,"4:3",$id_offerta,$number_image));
} catch (Exception $e) {
    echo 'Caught exception: ',  $e->getMessage(), "\n";
}


/*foto_01_thumb
foto_01_big


offerte_immagini
img_name_file
img_title
img_alt
img_type     "4:3"
id_offerta
ordine

*/
?>