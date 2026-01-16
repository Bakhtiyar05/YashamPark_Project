<?php

if(!defined("check")){exit;}

class Category extends Controller{

    //all category
    public function index(){
        $model=$this->loadModel("Category");
        $this->data=array(
            'cats_options' => $model->catOptions(),
            'cats_nestable' => $model->catNestable()
        );

        //insert new cat
        if(isset($_POST['insert'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $model->addCategory();
            header("location: ".BASE_URL."/?cont=category&act=all&type=".$_GET['type']);
        }


        //update cat
        if(isset($_POST['update'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $model->updateCategory();
            header("location: ".BASE_URL."/?cont=category&act=edit&type=".$_GET['type']."&id=".$_GET['id']."&success=1");
        }

        switch($_GET['act']){
            case "edit":
                $page="edit";
                $this->data['cat']=$model->getCat();
                break;

            default :
                $page="all";
                break;
        }

        $this->render(array("category/".$page, "category/nestable"));
    }

}