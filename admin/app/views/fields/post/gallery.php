<?php

if(!defined("check")){exit;}

echo "
    <link rel='stylesheet' href='".PUBLIC_URL."/css/fancybox/jquery.fancybox.css' />
    <script src='".PUBLIC_URL."/js/jquery.fancybox.js'></script>    
    <script>
        $(document).ready(function() {
            $(\".fancybox\").fancybox({
                openEffect	: 'none',
                closeEffect	: 'none',
                autoSize: true,
                autoResize: true,
                aspectRatio: true,
                maxWidth: 900
            });
        });
    </script>
";

$multiple=(isset($this->multiple) && $this->multiple==false) ? '' : 'multiple';
$multiple_txt=($multiple=='multiple') ? $this->langs['add_pics'] : $this->langs['add_pic'] ?? 'Add images';

echo "
<div class='form-group menu-group menu-fields solid_border'>
    <label class='col-md-3 control-label post-control-label'>". $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' id='post_type_".$this->field_key."' value='".$_GET['type']."' />
        <input type='hidden' id='post_key_".$this->field_key."' name='gallery_keys[]' value='".$this->field_key."' />

        <a class='file-input-wrapper btn btn-success  fileinput'>
            <span><i class='fa fa-upload'></i> ".$multiple_txt."</span>
            <input type='file' class='fileinput gallery_btns' name='gallery[]' multiple accept='image/*' data-key='".$this->field_key."' />
        </a>
            ";

           echo "<div class='gallery' id='links_".$this->field_key."' data-key='".$this->field_key."'>";

           if($_GET['act']=="edit" && count($this->field_value)){
               $json=json_decode($this->field_value[0]->value, true);

               if(!empty($json)){
                   foreach($json as $k => $v){


                       $k=uniqid();
                       echo "
                    <div class='gallery-item hidden_gallery_$k' >
                        <input type='hidden' name='gallery_img_".$this->field_key."[]' value='$v' class='hidden_gallery_$k'/>

                        <a class='fancybox' rel='gallery_".$this->field_key."' href='".SITE_URL."/".$v."' >
                            <div class='image hidden_gallery_$k'>
                                <img src='".SITE_URL."/".$v."' />
    
                                <ul class='gallery-item-controls'>
                                    <li><span class='gallery-item-remove gallery_remove' data-num='$k'><i class='fa fa-times'></i></span></li>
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
