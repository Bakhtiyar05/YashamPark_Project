<?php

if(!defined("check")){exit;}

if($_GET['act']=="edit" && !empty($this->field_value)){
    $value=$this->field_value;
    $value=json_decode($value[0]->value);
};


//echo var_dump($value);


//$value=$value[0]->value;

echo "
<!--Custom your google API-->
<script src='https://maps.googleapis.com/maps/api/js?key=AIzaSyBOJg6mPvqcGfmllAbFqCo7LP8dRTob1eE&sensor=false&language=az'></script>

<script type='text/javascript'>
    function initialize_".$this->field_key."() {

    var latitude = "; echo (ACT=="edit" && !empty($this->field_value)) ? $value->lat : '40.407229501974165'; echo ",
        longitude = "; echo (ACT=="edit" && !empty($this->field_value)) ? $value->lon : '49.85458283515618'; echo ",
        zoom_val="; echo (ACT=="edit" && !empty($this->field_value)) ? $value->zoom : 11; echo ",
        LatLng = new google.maps.LatLng(latitude, longitude),
        lat_input=$('#lat_".$this->field_key."'),
        lon_input=$('#lon_".$this->field_key."'),
        zoom_input=$('#zoom_".$this->field_key."');
        
        lat_input.val(latitude);
        lon_input.val(longitude);
        zoom_input.val(zoom_val);

    var mapOptions = {
        zoom: zoom_val,
        center: LatLng,
        disableDefaultUI: true,
        zoomControl: true,
        scrollwheel: false,
        scaleControl: true,
        mapTypeId: google.maps.MapTypeId.ROADMAP,       
    };

    var map = new google.maps.Map(document.getElementById('map_".$this->field_key."'),mapOptions);

    var marker = new google.maps.Marker({
        position: LatLng,
        map: map,
        draggable: true
    });

    google.maps.event.addListener(marker, 'dragend', function(marker){
        var latLng = marker.latLng;
        
        lat_input.val(latLng.lat());
        lon_input.val(latLng.lng());

    });
    
    google.maps.event.addListener(map, 'click', function(event) {
        var lat=event.latLng.lat(),
            long=event.latLng.lng();
            
        lat_input.val(lat);
        lon_input.val(long);

        marker.setPosition(new google.maps.LatLng(lat, long));
    });
    
    google.maps.event.addListener(map, 'zoom_changed', function() {
        zoom_input.val(map.getZoom());
    });

}
google.maps.event.addDomListener(window, 'load', initialize_".$this->field_key.");

</script>



";

echo "
<div class='form-group menu-group menu-fields solid_border'>
    <div class='col-md-3 pull-left'>
        <label class=' control-label post-control-label'>" . $this->field_text."</label>
        
        <div class='form-group menu-group post-add-right-group solid_border'>
            <label class='col-md-5 control-label post-control-label'>".$this->langs['menu_status']."
                <small class='help-block'>".$this->langs['active_or_passive']."</small>
            </label>
            <div class='col-md-7'>
                ";

            $checked=( (ACT=="edit" && !empty($this->field_value) && $value->status)) ? 'checked' : '';

            echo "
               <input type='checkbox' class='status'  name='map_status[".$this->field_key."]' $checked value='1'>
            </div>
        </div>
        
        <div class='form-group menu-group post-add-right-group solid_border'>
            <label class='col-md-3 control-label post-control-label'>Latitude</label>
            <div class='col-md-9'>
                <input type='text' value='' autocomplete='off' name='lat[".$this->field_key."]' id='lat_".$this->field_key."'  class='form-control lat[".$this->field_key."]'/>
            </div>
        </div>
        
        <div class='form-group menu-group post-add-right-group solid_border'>
            <label class='col-md-3 control-label post-control-label'>Longitude</label>
            <div class='col-md-9'>
                <input type='text' value='' autocomplete='off' name='lon[".$this->field_key."]' id='lon_".$this->field_key."'  class='form-control lon[".$this->field_key."]'/>
            </div>
        </div>
        
        <div class='form-group menu-group post-add-right-group solid_border'>
            <label class='col-md-3 control-label post-control-label'>Zoom</label>
            <div class='col-md-9'>
                <input type='text' value='' autocomplete='off' name='zoom[".$this->field_key."]' id='zoom_".$this->field_key."'  class='form-control zoom[".$this->field_key."]'/>
            </div>
        </div>
        
    </div>
                    
    <div class='col-md-9 pull-right'>
        ";


        echo "
        <div class='map form-control' id='map_".$this->field_key."' ></div>
    </div>
</div>
";
?>