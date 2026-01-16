<?php

require_once "../app/config/check.php";

if(isset($_POST['chartData'])){

    require_once "../app/config/config.php";
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";
    require_once "../app/models/home.php";

    $home=new HomeModel();
    $array=array();

    foreach($home->getChartData() as $k => $v){
        $array[]=array(
            'category' => $v->category,
            'value' => (int)$v->value
        );
    }

    echo json_encode($array);

}elseif(isset($_POST['title']) && isset($_POST['description']) && isset($_POST['keywords']) && isset($_POST['token'])){
    require_once "../app/config/config.php";
    require_once "../app/libs/validate.php";
    $validate=new Validate();

    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }


    @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

    require_once "../app/config/config.php";
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";
    require_once "../app/models/home.php";

    $home=new HomeModel();
    $home->updateSiteData();

    echo json_encode(array("ok"=>true));

}else{
    header("location: ../"); exit;
}

?>
