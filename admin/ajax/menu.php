<?php
require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/validate.php";

$validate=new Validate();



if(isset($_POST['jsondata']) && isset($_POST['nestable']) && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    //update menu nestable
    $data=$_POST['jsondata'];

    //nestable for category
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";
    require_once "../app/models/menu.php";
    $model=new MenuModel();
    $model->orderMenu($data);

    $array['ok']=(bool)true;
}else if(isset($_POST['type']) && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $type=$_POST['type'];
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";

    //
    require_once "../app/models/menutype.php";
    $menu_type=new MenuTypeModel();

    if($type==1){
        $array['ok']=array(
            "num" => 1,
            "options" => $menu_type->getCategoryOption()
        );
    }elseif($type==2){
        $array['ok']=array(
            "num" => 2,
            "options" => $menu_type->getPostOption()
        );
    }elseif($type==6){
        $array['ok']=array(
            "num" => 6,
            "options" => $menu_type->getPagesOptions()
        );
    }


}elseif(isset($_POST['delete_menu']) && isset($_POST['id']) && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $id=$_POST['id'];
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";
    require_once "../app/models/menu.php";
    $model=new MenuModel();
    $model->deleteMenu($id);

    $array['ok']=(bool)true;
}else{
    header("location: ../"); exit;
}


echo json_encode($array, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);