<?php

if(!defined("check")){exit;}


$multiple=(isset($this->multiple) && $this->multiple==false) ? '' : 'multiple';
$multiple_txt=($multiple=='multiple') ? 'Fayılları əlavə et' : 'Fayl əlavə et';

echo "
<div class='form-group menu-group menu-fields solid_border '>
    <label class='col-md-3 control-label post-control-label'>". $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' id='post_type_".$this->field_key."' value='".TYPE."' />
        <input type='hidden' id='post_key_".$this->field_key."' name='files_keys[]' value='".$this->field_key."' />

        <a class='file-input-wrapper btn btn-success  fileinput'>
            <span><i class='fa fa-upload'></i> ".$multiple_txt."</span>
            <input type='file' class='fileinput gallery_btns file_btns' name='files[]' ".$multiple."  data-key='".$this->field_key."' />
        </a>
            ";

echo "<div class='files gallery' id='files_links_".$this->field_key."' data-key='".$this->field_key."'>";

if($_GET['act']=="edit" && count($this->field_value)){
    $json=json_decode($this->field_value[0]->value, true);

    if(!empty($json)){
        foreach($json as $k => $v){


            $k=uniqid();
            echo "
                <div class='gallery-item  hidden_files_$k' >
                    <input type='hidden' name='file_".$this->field_key."[]' value='$v' class='hidden_file_$k'/>

                    <a class='fancybox' rel='gallery_".$this->field_key."' href='".BASE_URL."/".$v."' target='_blank' >
                        <div class='image hidden_gallery_$k'>
                            <img src='".BASE_URL."/public/css/img/file_icon.png' />

                            <ul class='gallery-item-controls'>
                                <li><span class='gallery-item-remove file_remove' data-num='$k'><i class='fa fa-times'></i></span></li>
                            </ul>
                        </div>
                    </a>
                </div>
            ";
        }
    }
}

echo "</div>";

echo "
    </div>
</div>
";
?>
