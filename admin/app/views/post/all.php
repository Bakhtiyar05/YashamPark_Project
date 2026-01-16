<?php

if(!defined("check")){exit;}

$json=json_decode($this->data['settings']->options, true);

$parent=(isset($_GET['parent']) && !empty($_GET['parent']) && is_numeric($_GET['parent']) && $_GET['parent']> 0) ?  $_GET['parent'] : $this->data['settings']->parent;
$parent2=(isset($_GET['parent2']) && !empty($_GET['parent2']) && is_numeric($_GET['parent2']) && $_GET['parent2']> 0) ?  $_GET['parent2'] : $this->data['settings']->parent2;
$parent3=(isset($_GET['parent3']) && !empty($_GET['parent3']) && is_numeric($_GET['parent3']) && $_GET['parent3']> 0) ?  $_GET['parent3'] : $this->data['settings']->parent3;

$permission_list=$this->permission_list;

$view=($permission_list[TYPE]['view']==1) ? true : false;
$add=($permission_list[TYPE]['add']==1) ? true : false;
$edit=($permission_list[TYPE]['edit']==1) ? true : false;
$delete=($permission_list[TYPE]['delete']==1) ? true : false;


echo "
    <div class='row'>
    <div class='col-md-12'>

        <!-- START DEFAULT DATATABLE -->
        <div class='panel panel-default'>
                <div class='panel-heading widget-header'>
                    <div class='btn-group pull-left'>
                        <h3 class='panel-title'><i class='fa fa-".$json['icon']."'></i> ".$json['name']['all']."</h3>
                    </div>
                    <div class='btn-group pull-right'>
                        <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
                    ";


                        if ($add && $json['add_btn']){
                            echo "
                                <a class='btn btn-warning add_post' href='".BASE_URL."/?cont=".CONT."&act=add&type=".$_GET['type']."'><i class='fa fa-plus'></i> ".$this->langs['add_upper']."</a>
                            ";
                        }

                        if ($delete){
                            echo "
                                <button type='button' class='btn btn-danger' id='delete_all' data-type='".$_GET['type']."' ><i class='fa fa-trash'></i> ".$this->langs['del_selected']."</button>
                            ";
                        }

                echo "
                    </div>
                </div>
            <div class='panel-body'>
                <div class='table-responsive'>
                    <table class='table  table-responsive table-bordered table-striped table-hover data-table' data-ajax_append='&edit_status=".$edit."' data-sorgu='true' data-ajax_src='post_all' data-cont='".CONT."' data-type='".TYPE."' data-cat='".$json['category']."' data-parent='".$parent."' data-parent2='".$parent2."' data-parent3='".$parent3."' >
                        <thead>
                            <tr align='center'>
                                <th width='30' data-filter='true'>Id</th>
                                <th width='50' data-filter='false'>
                                    <div class='checksquared'><input type='checkbox' class='' id='check_all' /><label></label></div>
                                </th>
                                <th data-filter='true'>".$this->langs['lang_title_2']."</th>
                                ";
                                if($json['category']) {
                                    echo "<th width='250' data-filter='true'>".$this->langs['categories']."</th>";
                                }

                                if($this->data['settings']->parent!=0) {
                                    $p_model=$this->loadModel("Post");
                                    $parent=$p_model->getParentName($this->data['settings']->parent);
                                    echo "<th width='200' data-filter='true'><span style='color: #b64645;'>".$parent->title."</span></th>";
                                }

                                if($this->data['settings']->parent2!=0) {
                                    $p_model=$this->loadModel("Post");
                                    $parent=$p_model->getParentName2($this->data['settings']->parent2);
                                    echo "<th width='200' data-filter='true'><span style='color: #b64645;'>".$parent->title."</span></th>";
                                }

                                if($this->data['settings']->parent3!=0) {
                                    $p_model=$this->loadModel("Post");
                                    $parent=$p_model->getParentName3($this->data['settings']->parent3);
                                    echo "<th width='200' data-filter='true'><span style='color: #b64645;'>".$parent->title."</span></th>";
                                }

                                if (TYPE==17){
                                    echo "<th width='200' data-filter='true'>Sifarişlər</th>";
                                }else{
                                    echo "<th width='200' data-filter='true'>".$this->langs['author']."</th>";
                                }

                                echo "
                                
                                <th width='200' data-filter='true'>".$this->langs['post_date']."</th>
                                <th width='100' data-filter='true'>".$this->langs['site_status_2']."</th>
                                <th width='200' data-filter='false'>".$this->langs['operation']."</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
";

?>
