<?php

if(!defined("check")){exit;}

/*echo "<pre>";
print_r($this->data['menu']);*/

$post=array();
$first=true;
foreach($this->data['menu'] as $k => $v){
    if($first){
        $post['id']=$v->id;
        $post['status'] = $v->status;
        $post['rel_type']=$v->rel_type;
        $post['rel_id']=$v->sub;
        $post['featured'] = $v->featured;
    }

    $post['lang_ids'][$v->l_id]=$v->l_id;
    $post['lang_titles'][$v->l_id]=$v->l_title;
    $post['titles'][$v->l_id]=$v->title;
    $post['contents'][$v->l_id]=$v->content;

    $first=false;
}

extract($post, EXTR_SKIP);
/*
echo "<pre>";
print_r($post);*/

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
                    <h3><q>".$titles[DEFAULT_LANG_ID]."</q> ".$this->langs['edit_menu_2']."</h3>
                    <form id='validate' role='form' method='post' class='form-horizontal menu_form' action='".BASE_URL."/?cont=menu&act=edit&type=".$_GET['type']."&id=".$_GET['id']."' >
                        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
                        <input type='hidden' id='data_edit' value='$id' />
                        <input type='hidden' id='loc_type' value='".$_GET['type']."' />
                         <!-- menyu sec -->
                        <div class='form-group menu-group'>
                            <label class='col-md-3 control-label post-control-label'>".$this->langs['menu'].":
                                <small class='help-block'>".$this->langs['choose_menu_low']."</small>
                            </label>

                            <div class='col-md-9'>
                                <select class='validate[required] select ' name='sub' >
                                    <option value='0'>".$this->langs['no_sub_menu']."</option>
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
                                    <option value='1' "; if($rel_type==1){echo "selected";} echo " >".$this->langs['menu_cat']."</option>
                                    <option value='2' "; if($rel_type==2){echo "selected";} echo ">".$this->langs['post_type']."</option>
                                    <option value='3' "; if($rel_type==3){echo "selected";} echo ">".$this->langs['menu_link']."</option>
                                    <option value='6' "; if($rel_type==6){echo "selected";} echo ">".$this->langs['page_type']."</option>
                                </select>
                            </div>
                        </div>

                        <!-- menyunun novu -->
                        <div class='form-group menu-group menu_rel_box' "; if($rel_type!=3){echo "style='display:block;'";} echo ">
                            <label class='col-md-3 control-label post-control-label menu_rel_label'>
                                ".$this->data['menu_lable_title']." :
                                <small class='help-block'>".$this->data['menu_lable_small_title']."</small>
                            </label>

                            <div class='col-md-9'>
                                <select class='validate[required] select  menu_rel' name='rel_id' >
                                    ".$this->data['menu_rel_options']."
                                </select>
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
                                        <input type='text' autocomplete='off' value='".$titles[$v->id]."' name='title[".$v->id."]' class='"; if($validate_class) { echo " validate[required] create_slug "; } echo " form-control'/>
                                    </div>
                                </div>
                            ";
                            $validate_class=false;
                        }

                    echo "

                        <!-- menyunun qisa melumat -->
                        <div class='form-group menu-group post-control-label'>
                            <label class='col-md-3 control-label'>".$this->langs['post_excerpt'].":
                                <small class='help-block'>".$this->langs['cat_excerpt']."</small>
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
                                                    <textarea name='content[".$v->id."]' class='resize_no form-control' >".$contents[$v->id]."</textarea>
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
                                        <input type='text' autocomplete='off' class='form-control  post_featured' value='".$featured."' id='post_featured' name='featured' data-rel='featured' >
                                        <span class='input-group-addon post_featured' data-rel='featured'>
                                            <span class='fa fa-folder-open'></span>
                                            ".$this->langs['choose_pic']."
                                        </span>
                                    </div>
                
                                    <div class='post_featured_box' "; if(!empty($featured)){echo "style='display:block; '"; } echo ">
                                        <button type='button' class='btn btn-danger delete_post_featured'><i class='fa fa-trash-o'></i></button>
                                        <img src='".$featured."' class='post_main_pic' />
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
                            ";
                            $checked=($status==1) ? "checked" : "";
                            echo "
                                <input type='checkbox' name='status' class='status' $checked value='1'>
                            </div>
                        </div>
                        
                        <div class='btn-group pull-left'>
                            <a class='btn btn-success ' href='".BASE_URL."?cont=menu&act=all&type=".$_GET['type']."'><i class='fa fa-plus'></i> ".$this->langs['add_upper']."</a>
                         </div>

                        <div class='btn-group pull-right'>
                            <button class='btn btn-danger delete_menu' type='button' id='delete_menu' data-title='".$titles[DEFAULT_LANG_ID]."' data-id='$id' data-type='".$_GET['type']."' ><i class='fa fa-trash'></i>".$this->langs['del_menu']."</button>
                            <button class='btn btn-success' name='update' type='submit'><i class='fa fa-edit'></i> ".$this->langs['update']."</button>
                        </div>
                    </form>

                </div>
            </div>
            <!-- END VALIDATIONENGINE PLUGIN -->
        </div>
";


?>