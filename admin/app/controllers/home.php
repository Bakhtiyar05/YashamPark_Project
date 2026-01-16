<?php
if(!defined("check")){exit;}

class Home extends Controller{
    public function index(){
        $model=$this->loadModel("Home");

        $this->data=array(
            'site_data' => $model->getSiteData()
        );

        $this->render(array("home/index"));
    }
}