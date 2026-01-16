<?php

if(!defined("check")){exit;}


$post=array();
$first=true;
foreach($this->data['post_data'] as $k => $v){
    if($first){
        $post['id']=$v->id;
        $post['parent']=$v->parent;
        $post['parent2']=$v->parent2 ?? 0;
        $post['parent3']=$v->parent3 ?? 0;
        $post['order_by']=$v->order_by;
        $post['view']=$v->view;

        $post['template']=$v->template;
        $post['author'] = $v->author;
        $post['featured'] = $v->featured;
        $post['post_file'] = $v->post_file;
        $post['status'] = $v->status;
        $post['created_at']=$v->created_at;
    }

    $post['slug'][$v->l_id]=$v->slug;

    $post['lang_ids'][$v->l_id]=$v->l_id;
    $post['lang_titles'][$v->l_id]=$v->l_title;
    $post['titles'][$v->l_id]=$v->title;
    $post['contents'][$v->l_id]=$v->content;
    $post['excerpts'][$v->l_id]=$v->excerpt;

    $first=false;
}

extract($post, EXTR_SKIP);


$data=json_decode($this->data['settings']->options, true);


echo "

<form action='' method='post' id='send_mail' onsubmit='return false;'></form>

<div class='row'>
    <form id='elan_form' role='form' autocomplete='off' class='form-horizontal dynamic_form' method='post' action='".BASE_URL."/?cont=post&act=edit&type=".$_GET['type']."&id=".$_GET['id']."' >
        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
        <input type='hidden' id='validate' name='validate' value='".$this->validate->createToken(SITE_URL)."' />
        <input type='hidden' name='' value='".$this->lang_id."' id='lang_id' />
        <input type='hidden' name='' value='".$_GET['type']."' id='data_type' />
        <input type='hidden' name='' value='".$_GET['id']."' id='data_edit' />
        
        
        <input type='hidden' name='post_id' value='".ID."' class='append_input' />
        <input type='hidden' name='post_type' value='".TYPE."' class='append_input' />
        <input type='hidden' name='old_status' value='".$status."' class='append_input' />

    <div class='col-md-8 pull-left'>
        <div class='col-md-12'>
             <div class='panel panel-default'>
                 <div class='panel-heading widget-header'>
                     <h3 class='panel-title'><i class='fa fa-".$data['icon']."'></i> <q>məlumatı</q> ".$this->langs['edit_post']."</h3>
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
                            $check_value=$titles[$v->id] ?? '';
                            echo "
                            <div class='form-group menu-group'>
                                <label class='col-md-3 control-label post-control-label'>" . $v->title . "
                                    <small class='help-block'>" . $v->title . " " . $this->langs['menu_title'] . "</small>
                                </label>
                                <div class='col-md-9'>
                                    <input type='text' autocomplete='off' value='".$check_value."' data-lang='".$v->id."' name='title[" . $v->id . "]' class='" ; if($data['create_slug']){echo " create_slug ";} if ($validate_class) { echo "validate[required]   "; } echo " form-control'/>
                                    </div>
                                </div>
                                ";
                            $validate_class = false;

                            if (array_key_exists('multilang', $data) && $data['multilang']==false){
                                break;
                            }
                        }
                    }


                    if ($data['create_slug']){
                        $validate_class=true;
                        foreach($this->langList() as $k => $v){
                            $check_slug=$slug[$v->id] ?? '';
                            echo "
                        <div class='form-group menu-group'>
                                <label class='col-md-3 control-label post-control-label'>".$v->title." ".mb_strtolower($this->langs['slug'], 'UTF8').":
                                    <small class='help-block'>".$this->langs['cat_link']."</small>
                                </label>
                                <div class='col-md-9'>
                                    <input type='text' value='".$check_slug."' autocomplete='off' name='slug[".$v->id."]' id='slug_".$v->id."' data-lang='".$v->id."' class='"; if($validate_class) { echo " validate[required]  "; } echo " slug_input form-control'/>
                                </div>
                            </div>
                        ";
                            $validate_class=false;

                            if (array_key_exists('multilang', $data) && $data['multilang']==false){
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
                                echo "<li "; if ($active_class) {echo "class='active'";} echo "><a href='#tab-" . $v->id . "' role='tab' data-toggle='tab'>" .$v->title. "</a></li>";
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
                                $check_content=$contents[$v->id] ?? '';

                                echo "<div class='tab-pane "; if ($active_class) { echo " active ";} echo "' id='tab-" . $v->id. "' >
                                        <textarea name='content[" . $v->id . "]' id='content[" . $v->id . "]' class='resize_no form-control mceEditor' >".$check_content."</textarea>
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
                        echo "<li ";if ($active_class) {echo "class='active'";}echo "><a href='#excerpt-" .$v->id . "' role='tab' data-toggle='tab'>" .$v->title. "</a></li>";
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
                            echo "<div class='tab-pane ";if ($active_class) {echo " active ";}echo "' id='excerpt-" .$v->id . "'>
                                                    <textarea name='excerpt[" . $v->id. "]' id='excerpt[" . $v->id . "]' class='resize_no form-control ' >".$excerpts[$v->id]."</textarea>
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
            $this->multiple=$v['multiple'] ?? false;
            $this->field_key=$k;
            $this->field_value=$this->loadModel("Post")->getMetas(TYPE, ID, $k);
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
        <!-- elave et -->
        <div class='col-md-4 pull-right'>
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
                            <input type='text' autocomplete='off' name='created_at' id='post_date' value='".$created_at."' class='form-control'/>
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
                                    $selected=($status==$k) ? "selected" : null;

                                    echo "<option value='".$k."' ".$selected." >".$v."</option>";
                                }

                                echo "</select>";

                            }else{

                                $checked=($status==1) ? "checked" : null;
                                echo "<input type='checkbox' class='status'  name='status' $checked value='1'>";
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
                                    <input type='number' min='1' step='1' autocomplete='off' name='order_by'  value='".$order_by."' class='form-control'/>
                                </div>
                            </div>
                        ";
                    }


echo "
                    <div class='form-group menu-group post-add-right-group'>
                        <div class='col-md-12'>
                            <div class='btn-group pull-center'>
                                <button class='btn btn-success' style='width:150px; margin-left:50px;' name='update' type='submit'>".$this->langs['edit']."</button>
                            </div>
                        </div>
                    </div>
                ";



                echo "
                
                    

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
                                            echo "<option value='".$k."'"; if($k==$template){ echo " selected "; } echo  ">".$v['name']."</option>";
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

if($data['category']) {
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



if($this->data['settings']->parent!=0) {
    echo "
                    <!-- muellif -->
                    <div class='col-md-12'>
                        <div class='panel panel-default'>
                            <div class='panel-heading widget-header'>
                                 <h3 class='panel-title'><i class='fa fa-bookmark'></i> ".$this->data['parentName']->title."</h3>
                             </div>
                            <div class='panel-body posts'>
                                <div class='form-group'>
                                    <div class='col-md-12'>
                                        <select class='form-control selectpicker' name='parent[]' multiple>
                                            <option value='0' >".$this->data['parentName']->title." seçin</option>
                                            ";

    foreach($this->data['parents'] as $k => $v){
        $selected= in_array($v->id, explode(',', $parent)) ? 'selected' : '';
        echo "<option value='".$v->id."' ".$selected." >".$v->title."</option>";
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



if(!empty((array)$this->data['childs'])) {
    echo "
                <!-- muellif -->
                <div class='col-md-12'>
                    <div class='panel panel-default'>
                        <div class='panel-heading widget-header'>
                             <h3 class='panel-title'><i class='fa fa-asterisk'></i> Child postlar</h3>
                         </div>
                        <div class='panel-body posts'>
                            <div class='form-group'>
                                <div class='col-md-12'>
                                <table class='table  table-responsive table-bordered table-striped table-hover data-table'>
                                    <thead>
                                        <tr>
                                            <th width='30'>ID</th>
                                            <th>Başlıq</th>
                                            <th width='130'>Əməliyyat</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                                        ";
    foreach($this->data['childs'] as $k => $v){
        echo "
                                                <tr align='center'>
                                                    <td>".$v->id."</td>
                                                    <td>".$v->title."</td>
                                                    <td>
                                                        <a href='".BASE_URL."/?cont=post&act=add&type=".$v->id."&parent=".ID."' target='_blank' >Əlavə et</a> |
                                                        <a href='".BASE_URL."/?cont=post&act=all&type=".$v->id."&parent=".ID."' target='_blank' >Siyahı</a> 
                                                    </td>
                                                </tr>
                                            ";
    }
    echo "
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- md4 -->
                ";
}


if($this->data['settings']->parent2!=0) {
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
                                            <option value='0' >".$this->data['parentName2']->title." seçin</option>
                                            ";

    foreach($this->data['parents2'] as $k => $v){
        $selected= in_array($v->id, explode(',', $parent2)) ? 'selected' : '';
        echo "<option value='".$v->id."' ".$selected." >".$v->title."</option>";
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


if($this->data['settings']->parent3!=0) {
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
                                            <option value='0' >".$this->data['parentName3']->title." seçin</option>
                                            ";

    foreach($this->data['parents3'] as $k => $v){
        $selected= in_array($v->id, explode(',', $parent3)) ? 'selected' : '';
        echo "<option value='".$v->id."' ".$selected." >".$v->title."</option>";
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
                                        echo "<option value='".$v->id."' "; if($v->id==$author){ echo " selected "; } echo  " >".$v->name." ".$v->surname."</option>";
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
                        <input type='text' autocomplete='off' value='".$featured."' class='form-control  post_featured' id='post_featured' name='featured' data-rel='featured' >
                        <span class='input-group-addon post_featured' data-rel='featured'>
                            <span class='fa fa-folder-open'></span>
                            ".$this->langs['choose_pic']."
                        </span>
                    </div>

                    <div class='post_featured_box' "; if(!empty($featured)){echo "style='display:block; '"; } echo ">
                        <button type='button' class='btn btn-danger delete_post_featured'><i class='fa fa-trash-o'></i></button>

                        <img src='".str_replace('..', SITE_URL, $featured)."' class='post_main_pic' />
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
                        <input type='text' autocomplete='off' value='".$post_file."' class='form-control  post_file' id='post_file' name='post_file' data-rel='post_file' >
                        <span class='input-group-addon post_file' data-rel='post_file'>
                            <span class='fa fa-folder-open'></span>
                            Fayl seçin
                        </span>
                        
                        <a href='".$post_file."' class='input-group-addon ' style='color: #fff;' >
                            <span class='fa fa-download'></span>
                            Fayl yükləyin
                        </a>
                    </div>

                    <div class='post_file_box' "; if(!empty($post_file)){echo "style='display:block; '"; }else{ echo "style='display: none;'"; } echo ">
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

