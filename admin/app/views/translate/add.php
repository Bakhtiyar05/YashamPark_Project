<?php

if(!defined("check")){exit;}

//if(!DEVELOPER_MODE){header('location: '.BASE_URL); exit;}

$data=json_decode($this->data['settings']->options, true);

echo "
<div class='row'>
    <form id='validate' role='form' class='form-horizontal' autocomplete='off' method='post' action='".BASE_URL."/?cont=translate&act=add' >
        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
        <input type='hidden' name='user_edit' id='user_edit' value='false' />
        <input type='hidden' name='user_id' id='user_id' value='false' />

        <div class='col-md-8 pull-left'>
            <div class='col-md-12'>
             <div class='panel panel-default'>
                 <div class='panel-heading widget-header'>
                     <h3 class='panel-title'><i class='fa fa-".$data['icon']."'></i> <q>".$data['name']['single']."</q> ".$this->langs['add_lower']."</h3>
                 </div>
                <div class='panel-body posts'>
                    ";

                    if(isset($_GET['success'])){
                        echo "
                        <div class='alert alert-success' role='alert'>
                            <button type='button' class='close' data-dismiss='alert'><span aria-hidden='true'>&times;</span><span class='sr-only'>Close</span></button>
                            ".$this->langs['success_opt']."
                        </div>
                        ";
                    }


                    $validate_class = true;
                    foreach ($this->langList() as $k => $v) {

                        echo "
                            <div class='form-group menu-group'>
                                <label class='col-md-3 control-label post-control-label'>" . $v->title . "
                                    <small class='help-block'>" . $v->title . " " . $this->langs['deyer'] . "</small>
                                </label>
                                <div class='col-md-9'>
                                    <textarea  name='value[" . $v->id . "]' class='";
                        if ($validate_class) {echo "validate[required] ";}

                        if ($validate_class){ echo " make_key "; }

                        echo " form-control resize_y' ></textarea>
                            </div>
                        </div>
                        ";
                        $validate_class = false;
                    }

                    echo "
                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['key1'] . "
                            <small class='help-block'>" . $this->langs['key2'] . "</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' name='key' autocomplete='off' id='tr_key' class='validate[required] form-control'/>
                        </div>
                    </div>
                </div>

             </div>
        </div><!-- md 8 -->
    </div>
        ";




        echo "
<div class='col-md-4 pull-right'>
        <!-- elave et -->
        <div class='col-md-12'>
            <div class='panel panel-default'>
                <div class='panel-heading widget-header'>
                     <h3 class='panel-title'><i class='fa fa-plus'></i> ".$this->langs['add_upper']."</h3>
                 </div>
                <div class='panel-body posts'>

                    <div class='form-group menu-group post-add-right-group'>
                        <label class='col-md-3 control-label post-control-label'>".$this->langs['menu_status']."
                            <small class='help-block'>".$this->langs['active_or_passive']."</small>
                        </label>
                        <div class='col-md-9'>
                           <input type='checkbox' class='status'  name='status' checked='' value='1'>
                        </div>
                    </div>

                    <div class='form-group menu-group post-add-right-group'>
                        <div class='col-md-12'>
                            <div class='btn-group pull-center'>
                                <button class='btn btn-success' style='width:150px; margin-left:50px;' name='insert' type='submit'>".$this->langs['menu_send']."</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
</div><!-- md 4 -->
    </form>
</div><!-- row -->
";

