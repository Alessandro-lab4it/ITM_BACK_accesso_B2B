
<?php //Calcola indirizzo 


if(isset($_REQUEST['lat']) && isset($_REQUEST['lng'])) {
    
    $lat=$_REQUEST['lat'];
    $lng=$_REQUEST['lng'];
}else{
    echo "NESSUNA COORDINATA SPECIFICATA";
    die;
}


?>
<!DOCTYPE html>
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<!--
<script type="text/javascript"
    src="http://maps.googleapis.com/maps/api/js?sensor=false">
</script>
-->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC6_FuEorjpbBYwHusl_yYTYLkEAeRksu4"></script>

<style type="text/css">
  html { height: 100% }
  body { height: 100%; margin: 0; padding: 0 }
  #map_canvas { height: 100% }
</style>

<script type="text/javascript">
var geocoder;
  var map;
  var marker = new google.maps.Marker();
  function initialize() {
    geocoder = new google.maps.Geocoder();    
    cordinateLatLng(<?php echo $lat;?>,<?php echo $lng;?>);
  }

  function cordinateLatLng(lat,lng){
	
		
		geocoder.geocode( { 'latLng': new google.maps.LatLng(lat, lng)}, function(results, status) {
            console.log(status);
            console.log(results);
     	 	if (status == google.maps.GeocoderStatus.OK) {
                console.log(results[1].formatted_address);    
                document.getElementById("id_res").innerHTML = results[1].formatted_address;            
                return results[1].formatted_address;				
		 	}
		});
	
  }

  

</script>
<script>
if (window.addEventListener) {
  window.addEventListener('load', initialize, false);
} else {
  window.attachEvent('onload', initialize);
}
</script>



<html>
<body>

<div id="id_res"></div>


</body>
</html>