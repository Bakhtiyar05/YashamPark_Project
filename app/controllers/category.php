<?php

if(!defined("check")){exit;}

class CategoryController extends Controller{

    public function index(){
        $post_model=$this->loadModel('Post');
        $category_model=$this->loadModel('Category');
        $this->post=$this->arrayToObject($category_model->categoryData());
        $posts=$category_model->postByCategory(LIMIT, true);




        $total=$posts->total;
        $ceil=ceil($total / LIMIT);


        $data=array(
            'posts' => $posts->data,
            'posts_total' => $total,
            'pagination_ceil' => $ceil,
            'categories' => true,
            'partners' => $post_model->getPosts(21, 10, false)->data,
        );

        $this->data=$this->arrayToObject($data);


        $this->render(array('template/header', 'categories/'.$this->post->template, 'template/footer'));
    }
}
