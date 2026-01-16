<?php

if(!defined("check")){exit;}

class post extends Controller{
    public function index(){
        $model=$this->loadModel("Post");

        $settings=$model->getSettings();
        $settings_opt=json_decode($settings->options);

        $data=array(
            'settings' => $settings
        );

        if(in_array(ACT, array('edit', 'add'))){
            $data['authors'] = $model->getAuthors();
            $data['childs'] = $model->getChilds();
            $data['post_data'] = $model->getPost();

            if($settings->parent != 0){
                $data['parents'] = $model->getParents();
                $data['parentName'] = $model->getParentName();
            }

            if($settings->parent2 != 0){
                $data['parents2'] = $model->getParents2();
                $data['parentName2'] = $model->getParentName2();
            }

            if($settings->parent3 != 0){
                $data['parents3'] = $model->getParents3();
                $data['parentName3'] = $model->getParentName3();
            }

            if($settings_opt->category){
                $data['categories'] = $model->getCategories();
            }

        }



        $this->data=$data;



        //insert new post
        if(isset($_POST['insert'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

           $id=$model->insertPost();

            header("location: ".BASE_URL."/?cont=post&act=edit&type=".$_GET['type']."&id=$id&success=1");
        }


        //update post
        if(isset($_POST['update'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $model->updatePost();

            header("location: ".BASE_URL."/?cont=post&act=edit&type=".$_GET['type']."&id=".$_GET['id']."&success=1");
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


        $this->render(array("post/".$page));
    }
    
    public function getMetas($type, $rel, $key){
        $model=$this->loadModel("Post");
        
        return $model->getMetas($type, $rel, $key);
    }


}
