<?php
/*
$company
    0 => 'Corsica Ferries',
    1 => 'Moby Tirrenia',
    2 => 'Grimaldi',
*/
class getInfoByMethod {
    private $url;
    private $method;
    private $xml;
    private $response;
    
    public function __construct($company, $xml, $url, $method = '', $settings) {
        $this->company = $company;
        $this->url = $url;
        $this->xml = $xml;
        $this->method = $method;
        $this->curl_settings = $settings;
        $this->load();
    }
    public function load() {
        /**********************************************/
        $fp = fopen('_TODELETE_5.txt', 'w');
        fwrite($fp, $this->company . "\n-" . $this->xml . "\n-" . $this->url . "\n-" . var_export($this->curl_settings, true));
        fclose($fp);
        /**********************************************/
        if($this->company == 0)//corsica
            $this->xml = "data=" . $this->xml;
        //if($this->company != 2)// Grimaldi è in http tutti gli altri in https MA SOLO IN TEST, IN PRODUZIONE SONO TUTTI HTTPS
            $boolean_curlopt_ssl_verifypeer = false;
        //else
            //$boolean_curlopt_ssl_verifypeer = true;
        $ch = curl_init();
        if($this->company == 2)// Grimaldi
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml; charset=utf8;'));
        curl_setopt($ch, CURLOPT_VERBOSE, $this->curl_settings['CURLOPT_VERBOSE']); // output to command line
        curl_setopt($ch, CURLOPT_USERPWD, $this->curl_settings['CURLOPT_USERPWD']); // Eventuali credenziali di primo livello
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $this->xml);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $boolean_curlopt_ssl_verifypeer);
        $this->response = curl_exec($ch);
        curl_close($ch);
    }

    public function __get($name) {
        return $this->response;
    }
}

?>