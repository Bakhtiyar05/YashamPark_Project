<?php

if(!defined("check")){exit;}

$json=json_decode($this->data['settings']->options, true);

$permission_list=$this->permission_list;

$view=($permission_list[2]['view']==1) ? true : false;
$add=($permission_list[2]['add']==1) ? true : false;
$edit=($permission_list[2]['edit']==1) ? true : false;
$delete=($permission_list[2]['delete']==1) ? true : false;

echo "
    <div class='row'>
    <div class='col-md-12'>

        <!-- START DEFAULT DATATABLE -->
        <div class='panel panel-default'>
                <div class='panel-heading widget-header'>
                    <div class='btn-group pull-left'>
                        <h3 class='panel-title'><i class='fa fa-".$json['icon']."'></i> ".$json['name']['all']."</h3>
                    </div>
                    ";
                    //if($this->getUser()->role==1){
                        echo "
                        <div class='btn-group pull-right'>
                            <input type='hidden' id='token' name='token' value='".$this->validate->createToken()."' />
                    ";

                        if ($add){
                            echo "<a class='btn btn-warning add_post' href='".BASE_URL."/?cont=user&act=add'><i class='fa fa-plus'></i> ".$this->langs['add_user']."</a>";
                        }

                    echo "
                        </div>
                        ";
                   // }
                echo "
                </div>
            <div class='panel-body'>
                <div class='table-responsive'>
                    <table class='table  table-responsive table-bordered table-striped table-hover data-table' data-sorgu='false' >
                        <thead>
                            <tr align='center'>
                                <th width='30' data-filter='true'>Id</th>
                                <th data-filter='true'>".$this->langs['usr_name']." ".$this->langs['usr_lname']."</th>
                                <th data-filter='true'>".$this->langs['usr_usrname']."</th>
                                <th data-filter='true'>".$this->langs['usr_mail']."</th>
                                <!--<th data-filter='true'>".$this->langs['usr_pos']."</th> -->
                                <th data-filter='true'>".$this->langs['register']."</th>
                                <th width='200' data-filter='false'>".$this->langs['operation']."</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";

                            foreach($this->data['all_users'] as $k => $v){
                                echo "
                                    <tr align='center' class='table-row-".$v->id."'>
                                        <td>".$v->id."</td>
                                        <td>".$v->name." ".$v->surname."</td>
                                        <td>".$v->username."</td>
                                        <td>".$v->email."</td>
                                        <!--<td>".$json['roles'][$v->role]['name']."</td>-->
                                        <td>".$v->register_date."</td>
                                        <td>
                                            <div class='btn-group pull-right'>
                                                ";

                                                if ($edit){
                                                    echo "
                                                        <a title='".$v->id."' class='btn btn-success add_post' href='".BASE_URL."/?cont=user&act=edit&id=".$v->id."'><i class='fa fa-edit'></i> ".$this->langs['edit']."</a>
                                                    ";
                                                }

                                                if($delete){
                                                    echo "<button title='".$v->id."' class='btn btn-danger delete_user' type='button' data-type='".$_GET['type']."' data-id='".$v->id."' data-title='".$v->name." ".$v->surname."'><i class='fa fa-trash'></i> ".$this->langs['delete']."</button>";
                                                }
                                                //}
                                            echo "
                                            </div>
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
</div>
";

?>