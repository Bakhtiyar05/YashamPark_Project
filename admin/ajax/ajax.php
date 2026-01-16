<?php

require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/validate.php";
require_once "../app/libs/controller.php";
require_once "../app/libs/db.php";
require_once "../app/models/main.php";

$validate=new Validate();

if(isset($_POST['translate'])){

    $translate=$_POST['translate'];
    $val=$_POST['val'];
    require_once "../app/libs/sluggenerator.php";

    $s=new SlugGenerator();
    $sl=$s->makeTranslateKey($val);
    $array['translate']=$sl;

}if(isset($_POST['slug']) && isset($_POST['type']) && isset($_POST['token']) && isset($_POST['lang'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $lang=$_POST['lang'];
    $slug=$_POST['slug'];
    $type=$_POST['type'];
    $edit=$_POST['edit'] ?? false;
    require_once "../app/libs/sluggenerator.php";

    $s=new SlugGenerator();
    $sl=$s->checkSlug($lang, $slug, $type, 0, $edit);
    $array['slug']=$sl;

}elseif(isset($_POST['id']) && isset($_POST['category']) && isset($_POST['token'])){
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $id=$_POST['id'];

    require_once "../app/models/category.php";
    $model=new CategoryModel();
    $model->deleteCategory($id);

    $array['ok']=$id;

}elseif(isset($_POST['jsondata']) && isset($_POST['nestable']) && isset($_POST['metas']) && isset($_POST['token'])){
    $data=$_POST['jsondata'];
    $type=$_POST['metas'];

    //nestable for category
    if($type==1){
        require_once "../app/models/category.php";
        $model=new CategoryModel();
        $model->orderCategory($data, $type);

        $array['ok']=true;
    }
}elseif(isset($_POST['delete_post']) && isset($_POST['id']) && isset($_POST['type']) && isset($_POST['token'])){
    $type=$_POST['type'];
    $id=$_POST['id'];

    require_once "../app/models/post.php";
    $model=new PostModel();
    $model->deletePost($id, $type);

    $array['ok']=true;
}elseif(isset($_POST['delete_posts']) && isset($_POST['ids']) && isset($_POST['type']) && isset($_POST['token'])){
    $type=$_POST['type'];
    $ids=$_POST['ids'];

    require_once "../app/models/post.php";
    $model=new PostModel();
    $model->deletePost($ids, $type);

    $array['ok']=true;
}

echo json_encode($array);

?>
