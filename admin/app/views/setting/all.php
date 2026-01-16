<?php

if(!defined("check")){exit;}

echo "
<div class='row'>

    <div class='col-md-4'>
         <div class='panel panel-default'>
             <div class='panel-heading widget-header'>
                 <h3 class='panel-title'><i class='fa fa-globe'></i> ".$this->langs['choose_language']."</h3>
             </div>

            <div class='panel-body posts'>
                ";
                if(isset($_GET['lang_success'])){
                    echo "
                    <div class='alert alert-success' role='alert'>
                        <button type='button' class='close' data-dismiss='alert'><span aria-hidden='true'>&times;</span><span class='sr-only'>Close</span></button>
                        ".$this->langs['success_opt']."
                    </div>
                    ";
                }
                echo "
                <form id='validate' role='form' autocomplete='off' class='form-horizontal' method='post' action='".BASE_URL."/?cont=setting&act=all'>
                    <input type='hidden' name='lang_token' value='".$this->validate->createToken()."' />
                    <div class='form-group'>
                        <div class='col-md-12'>
                            <select class='form-control selectpicker' name='system_language'>
                                ";
                                foreach($this->data['system_languages'] as $k => $v){
                                    $selected=($v->cms_default==1) ? " selected " : "";
                                    echo "<option value='".$v->id."' $selected>".$v->title."</option>";
                                }
                                echo "
                            </select>
                        </div>
                    </div>

                    <div class='form-group'>
                        <div class='col-md-12'>
                            <div class='btn-group pull-right'>
                                <button class='btn btn-success' style='width:150px;' name='update_system_lang' type='submit'>".$this->langs['send']."</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div><!-- lang body -->

         </div>
    </div><!-- lang col md -->

</div> <!-- row -->";

?>