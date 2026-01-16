<?php

if(!defined("check")){exit;}

class UserModel extends MainModel{


    //crate hash
    public function sha512($string){
        if (CRYPT_SHA512 != 1) {
            exit('Hashing mechanism not supported.');
        }

        return hash("sha512", $string);
    }

    //get user data
    public function getUser(){
        $hash=$_COOKIE['hash'];

        $q=$this->db->prepare("SELECT * FROM `".ADMINS."` WHERE `hash`=:hash AND `status`='1'");
        $q->bindParam(':hash', $hash, PDO::PARAM_STR);
        $q->execute();

        return $q->fetch();
    }


    //get user data for edit
    public function getUserEditData(){
        $id=ID;
        $q=$this->db->prepare("SELECT * FROM `".ADMINS."` WHERE `id`=:id AND `status`!='2'");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetch();
    }


    public function getMenus(){


        $q=$this->db->prepare("SELECT `id`, `title` FROM `settings` WHERE `status`!=2 AND `id`!=3 ORDER BY `order` ASC");
        $q->execute();

        return $q->fetchAll();
    }

    public function getUserPermissionList(){
        $id=ID;
        $array=[];



        $q=$this->db->prepare("SELECT `id`, `menu_id`, `view`, `add`, `edit`, `delete` FROM `admin_permission` WHERE `admin_id`=:id");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();
        $data=$q->fetchAll();

        foreach ($data as $k => $v){
            $array[$v->menu_id]=[
                'view' => $v->view,
                'add' => $v->add,
                'edit' => $v->edit,
                'delete' => $v->delete,
            ];
        }

        return $array;
    }

    //add new user
    public function addUser(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $status=($status==1) ? 1 : 0;
        $pass=$this->sha512($password);
        $img= $this->featured($avatar);
        $hash=$this->sha512($name.$surname.$email);

        $q=$this->db->prepare("INSERT INTO `".ADMINS."` SET 
            `username`=:username, `password`=:password, `name`=:name_, `surname`=:surname,
            `email`=:email, `avatar`=:avatar, `register_date`='".DATE_TIME."', `hash`=:hash, `status`=:status");
        $q->bindParam(':username', $username, PDO::PARAM_STR);
        $q->bindParam(':password', $pass, PDO::PARAM_STR);
        $q->bindParam(':name_', $name, PDO::PARAM_STR);
        $q->bindParam(':surname', $surname, PDO::PARAM_STR);
        $q->bindParam(':email', $email, PDO::PARAM_STR);
        $q->bindParam(':avatar', $img, PDO::PARAM_STR);
        $q->bindParam(':hash', $hash, PDO::PARAM_STR);
        $q->bindParam(':status', $status, PDO::PARAM_INT);
        $q->execute();

        $admin_id=$this->db->lastInsertId();

        $p=$this->db->prepare("INSERT INTO `admin_permission` SET 
                `admin_id`=:admin_id, `menu_id`=:menu_id, `view`=:view_, `add`=:add_, `edit`=:edit_, `delete`=:delete_, 
                `add_date`='".DATE_TIME."', `status`=:status
                ");

        foreach ($menu_ids as $k => $v){

            $view=(isset($check_view[$v])) ? 1 : 0;
            $add=(isset($check_add[$v])) ? 1 : 0;
            $edit=(isset($check_edit[$v])) ? 1 : 0;
            $delete=(isset($check_delete[$v])) ? 1 : 0;


            $p->bindParam(':admin_id', $admin_id, PDO::PARAM_INT);
            $p->bindParam(':menu_id', $v, PDO::PARAM_INT);
            $p->bindParam(':view_', $view, PDO::PARAM_INT);
            $p->bindParam(':add_', $add, PDO::PARAM_INT);
            $p->bindParam(':edit_', $edit, PDO::PARAM_INT);
            $p->bindParam(':delete_', $delete, PDO::PARAM_INT);
            $p->bindParam(':status', $status, PDO::PARAM_INT);
            $p->execute();
        }

        return $admin_id;
    }

    //update user info
    public function updateUser(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $status=($status==1) ? 1 : 0;
        $id=ID;
        $img= $this->featured($avatar);

        $pass=((!empty($password) && !empty($password_2)) && ($password==$password_2)) ? $this->sha512($password) : $this->getUser()->password;

        $this->db->beginTransaction();

        $q=$this->db->prepare("UPDATE `".ADMINS."` SET 
            `username`=:username, `password`=:password, `name`=:name_, `surname`=:surname,
            `email`=:email, `avatar`=:avatar,  `status`=:status WHERE `id`=:id ");
        $q->bindParam(':username', $username, PDO::PARAM_STR);
        $q->bindParam(':password', $pass, PDO::PARAM_STR);
        $q->bindParam(':name_', $name, PDO::PARAM_STR);
        $q->bindParam(':surname', $surname, PDO::PARAM_STR);
        $q->bindParam(':email', $email, PDO::PARAM_STR);
        $q->bindParam(':avatar', $img, PDO::PARAM_STR);
        $q->bindParam(':status', $status, PDO::PARAM_INT);
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();


        $this->db->commit();


        $del=$this->db->prepare("DELETE FROM `admin_permission` WHERE `admin_id`=:admin_id");
        $del->bindParam(':admin_id', $id, PDO::PARAM_INT);
        $del->execute();



        $p=$this->db->prepare("INSERT INTO `admin_permission` SET 
                `admin_id`=:admin_id, `menu_id`=:menu_id, `view`=:view_, `add`=:add_, `edit`=:edit_, `delete`=:delete_, 
                `add_date`='".DATE_TIME."', `status`=:status
                ");



        foreach ($menu_ids as $k => $v){

            $view=(isset($check_view[$v])) ? 1 : 0;
            $add=(isset($check_add[$v])) ? 1 : 0;
            $edit=(isset($check_edit[$v])) ? 1 : 0;
            $delete=(isset($check_delete[$v])) ? 1 : 0;


            $p->bindParam(':admin_id', $id, PDO::PARAM_INT);
            $p->bindParam(':menu_id', $v, PDO::PARAM_INT);
            $p->bindParam(':view_', $view, PDO::PARAM_INT);
            $p->bindParam(':add_', $add, PDO::PARAM_INT);
            $p->bindParam(':edit_', $edit, PDO::PARAM_INT);
            $p->bindParam(':delete_', $delete, PDO::PARAM_INT);
            $p->bindParam(':status', $status, PDO::PARAM_INT);
            $p->execute();
        }


        return true;
    }


    //check username
    public function checkUsername($username, $id, $edit=false, $count=0){
        $this->single_row=false;

        if($edit=='true'){
            $q=$this->db->prepare("SELECT `id`, `username` FROM `".ADMINS."` WHERE
            `id`!=:id AND `username`=:username");
            $q->bindParam(':id', $id, PDO::PARAM_INT);
            $q->bindParam(':username', $username, PDO::PARAM_STR);
            $q->execute();

        }else{
            $q=$this->db->prepare("SELECT `id`, `username` FROM `".ADMINS."` WHERE
             `username`=:username");
            $q->bindParam(':username', $username, PDO::PARAM_STR);
            $q->execute();
        }


        if($q->rowCount() > 0){
            $count++;

            for($i=0; $i<$count; $i++){
                $username=str_replace(array($i), array(""), $username);
            }

            $username=$username."-".$count;

            return $this->checkUsername($username, $id, $edit, $count);
        }else{
            return $username;
        }
    }

    //get all active user
    public function getUsers(){

        $q=$this->db->prepare("SELECT * FROM `".ADMINS."` WHERE `status`!='2'");
        $q->execute();

        return $q->fetchAll();
    }

    //delete user
    public function deleteUser($id){
        $this->db->beginTransaction();

        $q=$this->db->prepare("UPDATE `".ADMINS."` SET `status`=2 WHERE `id`=:id");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();


        $this->db->commit();
    }

    //get settings
    public function getSettings(){
        $q=$this->db->prepare("SELECT * FROM `".SETTINGS."` WHERE `id`='2'");
        $q->execute();

        return $q->fetch();
    }


    //user login
    public function login($username, $password){


        $pass=$this->sha512($password);

        $q=$this->db->prepare("SELECT `id`, `name`, `surname`, `password` AS `x`, `avatar`, `hash` FROM `".ADMINS."` WHERE 
            `username`=:username AND `password`=:password AND `status`='1'");
        $q->bindParam(':username', $username, PDO::PARAM_STR);
        $q->bindParam(':password', $pass, PDO::PARAM_STR);
        $q->execute();

        return ($q->rowCount()==1) ? $q->fetch() : false;
    }


    //get user hash
    public function getUserHash($userId){
        $q=$this->db->prepare("SELECT `hash` FROM `".ADMINS."`
         WHERE `id`=:id AND `status`='1'");
        $q->bindParam(':id', $userId, PDO::PARAM_INT);
        $q->execute();

        return $q->fetch();
    }

}
