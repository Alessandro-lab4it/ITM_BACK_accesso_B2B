<?php
ini_set('user_agent', 'My-Application/2.5');

function save_image($inPath,$outPath)
{ 

    $immagine = file_get_contents($inPath);    
    file_put_contents( $outPath, $immagine);

    
}
$image_link="https://www.veratour.it/share/img/img.cfm/?src=opentur/VERATOUR/cms/1304548/b-590-beach_villa_Maldives-Gangehi_S4A5682.jpg";

save_image($image_link,"test.jpg");

?>