<?php

if(!defined('check')){exit;}

echo "
<div class='form-group menu-group menu-fields solid_border text_input_box_".$this->field_key."'>
    <label class='col-md-3 control-label post-control-label'>". $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' name='multiples[]' value='".$this->field_key."' />
        
<div class='form-group clone_multiple_" . $this->field_key . " prices'>
            <div class='col-xs-2 pull-right'>
                <button type='button' class='btn btn-default addButton' id='clone_price_" . $this->field_key . "' data-key='" . $this->field_key . "' ><i class='fa fa-plus'></i></button>
            </div> 
        ";

echo "<div class='row'>";
foreach ($this->langList() as $k => $v) {
    echo "<div class='col-xs-10'>
                <input type='text' class='form-control' name='multiple[" . $this->field_key . "][".$v->id."][]' placeholder='" . $this->field_text . " ".$v->title."' autocomplete='off' />
            </div>
    ";
}

echo "</div>";
echo "</div>";



if($_GET['act']=="edit" && count($this->field_value)){

        if(!empty((array)$this->field_value)){
            foreach ($this->field_value as $k => $v){

                $json=json_decode($v->value);

               foreach ($json as $c => $d){
                   echo "
                        <div class='form-group copy_".$this->field_key."_$k  prices'>
                            <div class='col-xs-2 pull-right'>
                                <button type='button' class='btn btn-default removeButton' id='copy_".$this->field_key."_$k' data-key='".$this->field_key."' ><i class='fa fa-minus'></i></button>
                            </div>
                        ";
                    echo "<div class='row'>";
                   foreach ($this->langList() as $l_k => $l_v){
                       $value=(isset($d->{$l_v->id}[$k])) ? $d->{$l_v->id}[$k] : '';


                       echo "
                            
                            <div class='col-xs-10'>
                                <input type='text' class='form-control' name='multiple[".$this->field_key."][".$l_v->id."][]' value='".$value."' placeholder='". $this->field_text."' autocomplete='off' />
                            </div>
                       ";
                   }

                   echo "  
                            </div> 
                        </div>
                        ";
               }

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
        $('.addButton').on('click', function () {

            var bu=$(this),
                id=bu.attr('id'),
                key=bu.data('key'),
                main=bu.parent().parent(),
                cloned=main.clone();

            count++;

            cloned.find('.addButton').removeClass('addButton').addClass('removeButton').attr('id', 'copy_'+key+'_'+count).find('.fa').removeClass('fa-plus').addClass('fa-minus');
            cloned.find('input').val('');



            cloned.removeClass(id).addClass('copy_'+key+'_'+count).insertAfter('.prices:last');


            $('.removeButton').on('click', function () {
                var bu=$(this),
                    id=bu.attr('id'),
                    key=bu.data('key'),
                    main=bu.parent().parent();

                main.remove();
            })
        });


        $('.removeButton').on('click', function () {
            var bu=$(this),
                id=bu.attr('id'),
                key=bu.data('key'),
                main=bu.parent().parent();

            main.remove();
        })
    });
</script>
