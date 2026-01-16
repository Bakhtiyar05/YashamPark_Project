<?php

require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/validate.php";
require_once "../app/libs/controller.php";
require_once "../app/libs/db.php";
require_once "../app/models/main.php";

$validate=new Validate();

if(!$validate->checkToken($_POST['token'])){
    header("location: ../"); exit;
}

if(isset($_POST['key'])){
    $key=$_POST['key'];
    $edit=$_POST['edit'];

    require_once "../app/models/translate.php";
    $tr=new TranslateModel();

    $key=$tr->checkKey($key, $edit);

    echo json_encode(array('key'=>$key));

}elseif(isset($_POST['delete_post']) && isset($_POST['id'])){
    $id=$_POST['id'];

    require_once "../app/models/translate.php";
    $tr=new TranslateModel();
    $tr->deleteTranslate($id);

    echo json_encode(array('ok'=>true));
}elseif(isset($_POST['delete_posts']) && isset($_POST['ids'])){
    $ids=$_POST['ids'];

    require_once "../app/models/translate.php";
    $tr=new TranslateModel();
    $tr->deleteTranslate($ids);

    echo json_encode(array('ok'=>true));
}else{
    header("location: ../"); exit;
}