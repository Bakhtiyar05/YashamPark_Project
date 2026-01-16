<?php

if(!defined("check")){exit;}

$data=json_decode($this->data['settings']->options, true);

echo "
<div class='row'>
    <form id='validate' role='form' class='form-horizontal' autocomplete='off' method='post' action='".BASE_URL."/?cont=user&act=add' >
        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
        <input type='hidden' name='user_edit' id='user_edit' value='false' />
        <input type='hidden' name='user_id' id='user_id' value='false' />
        <div class='col-md-8'>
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

                    echo "
                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['usr_name'] . "
                            <small class='help-block'>" . $this->langs['user_name_small'] . "</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' autocomplete='off' name='name'  class='validate[required] form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['usr_lname'] . "
                            <small class='help-block'>" . $this->langs['usr_lname_small'] . "</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' autocomplete='off' name='surname'  class='validate[required] form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['usr_mail'] . "
                            <small class='help-block'>" . $this->langs['usr_mail_small'] . "</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' autocomplete='off' name='email'  class='validate[required,custom[email]] form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['usr_usrname'] . "
                            <small class='help-block'>" . $this->langs['usr_usrname_small'] . "</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' autocomplete='off' name='username' id='username'  class='validate[required] form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['usr_pass'] . "
                            <small class='help-block'>" . $this->langs['usr_pass_small'] ." (".$this->langs['usr_pass_length'].")</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='password' autocomplete='off' name='password' id='password'  class='validate[required,minSize[5],] form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group'>
                        <label class='col-md-3 control-label post-control-label'>" . $this->langs['retype_pass'] . "
                            <small class='help-block'>" . $this->langs['check_usr_pass'] ."</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='password' autocomplete='off' name='password_2' id='password2'  class='validate[required,minSize[5],equals[password]],] form-control'/>
                        </div>
                    </div>
                </div>

             </div>
             
             <div class='panel panel-default'>
                 <div class='panel-heading widget-header'>
                     <h3 class='panel-title'>İstifadəçi icazələri</h3>
                 </div>
                 
                <div class='panel-body posts'>
                    <table class='table table-bordered table-striped table-responsive table-hover'>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Menyu</th>
                                <th class='text-left' width='120'> <div class='checksquared pull-left'><input type='checkbox' class='check_all_p' data-type='view' /><label></label></div> <span class='pull-left ' style='margin-left: 5px;'>Baxmaq</span></th>
                                <th class='text-left' > <div class='checksquared pull-left'><input type='checkbox' class='check_all_p' data-type='add' /><label></label></div> <span class='pull-left ' style='margin-left: 5px;'>Əlavə etmək</span></th>
                                <th class='text-left' > <div class='checksquared pull-left'><input type='checkbox' class='check_all_p' data-type='edit' /><label></label></div> <span class='pull-left ' style='margin-left: 5px;'>Yeniləmək</span></th>
                                <th class='text-left' > <div class='checksquared pull-left'><input type='checkbox' class='check_all_p' data-type='delete' /><label></label></div> <span class='pull-left ' style='margin-left: 5px;'>Silmək</span></th>
                            </tr>
                        </thead>
                        
                        <tbody>
                    ";

                    $menus=$this->data['menus'];
                    $num=1;
                    foreach ($menus as $k => $v){
                        echo "
                            <input type='hidden' name='menu_ids[]' value='".$v->id."' />
                            <tr>
                                <td>".$num."</td>
                                <td>".$v->title."</td>
                                <td><div class='checksquared pull-left'><input type='checkbox' class='check_view' name='check_view[".$v->id."]' value='".$v->id."' /><label></label></div></td>
                                <td><div class='checksquared pull-left'><input type='checkbox' class='check_add' name='check_add[".$v->id."]' value='".$v->id."' /><label></label></div></td>
                                <td><div class='checksquared pull-left'><input type='checkbox' class='check_edit' name='check_edit[".$v->id."]' value='".$v->id."' /><label></label></div></td>
                                <td><div class='checksquared pull-left'><input type='checkbox' class='check_delete' name='check_delete[".$v->id."]' value='".$v->id."' /><label></label></div></td>
                            </tr>
                        ";

                        $num++;
                    }

                    echo "
                        </tbody>
                        
                    </table>
                </div>
             </div>
             
             
        </div><!-- md 8 -->
        ";




        echo "
        <!-- elave et -->
        <div class='col-md-4'>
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
        </div><!-- md 4 -->

        <!-- sekil -->
        <div class='col-md-4'>
            <div class='panel panel-default'>
                <div class='panel-heading widget-header'>
                     <h3 class='panel-title'><i class='fa fa-picture-o'></i> ".$this->langs['upload_avatar']."</h3>
                 </div>
                <div class='panel-body posts'>
                    <div class='input-group bootstrap-timepicker'>
                        <input type='text' autocomplete='off' class='form-control  avatar ' id='avatar' name='avatar' data-rel='users' >

                        <span class='input-group-addon avatar' data-rel='users'>
                            <span class='fa fa-folder-open'></span>
                            ".$this->langs['choose_pic']."
                        </span>
                    </div>
                    <div class='post_featured_box'>
                        <img src='' class='post_main_pic' />
                    </div>
                </div>


            </div>
        </div> <!-- md4 -->

    </form>
</div><!-- row -->
";

