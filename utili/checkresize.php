<?php

set_time_limit(0);

require_once('/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/template_img.php');
// PER CAPIRE SE é 600x400 NEL CASO CONTRARIO LA RIDIMENSIONA

//$directory = 'C:\xampp\htdocs\progetto_immagini\EsempiImmaginiOriginaliEModificate';
$directory4func = '/var/www/ftpeurotours/backoffice.eurotoursitalia.it/menu/gestione_offerte/images/offerte/big';

$conta=0;
$cdir = scandir($directory4func);
foreach ($cdir as $key => $value)
{
      if (!in_array($value,array(".","..",".listing")))
      {        
            
            if(strpos($value,"off_")!==false){

                try {
                    if(perfectFormat($directory4func . '/' .$value, $directory4func, $value)==1){
                        create_img_template($value,$value,$directory4func."/");
                        echo $value." MODIFICATO\n";
                        $conta++;
                        sleep(1);
                        //if($conta==10) die;                    
                    }else{
                        echo $value." OK\n";
                    }    
                } catch (Exception $e) {
                    echo 'Caught exception: ',  $e->getMessage(), "\n";
                }
                

                
            }else{
                echo $value." SALTA\n";
            }
            
            
      }
}


/*
//CICLA TUTTE LE FOTO DELLA CARTELLA (NO sottocartelle)
$rdi = new RecursiveDirectoryIterator( $directory4func );
//$rii = new RecursiveIteratorIterator( $rdi );
 
foreach ( $rdi as $file ) {
        if ( $file->isDir() ) { continue; }
    
        if ( ! in_array( mime_content_type( $file->getPathname() ), array(
            'png' => 'image/png',
            'jpe' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'ico' => 'image/vnd.microsoft.icon',
            'tiff' => 'image/tiff',
            'tif' => 'image/tiff',
            'svg' => 'image/svg+xml',
        ) ) ) { continue; }
        
        $directory_plus_file_name = $directory4func . '/' .$file->getFilename();

        echo $file->getFilename()."<br>";;
        //FUNCTION ESEMPIO perfectFormat($directory_plus_file_name, $directory, $file);
        //perfectFormat($directory_plus_file_name, $directory4func, $file);
    }
*/

?>