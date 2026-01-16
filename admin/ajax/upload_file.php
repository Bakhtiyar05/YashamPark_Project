<?php


require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/validate.php";

$validate=new Validate();

if (isset($_FILES['files']['name']) && isset($_POST['type']) && isset($_POST['key']) && isset($_POST['token'])) {
    if(!$validate->checkToken($_POST['token'])){
        header("location: ../"); exit;
    }

    $name=$_FILES['files']['name'];
    $tmp_name=$_FILES['files']['tmp_name'];
    $size=$_FILES['files']['size'];
    $type=$_FILES['files']['type'];

    $post_type=$_POST['type'];
    $gallery_key=$_POST['key'];

    //print_r($_FILES['files']); exit;

    $types=array("image/jpg", "image/jpeg", "image/png");
    $base_folder="../../uploads/fields/";
    $year_folder=$base_folder.date("Y");
    if(!file_exists($year_folder)){
        mkdir($year_folder);
    }

    $month_folder=$year_folder."/".date("m");
    if(!file_exists($month_folder)){
        mkdir($month_folder);
    }


    require_once '../app/libs/class.upload.php';
    $names=array();

    $files = array();
    foreach ($_FILES['files'] as $k => $l) {
        foreach ($l as $i => $v) {
            if (!array_key_exists($i, $files))
                $files[$i] = array();
            $files[$i][$k] = $v;
        }
    }

    foreach($files as $file){
        $upload=new Upload($file);

        if($upload->uploaded){
            //$upload->allowed=$types;
            //$upload->file_new_name_body=bin2hex(openssl_random_pseudo_bytes(16));
            //$upload->image_resize=false;
            /*
            $upload->image_ratio_crop=true;
            $upload->image_x=IMG_W;
            $upload->image_y=IMG_H;*/
            //$upload->image_ratio_y=true;
            //$upload->image_watermark='../../public/css/img/watermark.png';
            //$upload->image_watermark_position='C';
            $upload->process($month_folder);


            if($upload->processed){
                $names[]=array(
                    'key' => uniqid(),
                    'upload_path' => str_replace('../', '', $upload->file_dst_path.$upload->file_dst_name),
                    'img' => 'public/css/img/file_icon.png'
                );
            }else{
                //$upload->error;
                $array['type_error']=true;
            }


        }else{
            //echo $upload->error;
            $array['type_error']=true;
        }

        unset($upload);


    }


    echo json_encode($names);

}else {
    header("location: ../index.php");
}
