<?php

if(!defined("check")){exit;}

class Bootstrap{
    private $db;
    private $controller;
    private $method;
    private $id;

    public function __construct(){
        $this->db=DB::getInstance();
        $this->getParam();

        if(!isset($_COOKIE['login']) || !isset($_COOKIE['hash']) || !$this->checkUser()){
            require_once CONTROLLERS."user.php";
            $this->controller=new User();
            $this->controller->login();
            exit;
        }

        if(isset($this->controller) && $this->controller!="home"){
            $file=CONTROLLERS.$this->controller.".php";
            if(file_exists($file)){
                require_once $file;
                if(class_exists($this->controller)){
                    $cont=new $this->controller();
                    $cont->index();

                }else{
                    $this->showError($this->controller." class");
                }
            }else{
                $this->showError($file." file");
            }
        }else{
            require_once CONTROLLERS."home.php";
            $this->controller=new Home();
            $this->controller->index();
        }
    }

    private function getParam(){
        $this->controller=(isset($_GET['cont'])) ? $_GET['cont'] : null;
        $this->method=(isset($_GET['act'])) ? $_GET['act'] : null;
        $this->id=(isset($_GET['id'])) ? $_GET['id'] : null;
    }

    private function showError($message){
        exit($message."  not exits");
    }

    private function checkUser(){
        $hash=$_COOKIE['hash'];

        $q=$this->db->prepare("SELECT `a`.`hash`
            FROM `".ADMINS."` AS `a`
            WHERE a.hash=:hash AND a.status='1'
        ");
        $q->bindParam(':hash', $hash, PDO::PARAM_STR);
        $q->execute();

        if($q->rowCount()==1){
            return true;
        }else{
            $date=new DateTime("-".LONG_COOKIE);
            $date=$date->getTimestamp();

            foreach($_COOKIE as $key => $value){
                unset($_COOKIE[$key]);
                setcookie($key, "", $date, "/", null, null, true);
            }
            return false;
        }
    }
}
