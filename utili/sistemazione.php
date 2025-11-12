<?php



function ExecuteParamQuery($query,$bind_param,$typeArray){
		global $db;

		$stmt = $db->prepare($query);
		foreach ($bind_param as $key => $value) {
				$stmt->bindParam($key, $bind_param[$key], $typeArray[$key]);
		}
		if ($stmt->execute()){

		}else{
			echo "errore: <br>";
			var_dump($query);
			echo "<br>";
			var_dump($bind_param);
			echo "<br>";
			var_dump($typeArray);
			echo "<br>";
			$stmt->debugDumpParams();
			die;
		}
		$rows=$stmt->fetchAll();
		return $rows;

}


function extractStringUntil($original,$until){
	$pos = strpos($original, $until);
	$extracted = null;
	if($pos !== false){
			$extracted=trim(substr($original,0,$pos));
			$original = substr($original,$pos);
	}
	return array('extracted' => $extracted, 'original' => $original);
}

function extractStringUntilWithCheck($original,$until,$id_offerta, $not_contain){

	if(stripos($original, $until) === 0){
		return null;
	}

	$result = extractStringUntil($original,$until);
	$extracted = null;
	if($result['extracted'] === null){
		//error_log("non presente ".$until." id_offerta=".$id_offerta );
		//die;
		return null;
	}else{
		if($result['extracted'] == ""){
			$found = false;
			foreach( $not_contain as $value){
				if($value==$until){
					continue;
				}
				$result_temp = extractStringUntil($result['original'],$value);
				if($result_temp['extracted']!==null){
					$found = true;

					break;
				}
			}
			if($found){
				error_log("stringa vuota fino a limite id_offerta=".$id_offerta . " ".$until);
				die;
			}

		}else{
			$extracted = $result['extracted'];
			$found = false;
			foreach( $not_contain as $value){
				$result_temp = extractStringUntil($extracted,$value);
				if($result_temp['extracted']!==null && stripos($extracted,$value)!==0){
					$found = true;
					//error_log($extracted);
					//error_log($value);
					break;
				}
			}
			if($found){
				//error_log("trovato ".$value." all'inerno della stringa estratta fino a id_offerta=".$id_offerta . " ".$until);
				return $value;
			}
		}
	}
	if(!isset($result['original'])){
		error_log("nessun risultato fino a id_offerta=".$id_offerta . " ".$until);
	}
	return array('extracted' => $extracted, 'original' => $result['original']);
}
/*
$result_temp = extractStringUntil("Orari indicativi di check-in dalle ore 14:00; check-out entro le ore 10:00.","Animal");
var_dump($result_temp);die;*/

/*
$test="ciamo mondo. Hello world .Test di prova. Saluti";
$res = extractStringUntil($test,"Hello");
var_dump($res['extracted']);
var_dump($res['original']);

$res = extractStringUntil($res['original'],"Saluti");
var_dump($res['extracted']);
var_dump($res['original']);

die;*/

 if(stripos($_SERVER['HTTP_HOST'],"lab4it.local")!==false){
 	$db_hostname = "localhost";
 	//$db_hostname = "192.168.55.16;port=4040";
	//$db_hostname = "192.168.55.16";
 	$db_username = "root";
 	$db_password = "BFE468ujm";
 	$db_database = "gestione_offerte";
 }else{
	$db_hostname = "localhost";
	$db_username = "dbeurotours";
	$db_password = "30+ejn(Q0dK=MsF2GsIl[zn";
	$db_database = "gestione_offerte";
 }

 try {
	$db=new PDO( 'mysql:dbname='.$db_database.';host='.$db_hostname,$db_username,$db_password );
	$db->exec("set names utf8");
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
		require_once($path_include."include/manutenzione.php");
    die;
}

//id_offerta = 8942
$query = "select id_offerta,backup_testo_sistemazione,backup_servizi_in,backup_note_offerta_new,backup_note_condizioni_contrattuali from offerte where 1 ORDER BY id_offerta DESC";
/*$bind_param=array(":id_cliente"=>$id_cliente_principale);
$type_param=array(":id_cliente"=>PDO::PARAM_INT);*/

$bind_param=array();
$type_param=array();

$rows=ExecuteParamQuery($query,$bind_param,$type_param);


$conta=0;
$trovati=0;
$navi=0;
$conta_servizi_in=0;

echo "<table border='1'>";
echo "<tbody>";

foreach ($rows as $row) {
	$id_offerta = $row["id_offerta"];

		$row['servizi_in'] = $row['backup_servizi_in'];
		$row['testo_sistemazione'] = $row['backup_testo_sistemazione'];
		$row['note_offerta_new'] = $row['backup_note_offerta_new'];
		$row['note_condizioni_contrattuali'] = $row['backup_note_condizioni_contrattuali'];
		echo "<tr>";
		echo "<td style='width:50%'>";
		echo "<strong>IDOFFERTA:".$row["id_offerta"]."</strong>";
		echo "</td>";
		echo "<td>";
		echo "";
		echo "</td>";




		$note_soggiorno="";
		$orari_checkin_out="";
		$note_trasferimenti="";

		$frasi_da_escludere = array(
			'Bimb',
			'Bambin',
			'Occupazion',
			'Animal',
			'Orari indicativi di',
			'Trasferimenti',
			'Offerta soggetta',
		);



		$arr_frase_to_key = array(
			'Bimb' => 'bimbo',
			'Bambin' => 'bimbo',
			'Occupazion' =>'occupazione',
			'Animal'=>'animali',
			'Orari indicativi di'=>'checkin',
			'Trasferimenti'=>'trasferimenti',
			'Offerta soggetta'=>'altro',
		);

		$arr_note_result = array(
			'note_soggiorno' => '',
			'bimbo' => '',
			'occupazione' => '',
			'animali' => '',
			'checkin' => '',
			'trasferimenti' => '',
			'altro'=> ''
		);


		$array_da_inserire = array();

		if (isset($row["note_offerta_new"])){
			if (strlen($row["note_offerta_new"])>0){
					echo "<tr>";
					echo "<td>";
					echo "<strong>NOTE OFFERTA</strong>";
					echo "</td>";
					echo "<td>";
					echo "<strong></strong>";
					echo "</td>";
					echo "</tr>";

					echo "<tr>";
					echo "<td>";
					echo $row["note_offerta_new"];
					echo "</td>";

					echo "<td>";




					$note_soggiorno="";

					//rimuovo tag html
					$row["note_offerta_new"] = str_replace ("<br>"," ",$row["note_offerta_new"]);
					$row["note_offerta_new"] = str_replace ("<br/>"," ",$row["note_offerta_new"]);
					$row["note_offerta_new"] = str_replace ("<br />"," ",$row["note_offerta_new"]);
					$row["note_offerta_new"] = strip_tags ($row["note_offerta_new"]);
					//sistemo orari da 10.00 a 10:00
					$row["note_offerta_new"] = str_replace(".0",":0",$row["note_offerta_new"]);
					//se inizia per "Note: " le tolgo
					if(stripos($row["note_offerta_new"], "NOTE: ")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("NOTE: ","",$row["note_offerta_new"],$limit);
					}
					//se inizia per "izio/Fine: " aggiungo In
					if(stripos($row["note_offerta_new"], "izio/Fine")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("izio/Fine","Inizio/Fine",$row["note_offerta_new"],$limit);
					}
					//se inizia per "izio/Fine: " aggiungo In
					if(stripos($row["note_offerta_new"], "nizio/fine")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("nizio/fine","Inizio/fine",$row["note_offerta_new"],$limit);
					}
					//se inizia per "Inizio soggiorno " aggiungo Fine
					if(stripos($row["note_offerta_new"], "Inizio soggiorno")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("Inizio soggiorno","Inizio/Fine soggiorno",$row["note_offerta_new"],$limit);
					}

					/*if($row['id_offerta'] == 4173){
						var_dump($row["note_offerta_new"]);
					}*/

					if(stripos($row["note_offerta_new"], ":")===0){

						$limit = 1;
						$row["note_offerta_new"] = substr($row["note_offerta_new"],1);
					}

					/*if($row['id_offerta'] == 4173){
						var_dump($row["note_offerta_new"]);
						die;
					}*/

					if(stripos($row["note_offerta_new"], "3008")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("3008In","In",$row["note_offerta_new"],$limit);
					}

					//se inizia per "inzio/Fine: " aggiungo In
					if(stripos($row["note_offerta_new"], "Inzio/Fine")===0){
						$limit = 1;
						$row["note_offerta_new"] = str_replace("Inzio/Fine","Inizio/Fine",$row["note_offerta_new"],$limit);
					}

					/*if($row['id_offerta'] == 9316){
						var_dump($row["note_offerta_new"]);
					}*/
					if(strpos($row["note_offerta_new"], "Inizio/fine")===0){

						$limit = 1;
						$row["note_offerta_new"] = str_replace("Inizio/fine","Inizio/Fine",$row["note_offerta_new"],$limit);
						/*if($row['id_offerta'] == 9316){
							echo $row["note_offerta_new"];die;
						}*/
					}

					$row["note_offerta_new"] = trim($row["note_offerta_new"]);









					// non processo alcuni casi particolare le offerte che hanno le note che iniziano per "Volo"
					if(in_array($row['id_offerta'],array(
						8168,
						7225,
						7223,
						7222,
						7211
					)) ||
					stripos($row["note_offerta_new"], "Volo") ===0 ||
					stripos($row["note_offerta_new"], "Partenze ogni") ===0 ||
					stripos(trim($row["note_offerta_new"]), "da domenica") ===0 ||
					stripos(trim($row["note_offerta_new"]), "da sabato") ===0 ||
					stripos(trim($row["note_offerta_new"]), "libero nei periodi") ===0
					){
						$arr_note_result['altro'] .= $row["note_offerta_new"];
					}else{
						//verifica se ci sono pezzi di stringa prima delle note. Dovrebbe esser vuoto
						if(stripos($row["note_offerta_new"], "Inizio/fine")!==0){
							$result_inizio = extractStringUntil($row["note_offerta_new"],"inizio/fine");
							if($result_inizio['extracted'] != ""){
								error_log("testo prima di inizio stringa id_offerta=".$row["id_offerta"] . " inizio/fine");
								die;
							}else{
								$result_singolare = extractStringUntil($row["note_offerta_new"],"soggiorno di");
								if($result_singolare['extracted'] != "" && $result_inizio['extracted']!==""){
									error_log("testo prima di inizio stringa id_offerta=".$row["id_offerta"] . " soggiorno di");
									die;
								}else{
									$result_plurale = extractStringUntil($row["note_offerta_new"],"soggiorni di");
									if($result_plurale['extracted'] != "" && $result_inizio['extracted']!=="" && $result_singolare['extracted']!==""){
										error_log("testo prima di inizio stringa id_offerta=".$row["id_offerta"] . " soggiorni di");
										die;
									}
								}
							}

						}


						$stop_loop = 0;
						$original = $row["note_offerta_new"];
						$trovato = true;
						while($original !="" && $trovato){

							$trovato = false;
							foreach($frasi_da_escludere as $separatore){
								//error_log(var_export($original." - ".$separatore,true));
								//estraggo stringa fino a separatore
								$result = extractStringUntilWithCheck($original,$separatore,$row["id_offerta"],$frasi_da_escludere);
								//se è null allora inizia per sepratore e faccio skip
								//error_log(var_export($result,true));
								if($result!==null && is_array($result)){
									//se trovato vedo con cosa inizia il pezzo da inserire
									if(stripos($result['extracted'],"inizio/fine")===0 ||
									stripos($result['extracted'],"soggiorno di")===0 ||
									stripos($result['extracted'],"soggiorni di")===0){
										$key = "note_soggiorno";
									}else{
										foreach($arr_frase_to_key as $inizia_per => $key){
											if(stripos($result['extracted'],$inizia_per)===0){
												break;
											}
										}
									}

									if(empty($arr_note_result[$key])){
										$arr_note_result[$key] = $result['extracted'];
										$trovato = true;
									}
								}elseif(is_string($result)){
									//se viene restituita una striga vuol dire che non sono nell'ordine corretto quindi mi
									//metto da parte il pezzo di striga fino al primo pezzo della prossima stringa
									$temp_separatore = $result;
									$result = extractStringUntilWithCheck($original,$temp_separatore,$row["id_offerta"],$frasi_da_escludere);
									//error_log(var_export($result,true));
									if($result!==null && is_array($result)){
										//se trovato vedo con cosa inizia il pezzo da inserire
										if(stripos($result['extracted'],"inizio/fine")===0 ||
										stripos($result['extracted'],"soggiorno di")===0 ||
										stripos($result['extracted'],"soggiorni di")===0){
											$key = "note_soggiorno";
										}else{
											foreach($arr_frase_to_key as $inizia_per => $key){
												if(stripos($result['extracted'],$inizia_per)===0){
													break;
												}
											}
										}


										$arr_note_result[$key] = $result['extracted'];
										$trovato = true;
										//esisto dei casi che contengono i pezzi di altre stringhe ricorsivamente
									}elseif(is_string($result)){
										//se viene restituita una striga vuol dire che non sono nell'ordine corretto quindi mi
										//metto da parte il pezzo di striga fino al primo pezzo della prossima stringa
										$temp_separatore = $result;
										$result = extractStringUntilWithCheck($original,$temp_separatore,$row["id_offerta"],$frasi_da_escludere);
										//error_log(var_export($result,true));
										if($result!==null){
											//se trovato vedo con cosa inizia il pezzo da inserire
											if(stripos($result['extracted'],"inizio/fine")===0 ||
											stripos($result['extracted'],"soggiorno di")===0 ||
											stripos($result['extracted'],"soggiorni di")===0){
												$key = "note_soggiorno";
											}else{
												foreach($arr_frase_to_key as $inizia_per => $key){
													if(stripos($result['extracted'],$inizia_per)===0){
														break;
													}
												}
											}


											$arr_note_result[$key] = $result['extracted'];
											$trovato = true;
										}
									}
								}

								if($result!==null){
									$original = $result['original'];
								}
							}

							//se inizia per uno dei valori e il result  è null allora vuol dire che un pezzo è l'ultimo
							if($trovato===false){

								//provando a rimuovere alcune frasi che creano sporco
								//error_log(var_export($result,true));
								foreach(array("Supplementi ","Il prezzo") as $finoa){
										$result_temp = extractStringUntil($original,$finoa);
										//error_log("test");
										//error_log(var_export($result_temp,true));
										if($result_temp['extracted']!==null){

											//se trovato vedo con cosa inizia il pezzo da inserire
											$key = "";
											if(stripos($result_temp['extracted'],"inizio/fine")===0 ||
											stripos($result_temp['extracted'],"soggiorno di")===0 ||
											stripos($result_temp['extracted'],"soggiorni di")===0){
												$key = "note_soggiorno";
											}else{
												foreach($arr_frase_to_key as $inizia_per => $key){
													if(stripos($result_temp['extracted'],$inizia_per)===0){
														break;
													}
												}
											}

											if(!empty($key)){

												$arr_note_result[$key] = $result_temp['extracted'];
												$original = $result_temp['original'];
											}else{
												$original = $result_temp['extracted'];
											}



											/*if($id_offerta == 9667){
												echo "<br>aaaaa<br>";
												var_dump($key);
												var_dump(stripos($result_temp['extracted'],"inizio/fine"));
												var_dump($arr_note_result);
												var_dump($result_temp);
												//var_dump($row["note_offerta_new"]);
												var_dump($original);
												die;
											}*/
											//$arr_note_result['altro'] .= (!empty($arr_note_result['altro'])?' ':'') . $result_temp['original'];
											break;
										}
								}
								//error_log($original);
								foreach($frasi_da_escludere as $separatore){
									//error_log($separatore);
									if(stripos($original,$separatore) ===0){

										if($result===null){
											$arr_note_result[$arr_frase_to_key[$separatore]] = $original;
											$original = "";
										}
									}
								}
							}

							$stop_loop++;
							//error_log($original);
							//error_log($original);
							if($stop_loop>=20){
								var_dump($original);
								die;
							}
						}

						/*if($id_offerta == 8942){
							echo "<br>zzzzz<br>";
							var_dump($arr_note_result['altro']);
							var_dump($row["note_offerta_new"]);
							var_dump($original);
							die;
						}*/

						//salvo resto in altro
						$arr_note_result['altro'] .= (!empty($arr_note_result['altro'])?' ':'') . $original;
					}



					echo "<pre>";
					var_dump($arr_note_result);
					echo "</pre>";




					if (!isset($row["note_condizioni_contrattuali"]) or strlen($row["note_condizioni_contrattuali"])==0){
							$row["note_condizioni_contrattuali"]=$row["note_offerta_new"];
					}

					echo "</td>";
					echo "</tr>";

			}
		}


		if(isset($arr_note_result['note_soggiorno'])){
			$array_da_inserire[':soggiorno'] = $arr_note_result['note_soggiorno'];
		}else{
			$array_da_inserire[':soggiorno'] = null;
		}

		if(isset($arr_note_result['bimbo'])){
			$array_da_inserire[':legacy_note_bimbo'] = $arr_note_result['bimbo'];
		}else{
			$array_da_inserire[':legacy_note_bimbo'] = null;
		}

		if(isset($arr_note_result['occupazione'])){
			$array_da_inserire[':legacy_note_occupazione'] = $arr_note_result['occupazione'];
		}else{
			$array_da_inserire[':legacy_note_occupazione'] = null;
		}

		if(isset($arr_note_result['animali'])){
			$array_da_inserire[':legacy_note_animali'] = $arr_note_result['animali'];
		}else{
			$array_da_inserire[':legacy_note_animali'] = null;
		}

		if(isset($arr_note_result['checkin'])){
			$array_da_inserire[':checkin_checkout'] = $arr_note_result['checkin'];
		}else{
			$array_da_inserire[':checkin_checkout'] = null;
		}

		if(isset($arr_note_result['trasferimenti'])){
			$array_da_inserire[':trasferimento'] = $arr_note_result['trasferimenti'];
		}else{
			$array_da_inserire[':trasferimento'] = null;
		}

		if(isset($arr_note_result['altro'])){
			$array_da_inserire[':legacy_note_altro'] = $arr_note_result['altro'];
		}else{
			$array_da_inserire[':legacy_note_altro'] = null;
		}





		$condizioni_contrattuali="";
		$penali="";
		$codice_contratto="";



		if (isset($row["note_condizioni_contrattuali"])){
			if (strlen($row["note_condizioni_contrattuali"])>0){
					echo "<tr>";
					echo "<td>";
					echo "<strong>NOTE CONDIZIONI CONTRATTUALI</strong>";
					echo "</td>";
					echo "<td>";
					echo "<strong></strong>";
					echo "</td>";


					echo "<tr>";
					echo "<td>";
					echo $row["note_condizioni_contrattuali"];
					echo "</td>";



					echo "<td>";

					$condizioni_contrattuali="";
					$penali="";
					$codice_contratto="";

					$row["note_condizioni_contrattuali"] = str_replace("<br />"," ",$row["note_condizioni_contrattuali"]);
					$row["note_condizioni_contrattuali"] = strip_tags($row["note_condizioni_contrattuali"]);

					$string2find="Penali";
					$pos = stripos($row["note_condizioni_contrattuali"],$string2find );
					if($pos!==false){
							$penali=substr($row["note_condizioni_contrattuali"],$pos);
							$string2find=".";
							$pos2 = stripos($penali,$string2find );
							if($pos2!==false){
									$penali=substr($penali,0,$pos2+strlen($string2find));
									$string2find=$penali;
									$pos = stripos($row["note_condizioni_contrattuali"],$string2find );
									$row["note_condizioni_contrattuali"]=substr($row["note_condizioni_contrattuali"],0,$pos).substr($row["note_condizioni_contrattuali"],$pos+strlen($penali));
							}
					}
					$condizioni_contrattuali=$row["note_condizioni_contrattuali"];

					if(strcmp($penali,"")!=0){
						echo "<strong>PENALI:</strong><br>".$penali."<br>";
						$array_da_inserire[':penali']= $penali;
					}else{
						$array_da_inserire[':penali']= null;
					}

					$pos=strripos($condizioni_contrattuali,".",-2);

					if($pos!==false){
							$codice_contratto=substr($condizioni_contrattuali,$pos+1);
							if(strlen($codice_contratto)<30){
									$pos=strripos($condizioni_contrattuali,$codice_contratto);
									$condizioni_contrattuali=substr($condizioni_contrattuali,0,$pos);
									$codice_contratto=str_replace(".","",$codice_contratto);
							}else{

									$codice_contratto="";
							}


					}


					if(strcmp($condizioni_contrattuali,"")!=0){
						echo "<br><strong>NOTE:</strong><br>".$condizioni_contrattuali."<br>";
						$array_da_inserire[':condizioni_contrattuali']= $condizioni_contrattuali;
					}else{
						$array_da_inserire[':condizioni_contrattuali']= null;
					}
					if(strcmp($codice_contratto,"")!=0){
						echo "<br><strong>CODICE:</strong><br>".$codice_contratto."<br>";
						$array_da_inserire[':codice_etkb']= $codice_contratto;
					}else{
						$array_da_inserire[':codice_etkb']= null;
					}



					echo "</td>";
					echo "</tr>";
			}
		}
		if(!isset($array_da_inserire[':penali'])){
			$array_da_inserire[':penali'] = null;
			$array_da_inserire[':condizioni_contrattuali'] = null;
			$array_da_inserire[':codice_etkb'] = null;
		}


		if (isset($row["servizi_in"])){
			if (strlen($row["servizi_in"])>0){
					echo "<tr>";
					echo "<td>";
					echo "<strong>SERVIZI INCLUSI</strong>";
					echo "</td>";
					echo "<td>";
					echo "<strong></strong>";
					echo "</td>";


					echo "<tr>";
					echo "<td>";
					$servizi_in=$row["servizi_in"];
					$quota_nave="";
					$orari_traghetti="";
					$testo_offerta_speciale="";
					$opzioni_trasporto="";
					$note_trasporto="";

					$servizi_in_senza_tag=strip_tags($row["servizi_in"], '<br>');
					echo $row["servizi_in"];
					echo "</td>";
					echo "<td>";

					$testo_offerta_speciale="";
					$string2find="offerta special";
					$pos = stripos($servizi_in_senza_tag,$string2find );
					if($pos!==false){
							$testo_offerta_speciale=substr($servizi_in_senza_tag,$pos);
							$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);

					}else{
							$string2find="offerte special";
							$pos = stripos($servizi_in_senza_tag,$string2find );
							if($pos!==false){
								$testo_offerta_speciale=substr($servizi_in_senza_tag,$pos);
								$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);
							}
					}
					//$servizi_in=$servizi_in_senza_tag;

					//Opzioni trasporto
					$opzioni_trasporto="";

					$string2find="sono disponibili pacchetti";
					$pos = stripos($servizi_in_senza_tag,$string2find );
					if($pos!==false){
							$opzioni_trasporto=substr($servizi_in_senza_tag,$pos);
							$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);

					}else{
							$string2find="sono disponibili soggiorni";
							$pos = stripos($servizi_in_senza_tag,$string2find );
							if($pos!==false){
								$opzioni_trasporto=substr($servizi_in_senza_tag,$pos);
								$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);
							}
					}
					$servizi_in=$servizi_in_senza_tag;
					//Opzioni trasporto End

					//Note trasporto
					$note_trasporto="";

					$string2find="L'acquisto dei pacchetti nave dovr";
					$pos = stripos($servizi_in_senza_tag,$string2find );
					if($pos!==false){
							$note_trasporto=substr($servizi_in_senza_tag,$pos);
							$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);

					}else{
							$string2find="Per evitare problematiche derivanti da cambi operativi";
							$pos = stripos($servizi_in_senza_tag,$string2find );
							if($pos!==false){
								$note_trasporto=substr($servizi_in_senza_tag,$pos);
								$servizi_in_senza_tag=substr($servizi_in_senza_tag,0,$pos);
							}
					}
					$servizi_in=$servizi_in_senza_tag;

					//Note trasporto end

					//$string2find="<strong>La quota nave include:</strong><br />";
					$string2find="La quota nave include:";
					$pos = stripos($servizi_in_senza_tag,$string2find );
					if($pos!==false){
							$servizi_in=substr($servizi_in_senza_tag,0,$pos);
							$quota_nave=substr($servizi_in_senza_tag,$pos+strlen($string2find));
							$orari_traghetti="";

							$string2find="Orari traghetti da";
							$pos2 = stripos($quota_nave,$string2find );
							if($pos2!==false){
									$orari_traghetti=substr($quota_nave,$pos2); //+strlen($string2find)
									$quota_nave=substr($quota_nave,0,$pos2);
							}else{
									$string2find="Orari (soggetti a riconferma):";
									$pos2 = stripos($quota_nave,$string2find );
									if($pos2!==false){
											$orari_traghetti=substr($quota_nave,$pos2);
											$quota_nave=substr($quota_nave,0,$pos2);
									}
							}

							$navi++;
					}else{
						$quota_nave= "";
						$string2find="Orari traghetti da";
						$pos2 = stripos($servizi_in_senza_tag,$string2find );

						if($pos2!==false){
							$servizi_in=substr($servizi_in_senza_tag,0,$pos2);
								$orari_traghetti=substr($servizi_in_senza_tag,$pos2); //+strlen($string2find)
								//$quota_nave=substr($servizi_in_senza_tag,0,$pos2);
						}else{
								$string2find="Orari (soggetti a riconferma):";
								$pos2 = stripos($quota_nave,$string2find );
								if($pos2!==false){
										$orari_traghetti=substr($quota_nave,$pos2);
										//$quota_nave=substr($quota_nave,0,$pos2);
								}
						}
					}


					$id_offerta=$row["id_offerta"];

					if(strcmp($servizi_in,"")!=0){
						echo "<strong>SERVIZI INCLUSI:</strong><br>".$servizi_in."<br>";
						if(strlen($servizi_in) >= 2000){
							error_log("lunghezza servizi: ".$id_offerta);
							//echo $servizi_in;
							//die;
						}
						$array_da_inserire[':servizi_inclusi']= $servizi_in;
					}else{
						$array_da_inserire[':servizi_inclusi']= null;
					}
					if(strcmp($quota_nave,"")!=0){
						echo "<strong>QUOTA NAVE:</strong><br>".$quota_nave."<br>";
						$array_da_inserire[':quota_nave']= $quota_nave;
					}else{
						$array_da_inserire[':quota_nave']= null;
					}
					if(strcmp($orari_traghetti,"")!=0){
						echo "<strong>TRAGHETTI:</strong><br>".$orari_traghetti."<br>";
						$array_da_inserire[':traghetti']= $orari_traghetti;
					}else{
						$array_da_inserire[':traghetti']= null;
					}
					if(strcmp($testo_offerta_speciale,"")!=0){
						echo "<strong>OFFERTA_SPECIALE:</strong><br>".$testo_offerta_speciale."<br>";
						$array_da_inserire[':servizi_offerta_speciale']= $testo_offerta_speciale;
					}else{
						$array_da_inserire[':servizi_offerta_speciale']= null;
					}
					if(strcmp($opzioni_trasporto,"")!=0){
						echo "<strong>OPZIONI TRASPORTO:</strong><br>".$opzioni_trasporto."<br>";
						$array_da_inserire[':opzioni_trasporto']= $opzioni_trasporto;
					}else{
						$array_da_inserire[':opzioni_trasporto']= null;
					}
					if(strcmp($note_trasporto,"")!=0){
						echo "<strong>NOTE TRASPORTO:</strong><br>".$note_trasporto."<br>";
						$array_da_inserire[':note_trasporto']= $note_trasporto;
					}else{
						$array_da_inserire[':note_trasporto']= null;
					}



					$bind_param=array(":servizi_in_new"=>$servizi_in,
													 ":test_quota_nave"=>$quota_nave,
													 ":orari_traghetti"=>$orari_traghetti,
													 ":id_offerta"=>$id_offerta
													);
					$type_param=array(":servizi_in_new"=>PDO::PARAM_STR,
													 ":test_quota_nave"=>PDO::PARAM_STR,
													 ":orari_traghetti"=>PDO::PARAM_STR,
													 ":id_offerta"=>PDO::PARAM_INT
													);

					$query_update = "UPDATE offerte SET servizi_inclusi=:servizi_in_new,descrizione_trasporto=:test_quota_nave,orari_trasporto=:orari_traghetti WHERE id_offerta=:id_offerta";
					//ExecuteParamQuery($query_update,$bind_param,$type_param);

					$conta_servizi_in++;
					echo "</td>";
					echo "</tr>";
			}
		}

		if(!isset($array_da_inserire[':servizi_inclusi'])){
			$array_da_inserire[':servizi_inclusi'] = null;
			$array_da_inserire[':quota_nave'] = null;
			$array_da_inserire[':traghetti'] = null;
			$array_da_inserire[':servizi_offerta_speciale'] = null;
			$array_da_inserire[':opzioni_trasporto'] = null;
			$array_da_inserire[':note_trasporto'] = null;
		}

		$sistemazione= "";
		$occupazione= "";
		$su_richiesta= "";
		if (isset($row["testo_sistemazione"])){
			if (strlen($row["testo_sistemazione"])>0){

					echo "<tr>";
					echo "<td>";
					echo "<strong>SISTEMAZIONE</strong>";
					echo "</td>";
					echo "<td>";
					echo "</td>";


					echo "<tr>";
					echo "<td>";
					echo $row["testo_sistemazione"];
					echo "</td>";
					echo "<td>";


					$row["testo_sistemazione"]=html_entity_decode(strip_tags($row["testo_sistemazione"], '<br>'));

					$conta++;
					$string2find="Occupazione:";
					$pos = stripos($row["testo_sistemazione"],$string2find );

					if($pos!==false){
						$id_offerta=$row["id_offerta"];


						$sistemazione=substr($row["testo_sistemazione"],0,$pos);
						$occupazione=substr($row["testo_sistemazione"],$pos+strlen($string2find));


						$string2find="su richiesta quotazioni";

						$su_richiesta="";
						$pos2 = stripos($occupazione,$string2find);
						if($pos2!==false){
								$su_richiesta=substr($occupazione,$pos2);
								$occupazione=substr($occupazione,0,$pos2);
						}


						$lista_occupazioni=explode(";", $occupazione);
						$occupazione="";
						foreach ($lista_occupazioni as $single_occupazione) {
								$occupazione.="- ".$single_occupazione."<br>";
						}
						$occupazione=rtrim($occupazione, ".");
					}

					if(strcmp($sistemazione,"")!=0){
						echo "<strong>SISTEMAZIONE:</strong><br>".$sistemazione."<br>";
						$array_da_inserire[':sistemazione']= $sistemazione;
					}else{
						$array_da_inserire[':sistemazione']= null;
					}
					if(strcmp($occupazione,"")!=0){
						echo "<strong>OCCUPAZIONE:</strong><br>".$occupazione."<br>";
						$array_da_inserire[':occupazione']= $occupazione;
					}else{
						$array_da_inserire[':occupazione']= null;
					}
					if(strcmp($su_richiesta,"")!=0){
						echo "<strong>SU RICHIESTA:</strong><br>".$su_richiesta."<br>";
						$array_da_inserire[':su_richiesta']= $su_richiesta;
					}else{
						$array_da_inserire[':su_richiesta']= null;
					}

					if(empty($array_da_inserire[':sistemazione']) &&
						 empty($array_da_inserire[':occupazione']) &&
						 empty($array_da_inserire[':su_richiesta'])){
						$array_da_inserire[':sistemazione'] = $row["testo_sistemazione"];
					}

/*
					$bind_param=array(":sistemazione"=>$sistemazione,
														 ":occupazione"=>$occupazione,
														 ":su_richiesta"=>$su_richiesta,
														 ":id_offerta"=>$id_offerta
														);
					$type_param=array(":sistemazione"=>PDO::PARAM_STR,
														 ":occupazione"=>PDO::PARAM_STR,
														 ":su_richiesta"=>PDO::PARAM_STR,
														 ":id_offerta"=>PDO::PARAM_INT
														);

					$query_update = "UPDATE offerte SET sistemazione=:sistemazione,occupazione=:occupazione,su_richiesta=:su_richiesta WHERE id_offerta=:id_offerta";*/
					//ExecuteParamQuery($query_update,$bind_param,$type_param);
					echo "</td>";
					echo "</tr>";
			}
		}

		if(!isset($array_da_inserire[':sistemazione'])){
			$array_da_inserire[':sistemazione'] = null;
			$array_da_inserire[':occupazione'] = null;
			$array_da_inserire[':su_richiesta'] = null;
		}




		if(!empty($array_da_inserire)){

			$array_da_inserire[':id_offerta'] = $id_offerta;
			$type_param=array(":soggiorno"=>PDO::PARAM_STR,
												 ":checkin_checkout"=>PDO::PARAM_STR,
												 ":trasferimento"=>PDO::PARAM_STR,
												 ":penali"=>PDO::PARAM_STR,
												 ":condizioni_contrattuali"=>PDO::PARAM_STR,
												 ":codice_etkb"=>PDO::PARAM_STR,
												 ":servizi_inclusi"=>PDO::PARAM_STR,
												 ":quota_nave"=>PDO::PARAM_STR,
												 ":traghetti"=>PDO::PARAM_STR,
												 ":servizi_offerta_speciale"=>PDO::PARAM_STR,
												 ":opzioni_trasporto"=>PDO::PARAM_STR,
												 ":note_trasporto"=>PDO::PARAM_STR,
												 ":sistemazione"=>PDO::PARAM_STR,
												 ":occupazione"=>PDO::PARAM_STR,
												 ":su_richiesta"=>PDO::PARAM_STR,

												 ":legacy_note_bimbo"=>PDO::PARAM_STR,
												 ":legacy_note_occupazione"=>PDO::PARAM_STR,
												 ":legacy_note_animali"=>PDO::PARAM_STR,
												 ":legacy_note_altro"=>PDO::PARAM_STR,

												 ":id_offerta"=>PDO::PARAM_INT
												);

			$query_update = "UPDATE offerte SET
			soggiorno=:soggiorno,
			checkin_checkout=:checkin_checkout,
			trasferimento=:trasferimento,

			penali=:penali,
			condizioni_contrattuali=:condizioni_contrattuali,
			codice_etkb=:codice_etkb,

			servizi_inclusi=:servizi_inclusi,
			quota_nave=:quota_nave,
			traghetti=:traghetti,
			servizi_offerta_speciale=:servizi_offerta_speciale,
			opzioni_trasporto=:opzioni_trasporto,
			note_trasporto=:note_trasporto,

			sistemazione=:sistemazione,
			occupazione=:occupazione,
			su_richiesta=:su_richiesta,

			legacy_note_bimbo=:legacy_note_bimbo,
			legacy_note_occupazione=:legacy_note_occupazione,
			legacy_note_animali=:legacy_note_animali,
			legacy_note_altro=:legacy_note_altro

			WHERE id_offerta=:id_offerta";
			//var_dump($query_update);
			ExecuteParamQuery($query_update,$array_da_inserire,$type_param);
		}
}

echo "</tbody>";
echo "</table>";
