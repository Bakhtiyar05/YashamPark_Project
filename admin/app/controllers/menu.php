<?php

if(!defined("check")){exit;}

class menu extends Controller{

    public function index(){
        $model=$this->loadModel("Menu");
        $menu=$model->getMenu();

        /*echo '<pre>';
        print_r($menu);*/

        $get_menu_rel_type=$menu[0]->rel_type;
        $get_menu_rel_id=$menu[0]->rel_id;

        $menu_type=$this->loadModel("MenuType");
        $menu_rel_options="";
        $menu_lable_title="";
        $menu_lable_small_title="";
        //get menu rel options
        if($get_menu_rel_type==1){
            $menu_lable_title=$this->langs['cat_2'];
            $menu_lable_small_title=$this->langs['choose_cat'];
            $menu_rel_options=$menu_type->getCategoryOption($get_menu_rel_id);

        }elseif($get_menu_rel_type==2){
            $menu_lable_title=$this->langs['post'];
            $menu_lable_small_title=$this->langs['choose_post'];
            $menu_rel_options=$menu_type->getPostOption($get_menu_rel_id);

        }elseif($get_menu_rel_type==6){
            $menu_lable_title=$this->langs['page'];
            $menu_lable_small_title=$this->langs['choose_page'];
            $menu_rel_options=$menu_type->getPagesOptions($get_menu_rel_id);
        }

        $this->data=array(
            'menu_options' => $model->menuOptions(),
            'menu' => $menu,
            'menu_lable_title' => $menu_lable_title,
            'menu_lable_small_title' => $menu_lable_small_title,
            'menu_rel_options' =>$menu_rel_options,
            'menu_nestable' => $model->menuNestable(0, $this->permission_list)
        );

        //insert new cat
        if(isset($_POST['insert'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $model->addMenu();
            header("location: ".BASE_URL."/?cont=menu&act=all&type=".$_GET['type']);
        }


        //update cat
        if(isset($_POST['update'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $model->updateMenu();
            header("location: ".BASE_URL."/?cont=menu&act=edit&type=".$_GET['type']."&id=".$_GET['id']."&success=1");
        }



        switch($_GET['act']){
            case "edit":
                $page="edit";
                break;

            default :
                $page="all";
                break;
        }


        $this->render(array("menu/$page", "menu/nestable"));
    }
}