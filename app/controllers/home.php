<?php

if(!defined('check')){exit;}

class HomeController extends Controller{

    public function index(){

        $post_model=$this->loadModel('Post');
        $category_model=$this->loadModel("Category");


		
        $this->data=$this->arrayToObject(array(
            'home_page' => true,
            'sliders' => $post_model->getPosts(7, 10, false)->data,
            'general_info' => $post_model->getPosts(23, 10, false)->data,
            'partners' => $post_model->getPosts(21, 10, false)->data,
            'apartments' => $post_model->getPosts(10, 10, false)->data,
            'superiority' => $post_model->getPosts(24, 10, false)->data,
            'welcome_info' => $post_model->getPostById(2),
            'explore_info' => $post_model->getPostById(7),
            'buy_or_sell' => $post_model->getPostById(8),
        ));


        $this->render(array('template/header', 'home/index', 'template/footer'));
    }
}

?>
