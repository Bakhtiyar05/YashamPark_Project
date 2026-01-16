<?php

if(!defined('check')){exit;}

echo "
<div class='form-group menu-group menu-fields solid_border text_input_box_".$this->field_key."'>
    <label class='col-md-3 control-label post-control-label'>". $this->field_text."</label>
    <div class='col-md-9'>
        <input type='hidden' name='price[]' value='".$this->field_key."' />
        ";

$value=($_GET['act']=='edit' && !empty($this->field_value)) ? $this->field_value : '';
//$value=($this->field_json) ? json_decode($value[0]->value, true): $value[0]->value;
$value=$value[0]->value ?? '';
echo "
<div class='form-group clone_price_".$this->field_key." prices'>
    <div class='col-xs-3'>
        <input type='text' class='form-control' name='sahe[".$this->field_key."][]' placeholder='Sahə' autocomplete='off' />
    </div> 
    <div class='col-xs-3'>
        <input type='text' class='form-control' name='ayliq[".$this->field_key."][]' placeholder='Aylıq qiymət' autocomplete='off' />
    </div>
    <div class='col-xs-3'>
        <input type='text' class='form-control' name='illik[".$this->field_key."][]' placeholder='İllik qiymət' autocomplete='off' />
    </div>
    <div class='col-xs-3 pull-right'>
        <button type='button' class='btn btn-default addButton' id='clone_price_".$this->field_key."' data-key='".$this->field_key."' ><i class='fa fa-plus'></i></button>
    </div> 
</div>

";

if($_GET['act']=="edit" && count($this->field_value)){
    $json=json_decode($this->field_value[0]->value, true);

    /*echo '<pre>';
    print_r($json);*/

    if(!empty((array)$json)){
        foreach ($json as $k => $v){

        echo "
            <div class='form-group copy_".$this->field_key."_$k  prices'>
                <div class='col-xs-3'>
                    <input type='text' class='form-control' name='sahe[".$this->field_key."][]' value='".$v['sahe']."' placeholder='Sahə' autocomplete='off' />
                </div>
                <div class='col-xs-3'>
                    <input type='text' class='form-control' name='ayliq[".$this->field_key."][]' value='".$v['ayliq']."' placeholder='Aylıq qiymət' autocomplete='off' />
                </div>
                <div class='col-xs-3'>
                    <input type='text' class='form-control' name='illik[".$this->field_key."][]' value='".$v['illik']."' placeholder='İllik qiymət' autocomplete='off' />
                </div>
                <div class='col-xs-3 pull-right'>
                    <button type='button' class='btn btn-default removeButton' id='copy_".$this->field_key."_$k' data-key='".$this->field_key."' ><i class='fa fa-minus'></i></button>
                </div> 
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

            //remove
            $('.removeButton').on('click', function () {
                var bu=$(this),
                    id=bu.attr('id'),
                    key=bu.data('key'),
                    main=bu.parent().parent();

                main.remove();
            })
        });

        //remove
        $('.removeButton').on('click', function () {
            var bu=$(this),
                id=bu.attr('id'),
                key=bu.data('key'),
                main=bu.parent().parent();

            main.remove();
        })
    });
</script>
