<?php

if(!defined("check")){exit;}

echo "
    <input type='hidden' name='type' id='type' value='".TYPE."' />
    <!-- NESTABLE -->
    <div class='col-md-6'>
        <div class='panel panel-default'>
            <div class='panel-body'>
                <h3>".$this->langs['categories']." </h3>
                <div class='dd' id='nestable'>
                    <ol class='dd-list'>
                        ".$this->data['cats_nestable']."
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- nestable -->

</div><!-- row -->
";