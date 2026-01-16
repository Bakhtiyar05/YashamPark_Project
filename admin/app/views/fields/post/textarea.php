<?php

if(!defined("check")){exit;}

echo "
<div class='form-group menu-group menu-fields solid_border'>
    <label class='col-md-3 control-label post-control-label'>" . $this->field_text."</label>
    <div class='col-md-9'>
        ";

$value=($_GET['act']=="edit" && !empty($this->field_value)) ? $this->field_value : "";
//$value=($this->field_json) ? json_decode($value[0]->value, true): $value[0]->value;
$value=$value[0]->value ?? '';
echo "
        <textarea name='textarea[".$this->field_key."]' class='form-control textarea textarea_".$this->field_key." ".$this->field_custom_class."'>$value</textarea>
    </div>
</div>
";
?>
