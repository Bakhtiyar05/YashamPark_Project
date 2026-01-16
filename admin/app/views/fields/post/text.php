<?php

if(!defined("check")){exit;}

echo "
<div class='form-group menu-group menu-fields solid_border text_input_box_".$this->field_key."'>
    <label class='col-md-3 control-label post-control-label'>" . $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' name='json[".$this->field_key."]' value='".$this->field_json."' />
        ";

$value=($_GET['act']=="edit" && !empty($this->field_value)) ? $this->field_value : "";
//$value=($this->field_json) ? json_decode($value[0]->value, true): $value[0]->value;
$value=$value[0]->value ?? '';
echo "
        <input type='text' name='text[".$this->field_key."]' autocomplete='off' value='".$value."' class='form-control text_input_".$this->field_key." ".$this->field_custom_class."'/>
    </div>
</div>
";
?>
