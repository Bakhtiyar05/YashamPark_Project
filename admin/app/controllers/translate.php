<?php

if(!defined("check")){exit;}

class translate extends Controller{
    public function index(){

        $post_model = $this->loadModel("Post");
        $translate_model = $this->loadModel("Translate");

        $this->data=array(
            'settings' => $post_model->getSettings(4),
            'tr_data' => $translate_model->getTranslate()
        );


        //insert new translate
        if(isset($_POST['insert'])){
            if(!DEVELOPER_MODE){header('location: '.BASE_URL); exit;}
            
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $id=$translate_model->addTranslate();

            header("location: ".BASE_URL."/?cont=translate&act=edit&id=$id&success=1");
        }

        //update translate
        if(isset($_POST['update'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $translate_model->updateTranslate();

            header("location: ".BASE_URL."/?cont=translate&act=edit&type=".$_GET['type']."&id=".$_GET['id']."&success=1");
        }

        //switch pages
        switch($_GET['act']){
            case 'add':
                $page='add';
                break;

            case 'edit':
                $page='edit';
                break;

            default:
                $page='all';
                break;
        }

        $this->render(array("translate/".$page));

    }

}
