<?php

if(!defined("check")){exit;}

$data=json_decode($this->data['settings']->options, true);
$parent=$this->data['settings']->parent;
$parent2=$this->data['settings']->parent2;
$parent3=$this->data['settings']->parent3;

/*echo "<pre>";
print_r($data); exit;*/

echo "
<div class='row'>
    <form id='elan_form' role='form' enctype='multipart/form-data' autocomplete='off' class='form-horizontal dynamic_form' method='post' action='".BASE_URL."/?cont=post&act=add&type=".$_GET['type']."' >
        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
        <input type='hidden' id='validate' name='validate' value='".$this->validate->createToken(SITE_URL)."' />
        <input type='hidden' name='lang_id' value='".$this->lang_id."' id='lang_id' />
        <input type='hidden' name='lang_id' value='".$_GET['type']."' id='data_type' />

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
                    if($data['title']) {
                        $validate_class = true;
                        foreach ($this->langList() as $k => $v) {



                            echo "
                                <div class='form-group menu-group'>
                                    <label class='col-md-3 control-label post-control-label'>" . $v->title . "
                                        <small class='help-block'>" . $v->title . " " . $this->langs['menu_title'] . "</small>
                                    </label>
                                    <div class='col-md-9'>
                                        <input type='text' autocomplete='off' data-lang='".$v->id."' name='title[" . $v->id . "]' class='";
                                    if ($validate_class) {
                                        echo "validate[required]   ";
                                    }
                                    if($data['create_slug']){echo " create_slug ";} echo " form-control'/>
                                    </div>
                                </div>
                                ";
                            $validate_class = false;

                            if (array_key_exists('multilang', $data) && $data['multilang']==false){
                                break;
                            }
                        }

                    }

                    if ($data['create_slug']) {
                        $validate_class = true;
                        foreach ($this->langList() as $k => $v) {
                            echo "
                        <div class='form-group menu-group'>
                                <label class='col-md-3 control-label post-control-label'>" . $v->title . " " . mb_strtolower($this->langs['slug'], 'UTF8') . ":
                                    <small class='help-block'>" . $this->langs['cat_link'] . "</small>
                                </label>
                                <div class='col-md-9'>
                                    <input type='text' autocomplete='off' name='slug[" . $v->id . "]' id='slug_" . $v->id . "' data-lang='" . $v->id . "' class='";
                            if ($validate_class) {
                                echo " validate[required]  ";
                            }
                            echo " slug_input form-control'/>
                                </div>
                            </div>
                        ";
                            $validate_class = false;

                            if (array_key_exists('multilang', $data) && $data['multilang'] == false) {
                                break;
                            }
                        }
                    }

                    if($data['content']) {
                        echo "
                        <div class='panel panel-default tabs'>
                            <ul class='nav nav-tabs' role='tablist'>
                                ";
                            $active_class = true;
                            foreach ($this->langList() as $k => $v) {
                                echo "
                                <li ";
                                if ($active_class) {
                                    echo "class='active'";
                                }
                                echo "><a href='#tab-" . $v->id . "' role='tab' data-toggle='tab'>" . $v->title . "</a></li>
                                ";
                                $active_class = false;

                                if (array_key_exists('multilang', $data) && $data['multilang']==false){
                                    break;
                                }
                            }
                            echo "
                            </ul>

                        <div class='panel-body tab-content post-add-content'>
                                ";
                            $active_class = true;
                            foreach ($this->langList() as $k => $v) {
                                echo "
                                    <div class='tab-pane ";
                                if ($active_class) {
                                    echo " active ";
                                }
                                echo "' id='tab-" . $v->id . "'>
                                        <textarea name='content[" . $v->id . "]' id='content[" . $v->id . "]' class='resize_no form-control mceEditor' ></textarea>
                                    </div>
                                ";
                                $active_class = false;

                                if (array_key_exists('multilang', $data) && $data['multilang']==false){
                                    break;
                                }
                            }
                            echo "
                            </div>
                        </div>
                        ";
                    }


                   echo "
                </div>


        </div>
        ";

if($data['excerpt']){
    echo "
            <div class='panel panel-default'>
            <div class='panel-heading widget-header'>
                 <h3 class='panel-title'><i class='fa fa-info-circle'></i> ".$this->langs['post_excerpt']."</h3>
            </div>
            <div class='panel panel-default tabs' style='margin-bottom:0; margin-top:60px;'>
                <ul class='nav nav-tabs' role='tablist'>
                    ";
                    $active_class = true;
                    foreach ($this->langList() as $k => $v) {
                        echo "<li ";
                        if ($active_class) {
                            echo "class='active'";
                        }
                        echo "><a href='#excerpt-" . $v->id . "' role='tab' data-toggle='tab'>" . $v->title . "</a></li>";
                        $active_class = false;

                        if (array_key_exists('multilang', $data) && $data['multilang']==false){
                            break;
                        }
                    }
                    echo "
            </ul>

            <div class='panel-body tab-content post-add-content' style='min-height: auto;'>
                ";
                $active_class = true;
                foreach ($this->langList() as $k => $v) {
                    echo "<div class='tab-pane ";
                    if ($active_class) {
                        echo " active ";
                    }
                    echo "' id='excerpt-" . $v->id . "'>
                                    <textarea name='excerpt[" . $v->id . "]' id='excerpt[" . $v->id . "]' class='resize_no form-control ' ></textarea>
                                </div>
                            ";
                    $active_class = false;

                    if (array_key_exists('multilang', $data) && $data['multilang']==false){
                        break;
                    }
                }
    echo "
            </div>
        </div>
</div>
";

}

echo "<!-- custom fields -->";

if($data['fields']) {
    echo "
    <div class='panel panel-default'>
        <div class='panel-heading widget-header'>
             <h3 class='panel-title'><i class='fa fa-info-circle'></i> " . $this->langs['other_desc'] . "</h3>
        </div>
    
        <div class='panel-body posts'>
    ";


                foreach($data['custom_fields'] as $k => $v){
                    if($v['status']){
                        $this->field_text=$v['text'];
                        $this->multiple=$v['multiple']  ?? false;
                        $this->field_key=$k;
                        $this->field_json=$v['json'];
                        $this->field_table_name=$v['table_name'] ?? '';
                        $this->field_table_data='';

                        if(isset($v['table_name'])){
                            $where=($v['table_where']) ? $v['table_where']." AND " : '';
                            $q=$this->db->prepare("SELECT * FROM `".$v['table_name']."` WHERE $where `status`='1'");
                            $q->execute();

                            $data2=$q->fetch();


                            $this->field_table_data=$data2;
                        }


                        $this->field_custom_class=(isset($v['custom_class'])) ? implode(' ', $v['custom_class']) : '';
                        $this->render(array("fields/post/".$v['type']), true, true);
                    }
                }
            echo "
        </div>
    </div>
    ";
}

echo "
</div>
</div> <!-- col md 8 -->";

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
                        <label class='col-md-3 control-label post-control-label'>".$this->langs['post_date']."
                            <small class='help-block'>".$this->langs['post_add_date']."</small>
                        </label>
                        <div class='col-md-9'>
                            <input type='text' autocomplete='off' name='created_at' id='post_date' value='".DATE_TIME."' class='form-control'/>
                        </div>
                    </div>

                    <div class='form-group menu-group post-add-right-group'>
                        <label class='col-md-3 control-label post-control-label'>".$this->langs['menu_status']."
                            <small class='help-block'>".$this->langs['active_or_passive']."</small>
                        </label>
                        <div class='col-md-9'>
                       ";

                        if (isset($data['status_list'])){
                            echo "<select class='form-control selectpicker' name='custom_status'>";

                            foreach($data['status_list'] as $k => $v){
                                echo "<option value='".$k."' >".$v."</option>";
                            }

                            echo "</select>";

                        }else{
                            echo "<input type='checkbox' class='status'  name='status' checked='' value='1'>";
                        }

                        echo "
                        </div>
                    </div>
                ";

                if (isset($data['order_by'])){
                    echo "
                        <div class='form-group menu-group post-add-right-group'>
                            <label class='col-md-3 control-label post-control-label'>Sıralama
                                <small class='help-block'></small>
                            </label>
                            <div class='col-md-9'>
                                <input type='number' min='1' step='1' autocomplete='off' name='order_by'  value='0' class='form-control'/>
                            </div>
                        </div>
                    ";
                }

                echo "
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
        ";



        if($data['template']) {
            echo "
                <!-- dizaynlar -->
                <div class='col-md-12'>
                    <div class='panel panel-default'>
                        <div class='panel-heading widget-header'>
                             <h3 class='panel-title'><i class='fa fa-eye'></i> ".$this->langs['design'] . "</h3>
                         </div>
                        <div class='panel-body posts'>
                            <div class='form-group'>
                                <div class='col-md-12'>
                                    <select class='form-control selectpicker' name='template'>
                                        ";

                                    foreach($data['templates'] as $k => $v){
                                        echo "<option value='".$k."' >".$v['name']."</option>";
                                    }

                                    echo "
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- md4 -->
            ";
        }

        if($data['category'] ) {
            echo "
            <!-- kateqoriya -->
            <div class='col-md-12'>
                <div class='panel panel-default'>
                    <div class='panel-heading widget-header'>
                         <h3 class='panel-title'><i class='fa fa-check-square-o'></i> " . $this->langs['categories'] . "</h3>
                     </div>
                    <div class='panel-body posts'>
                        <div class='form-group'>
                            <div class='col-md-12'>
                                ".$this->data['categories']."
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- md4 -->
            ";
        }



if($parent!=0) {
    echo "
                <!-- muellif -->
                <div class='col-md-12'>
                    <div class='panel panel-default'>
                        <div class='panel-heading widget-header'>
                             <h3 class='panel-title'><i class='fa fa-bookmark'></i> ".$this->data['parentName']->title." </h3>
                         </div>
                        <div class='panel-body posts'>
                            <div class='form-group'>
                                <div class='col-md-12'>
                                    <select class='form-control selectpicker' name='parent[]' multiple>
                                        <option value='0'>".$this->data['parentName']->title." seçin</option>
                                        ";

    foreach($this->data['parents'] as $k => $v){
        $selected=( (isset($_GET['parent']) && !empty($_GET['parent'])) && $_GET['parent']==$v->id) ? ' selected ' : '';
        echo "<option value='".$v->id."' $selected >".$v->title."</option>";
    }

    echo "
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- md4 -->
                ";
}


if($parent2!=0) {
    echo "
                <!-- muellif -->
                <div class='col-md-12'>
                    <div class='panel panel-default'>
                        <div class='panel-heading widget-header'>
                             <h3 class='panel-title'><i class='fa fa-bookmark'></i> ".$this->data['parentName2']->title."</h3>
                         </div>
                        <div class='panel-body posts'>
                            <div class='form-group'>
                                <div class='col-md-12'>
                                    <select class='form-control selectpicker' name='parent2[]' multiple>
                                        <option value='0'>".$this->data['parentName2']->title." seçin</option>
                                        ";

    foreach($this->data['parents2'] as $k => $v){
        $selected=( (isset($_GET['parent2']) && !empty($_GET['parent2'])) && $_GET['parent2']==$v->id) ? ' selected ' : '';
        echo "<option value='".$v->id."' $selected >".$v->title."</option>";
    }

    echo "
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- md4 -->
                ";
}


if($parent3!=0) {
    echo "
                <!-- muellif -->
                <div class='col-md-12'>
                    <div class='panel panel-default'>
                        <div class='panel-heading widget-header'>
                             <h3 class='panel-title'><i class='fa fa-bookmark'></i> ".$this->data['parentName3']->title."</h3>
                         </div>
                        <div class='panel-body posts'>
                            <div class='form-group'>
                                <div class='col-md-12'>
                                    <select class='form-control selectpicker' name='parent3[]' multiple>
                                        <option value='0'>".$this->data['parentName3']->title." seçin</option>
                                        ";

    foreach($this->data['parents3'] as $k => $v){
        $selected=( (isset($_GET['parent3']) && !empty($_GET['parent3'])) && $_GET['parent3']==$v->id) ? ' selected ' : '';
        echo "<option value='".$v->id."' $selected >".$v->title."</option>";
    }

    echo "
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- md4 -->
                ";
}

        if($data['author']) {
            echo "
            <!-- muellif -->
            <div class='col-md-12'>
                <div class='panel panel-default'>
                    <div class='panel-heading widget-header'>
                         <h3 class='panel-title'><i class='fa fa-user'></i> " . $this->langs['author'] . "</h3>
                     </div>
                    <div class='panel-body posts'>
                        <div class='form-group'>
                            <div class='col-md-12'>
                                <select class='form-control selectpicker' name='author'>
                                    ";

                                    foreach($this->data['authors'] as $k => $v){
                                        echo "<option value='".$v->id."' >".$v->name." ".$v->surname."</option>";
                                    }

                                    echo "
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- md4 -->
            ";
        }







if($data['featured']){
    echo "
        <!-- sekil -->
        <div class='col-md-12'>
            <div class='panel panel-default'>
                <div class='panel-heading widget-header'>
                     <h3 class='panel-title'><i class='fa fa-picture-o'></i> ".$this->langs['main_pic']."</h3>
                 </div>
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
        </div> <!-- md4 -->
        ";
}

if($data['file_btn']){
    echo "
            <!-- sekil -->
            <div class='col-md-12'>
                <div class='panel panel-default'>
                    <div class='panel-heading widget-header'>
                         <h3 class='panel-title'><i class='fa fa-file'></i> Fayl seçin</h3>
                     </div>
                    <div class='panel-body posts'>
                        <div class='input-group bootstrap-timepicker'>
                            <input type='text' autocomplete='off' class='form-control  post_file' id='post_file' name='post_file' data-rel='post_file' >
                            <span class='input-group-addon post_file' data-rel='post_file'>
                                <span class='fa fa-folder-open'></span>
                                Fayl seçin
                            </span>
                        </div>
    
                        <div class='post_file_box' style='display: none;'>
                            <button type='button' class='btn btn-danger delete_post_file'><i class='fa fa-trash-o'></i></button>
                            <a href='' target='_blank' class='post_other_file' ></a>
                        </div>
                    </div>
    
    
                </div>
            </div> <!-- md4 -->
            ";
}

    echo "
    </div>
    </form>
</div><!-- row -->
";

