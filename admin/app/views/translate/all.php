<?php

if(!defined("check")){exit;}

$json=json_decode($this->data['settings']->options, true);

$permission_list=$this->permission_list;

$view=($permission_list[4]['view']==1) ? true : false;
$add=($permission_list[4]['add']==1) ? true : false;
$edit=($permission_list[4]['edit']==1) ? true : false;
$delete=($permission_list[4]['delete']==1) ? true : false;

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

                    if ($add){
                        echo "
                        <a class='btn btn-warning add_post' href='".BASE_URL."/?cont=translate&act=add&type=".$_GET['type']."'><i class='fa fa-plus'></i> ".$this->langs['add_upper']."</a>
                        ";
                    }

                    if ($delete){
                        echo "
                        <button type='button' class='btn btn-danger' id='delete_all_tr' data-type='".$_GET['type']."' ><i class='fa fa-trash'></i> ".$this->langs['del_selected']."</button>
                        ";
                    }

                    echo "
                    </div>
                </div>
            <div class='panel-body'>
                <div class='table-responsive'>
                    <table class='table  table-responsive table-bordered table-striped table-hover data-table' data-ajax_append='&edit_status=".$edit."' data-sorgu='true' data-ajax_src='translate_all' data-cont='translate' data-type='".TYPE."' data-langtotal='".count($this->langList())."'  >
                        <thead>
                            <tr align='center'>
                                <th width='30' data-filter='true'>Id</th>
                               
                                 <th width='50' data-filter='false'>
                                    <div class='checksquared'><input type='checkbox' class='' id='check_all' /><label></label></div>
                                </th>
                                <th data-filter='true'>Key</th>
                                ";

                                foreach($this->langList() as $k => $v){
                                    echo "<th data-filter='true'>".mb_strtoupper($v->slug, 'utf8')."</th>";
                                }

                                echo "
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