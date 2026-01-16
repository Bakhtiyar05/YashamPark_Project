<?php

if(!defined('check')){exit;}

/*print_r($this->langList());*/

echo "
<div class='form-group menu-group menu-fields solid_border text_input_box_".$this->field_key."'>
    <label class='col-md-3 control-label post-control-label'>". $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' name='spec[]' value='".$this->field_key."' />
        ";

$value=($_GET['act']=='edit' && !empty($this->field_value)) ? $this->field_value : '';
//$value=($this->field_json) ? json_decode($value[0]->value, true): $value[0]->value;
$value=$value[0]->value ?? '';
echo "
<div class='form-group clone_spec_".$this->field_key." specs'>
    <div class='col-xs-2 pull-right'>
        <button type='button' class='btn btn-default addButton2' id='clone_spec_".$this->field_key."' data-key='".$this->field_key."' ><i class='fa fa-plus'></i></button>
    </div>
    
    ";

foreach ($this->langList() as $k => $v){
    echo "
        <div class='col-xs-5'>
            <input type='text' class='form-control' name='specs[".$this->field_key."][".$v->id."][key][]' placeholder='".$v->title." key' autocomplete='off' />
        </div>
         
        <div class='col-xs-5'>
            <textarea class='form-control' name='specs[".$this->field_key."][".$v->id."][value][]' placeholder='".$v->title." value' autocomplete='off' ></textarea>
            <br/>
        </div>
    ";
}

echo "
</div>

";

if($_GET['act']=="edit" && count($this->field_value)){
    $json=json_decode($this->field_value[0]->value, true);


    if(!empty((array)$json)){
        foreach ($json as $k => $v){

            echo "
            <div class='form-group copy_".$this->field_key."_$k  specs'>
                
                <div class='col-xs-2 pull-right'>
                    <button type='button' class='btn btn-default removeButton2' id='copy_".$this->field_key."_$k' data-key='".$this->field_key."' ><i class='fa fa-minus'></i></button>
                </div> 
                ";
            foreach ($this->langList() as $l_k => $l_v){
                $key_v=(isset($v[$l_v->id]['key'])) ? $v[$l_v->id]['key'] : '';
                $value_v=(isset($v[$l_v->id]['value'])) ? $v[$l_v->id]['value'] : '';

                echo "
                    <div class='col-xs-5'>
                        <input type='text' class='form-control' value='".$key_v."' name='specs[".$this->field_key."][".$l_v->id."][key][]' placeholder='".$l_v->title." key' autocomplete='off' />
                    </div>
                     
                    <div class='col-xs-5'>
                        <textarea class='form-control'  name='specs[".$this->field_key."][".$l_v->id."][value][]' placeholder='".$l_v->title." value' autocomplete='off' >".$value_v."</textarea>
                        <br/>
                    </div>
                ";
            }
            echo "
            </div>
            ";

        }
    }
}

echo "
</div>
</div>
";
?>

<script>
    var count=0;
    $(document).ready(function() {
        function delSpec(){
            $('.removeButton2').on('click', function () {
                var bu=$(this),
                    id=bu.attr('id'),
                    key=bu.data('key'),
                    main=bu.parents('.specs');

                main.remove();
            })
        }

        $('.addButton2').on('click', function (e) {

            if (!e.handle){
                e.handle=true;

                var bu=$(this),
                    id=bu.attr('id'),
                    key=bu.data('key'),
                    main=bu.parents('.specs'),
                    cloned=main.clone(),
                    col_9=bu.parents('.col-md-9');

                count++;

                cloned.find('.addButton2').removeClass('addButton2').addClass('removeButton2').attr('id', 'copy_'+key+'_'+count).find('.fa').removeClass('fa-plus').addClass('fa-minus');
                cloned.find('input').val('');
                cloned.find('textarea').val('');



                cloned.removeClass(id).addClass('copy_'+key+'_'+count).insertAfter(col_9.find('.specs:last'));

                delSpec();
            }




        });


        delSpec();
    });
</script>
