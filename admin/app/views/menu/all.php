<?php

if(!defined("check")){exit;}

$permission_list=$this->permission_list;

$view=($permission_list[1]['view']==1) ? true : false;
$add=($permission_list[1]['add']==1) ? true : false;
$edit=($permission_list[1]['edit']==1) ? true : false;
$delete=($permission_list[1]['delete']==1) ? true : false;


echo "<div class='row'>

        <div class='col-md-6'>
            <!-- START VALIDATIONENGINE PLUGIN -->
            <div class='panel panel-default'>
                <div class='panel-body'>
                ";
                    if(isset($_GET['success'])){
                        if($_GET['success']==1){
                            $klass="alert-success";
                            $msg=$this->langs['success_opt'];
                        }else{
                            $klass="alert-danger";
                            $msg=$this->langs['error_opt'];
                        }
                        echo "
                        <div class='alert $klass' role='alert'>
                            <button type='button' class='close' data-dismiss='alert'><span aria-hidden='true'>&times;</span><span class='sr-only'>Close</span></button>
                            $msg
                        </div>
                        ";
                    }

                    echo "
                    <h3> <q>".$this->menu_opt['positions'][$_GET['type']]." ".$this->menu_opt['name']['single']."</q> ".$this->langs['add_lower']."</h3>
                    <form id='validate' autocomplete='off' role='form' method='post' class='form-horizontal menu_form' action='".BASE_URL."/?cont=menu&act=edit&type=".$_GET['type']."' >
                        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
                         <!-- menyu sec -->
                        <div class='form-group menu-group'>
                            <label class='col-md-3 control-label post-control-label'>".$this->langs['menu'].":
                                <small class='help-block'>".$this->langs['choose_menu_low']."</small>
                            </label>

                            <div class='col-md-9'>
                                <select class='validate[required] select ' name='sub' >
                                    <option value='0' >".$this->langs['no_sub_menu']."</option>
                                    ".$this->data['menu_options']."
                                </select>
                            </div>
                        </div>

                         <!-- menyunun novu -->
                        <div class='form-group menu-group'>
                            <label class='col-md-3 control-label post-control-label'>".$this->langs['menu_type'].":
                                <small class='help-block'>".$this->langs['menu_type_2']."</small>
                            </label>
                            <div class='col-md-9'>
                                <select class='validate[required] selectpicker menu_type' name='rel_type' id='choose_rel'>
                                    <option value=''>".$this->langs['choose_type']."</option>
                                    <option value='1'>".$this->langs['menu_cat']."</option>
                                    <option value='2'>".$this->langs['post_type']."</option>
                                    <option value='3' selected>".$this->langs['menu_link']."</option>
                                    <option value='6'>".$this->langs['page_type']."</option>
                                </select>
                            </div>
                        </div>

                         <!-- menyunun novu -->
                        <div class='form-group menu-group menu_rel_box'>
                            <label class='col-md-3 control-label post-control-label menu_rel_label'></label>

                            <div class='col-md-9'>
                                <select class='validate[required]  menu_rel' name='rel_id' ></select>
                            </div>
                        </div>

                        <!-- menyunun basligi -->
                        ";
                        $validate_class=true;
                        foreach($this->langList() as $k => $v){
                            echo "
                                <div class='form-group menu-group'>
                                    <label class='col-md-3 control-label post-control-label'>".$v->title.":
                                        <small class='help-block'>".$v->title." ".$this->langs['menu_title']."</small>
                                    </label>
                                    <div class='col-md-9'>
                                        <input type='text' autocomplete='off' name='title[".$v->id."]' class='"; if($validate_class) { echo " validate[required]  "; } echo " form-control'/>
                                    </div>
                                </div>
                            ";
                            $validate_class=false;
                        }

                        echo "


                        <!-- menyunun qisa melumat -->
                        <div class='form-group menu-group post-control-label'>
                            <label class='col-md-3 control-label'>".$this->langs['post_excerpt'].":
                                <small class='help-block'>".$this->langs['menu_desc']."</small>
                            </label>
                            <div class='col-md-9'>
                                <div class='panel panel-default tabs'>
                                    <ul class='nav nav-tabs' role='tablist'>
                                        ";
                                    $active_class=true;
                                    foreach($this->langList() as $k => $v){
                                        echo "
                                            <li "; if($active_class){ echo "class='active'"; } echo "><a href='#tab-".$v->id."' role='tab' data-toggle='tab'>".$v->title."</a></li>
                                        ";
                                        $active_class=false;
                                    }
                                    echo "
                                    </ul>

                                    <div class='panel-body tab-content'>
                                        ";
                                    $active_class=true;
                                    foreach($this->langList() as $k => $v) {
                                        echo "
                                            <div class='tab-pane "; if($active_class){ echo " active "; } echo "' id='tab-".$v->id."'>
                                                <textarea name='content[".$v->id."]' class='resize_no form-control' ></textarea>
                                            </div>
                                        ";
                                        $active_class=false;
                                    }
                                    echo "
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                         <!-- menyunun status -->
                        <div class='form-group menu-group'>
                            <label class='col-md-3 control-label post-control-label'>Şəkil:
                                <small class='help-block '></small>
                            </label>
                            <div class='col-md-9'>
                                <div class='panel-body posts'>
                                    <div class='input-group bootstrap-timepicker'>
                                        <input type='text' autocomplete='off' class='form-control  post_featured' id='post_featured' name='featured' data-rel='featured' >
                                        <span class='input-group-addon post_featured' data-rel='featured'>
                                            <span class='fa fa-folder-open'></span>
                                            ".$this->langs['choose_pic']."
                                        </span>
                                    </div>
                
                                    <div class='post_featured_box'>
                                        <button type='button' class='btn btn-danger delete_post_featured'><i class='fa fa-trash-o'></i></button>
                                        <img src='' class='post_main_pic' />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- menyunun status -->
                        <div class='form-group menu-group'>
                            <label class='col-md-3 control-label post-control-label'>".$this->langs['menu_status'].":
                                <small class='help-block '>".$this->langs['active_or_passive']."</small>
                            </label>
                            <div class='col-md-9'>
                                <input type='checkbox' name='status' class='status' checked='' value='1'>
                            </div>
                        </div>


                        <div class='btn-group pull-right'>
                        ";

                        if ($add){
                            echo "<button class='btn btn-success' name='insert' type='submit'><i class='fa fa-plus'></i> ".$this->langs['menu_send']."</button>";
                        }

                        echo "
                        </div>
                    </form>

                </div>
            </div>
            <!-- END VALIDATIONENGINE PLUGIN -->
        </div>
";


?>
