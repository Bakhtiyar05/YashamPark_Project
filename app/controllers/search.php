<?php

if(!defined('check')){exit;}

class SearchController extends Controller{

    public function index(){
        $this->post=new stdClass();
        $this->post->title=$this->translate->axtaris;

        $q=$this->validate->cleanXSS($_GET['q']);

        $search_model=$this->loadModel('Search');
        $post_model=$this->loadModel("Post");
        $category_model=$this->loadModel('Category');

        $qq=(isset($_GET['q'])) ? $_GET['q'] : '';

        $results=$search_model->search($qq);

        $total=$results->total;
        $ceil=ceil($total / LIMIT);

        $this->data=$this->arrayToObject(array(
            'posts' => $results->data,
            'posts_total' => $total,
            'pagination_ceil' => $ceil,
            'q' => $q,
            'search' => true,
            'our_community' => $post_model->getPosts(14, 15, false)->data,
            'accelerate_program' => $post_model->getPostById(14),
        ));

        
        $this->render(array('template/header', 'search/index', 'template/footer'));
    }
}
