<?php

if(!defined("check")){exit;}

class User extends Controller {

    public function index(){

        //logout
        if($_GET['act']=="logout"){
            $this->deleteCookie(array('hash', 'login'));
            header("location: ".BASE_URL."/");
        }


        $model=$this->loadModel("User");

        $data=array(
            'settings' => $model->getSettings(),
            'user_id' => $model->getUser()->id,
        );

        if (ACT=='edit'){
            $data['user_data'] = $model->getUserEditData();
            $data['permission_list'] = $model->getUserPermissionList();
        }

        if (ACT=='all'){
            $data['all_users'] = $model->getUsers();
        }

        if (in_array(ACT, array('add', 'edit'))){
            $data['menus']=$model->getMenus();
        }



        $this->data=$data;

        //insert new post
        if(isset($_POST['insert'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            $id=$model->addUser();

            header("location: ".BASE_URL."/?cont=user&act=edit&id=$id&success=1");
        }


        //update post
        if(isset($_POST['update'])){
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }
            $model->updateUser();

            if( (!empty($_POST['password']) && !empty($_POST['password_2'])) && ($_POST['password']==$_POST['password_2']) ){
                $this->deleteCookie(array('hash', 'login'));
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }

            header("location: ".BASE_URL."/?cont=user&act=edit&id=".$_GET['id']."&success=1");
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

        $this->render(array("user/".$page));
    }


    public function login(){
        
        if(!empty($_COOKIE['login']) && !empty($_COOKIE['hash'])){
            header("location: ".BASE_URL."/"); exit;
        }

        $this->data=array(
            'login_message' => $this->checkLogin()
        );

        $this->render(array("user/login"), true);

    }

    private function checkLogin(){
        if(isset($_POST['login'])){
            @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
            if(!$this->validate->checkToken($_POST['token'])){
                header("location: ".BASE_URL."/?cont=user&act=logout"); exit;
            }


            $user_model=$this->loadModel("User");
            $check=$user_model->login($user, $pass);
            $alert=array();

            if(!empty($user) && !empty($pass)){
                if($check){
                    //echo '<pre>';
                    // print_r($check); exit;

                    $this->createCookie(array('login'=>$this->validate->createToken(), 'hash'=>$check->hash, 'user_id'=>$check->id),
                        (isset($remember)) ? true : false);

                        $alert['message']="Entering...";
                        $alert['title']='Success';
                        $alert['type']='success';
                        $alert['redirect']=true;

                        header("refresh:2; ".BASE_URL);

                }else{
                    $alert['message']="User name or password is not approved";
                    $alert['title']='Error';
                    $alert['type']='error';
                }

            }else{
                $alert['message']="Please input username and password";
                $alert['title']='Error';
                $alert['type']='error';
            }

            return $alert;

        }
    }

}
