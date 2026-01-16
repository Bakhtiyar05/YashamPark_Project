<?php

if(!defined("check")){exit;}

class setting extends Controller{
    public function index(){

        $setting=$this->loadModel("Setting");

        $this->data=array(
          'system_languages' => $setting->getSystemLanguages()
        );

        //update system language
        if(isset($_POST['update_system_lang'])){
            if(!$this->validate->checkToken($_POST['lang_token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $setting->updateSystemLanguge();

            header("location: ".BASE_URL."/?cont=setting&act=all&lang_success=1");
        }

        $this->render(array("setting/all"));
    }
}