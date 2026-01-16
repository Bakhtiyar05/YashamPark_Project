<?php

if(!defined("check")){exit;}

echo "
    <input type='hidden' name='type' id='type' value='".TYPE."' />
    <!-- NESTABLE -->
    <div class='col-md-6'>
        <div class='panel panel-default'>
            <div class='panel-body'>
                <h3>".$this->menu_opt['positions'][$_GET['type']]." ".strtolower($this->menu_opt['name']['all'])." </h3>
                <div class='dd' id='menu_nestable'>
                    <ol class='dd-list'>
                        ".$this->data['menu_nestable']."
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- nestable -->

</div><!-- row -->
";