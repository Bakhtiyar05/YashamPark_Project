<?php

require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/db.php";
require_once "../app/models/main.php";
require_once "../app/libs/validate.php";
require_once "../app/models/user.php";

$user=new UserModel();
$validate=new Validate();

if(isset($_POST['username'])  && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $username=$_POST['username'];
    $edit=$_POST['edit'];
    $id=($_POST['user_id']) ? $_POST['user_id'] : 0;



    $array['ok']=$user->checkUsername($username, $id, $edit);

}elseif(isset($_POST['delete_user']) && isset($_POST['user_id'])  && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }
    $user_id=$_POST['user_id'];
    $user->deleteUser($user_id);

    $array['ok']=true;
}else{
    header("location: ../"); exit;
}

echo json_encode($array);