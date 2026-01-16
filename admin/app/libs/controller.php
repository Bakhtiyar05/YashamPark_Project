<?php

if(!defined("check")){exit;}

class Controller{
    public $data;
    public $langs;
    public $page;
    public $validate;
    public $menu_opt;
    public $lang_id;
    public $field_text;
    public $field_key;
    public $field_value;
    public $field_json;
    public $sytem_language;


    public function __construct(){
        $this->db=DB::getInstance();

        $this->validate=new Validate();

        $this->sytemLanguage();

        //$this->deleteCookie();

        if (isset($_COOKIE['user_id'])){
            $this->permission_list=$this->getUserPermissionList();
        }


        require_once "./app/langs/".$this->sytem_language->slug.".php";
    }

    public function getUserPermissionList(){
        $id=$_COOKIE['user_id'];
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

    public function getValueFromArray($array, $id, $key){
        return (!empty($array) && array_key_exists($id, $array)) ? $array[$id]->{$key} : null;
    }


    public function sytemLanguage(){
        $system_lang='system_lang';

        //if(is_null(Cache::getCache($system_lang))){

            $q=$this->db->prepare("SELECT `id`, `slug`, `title` FROM `".LANGUAGES."` WHERE `cms_default`=1 AND `status`=1");
            $q->execute();
            $data=$q->fetch();

            //Cache::Make($system_lang, $data);
        //}

        $this->sytem_language=$data; //Cache::getCache($system_lang);
    }

    public function getUser(){
        $user=$this->loadModel("User");
        return $user->getUser();
    }

    public function makeThumb($img, $save_path, $width=false, $height=false, $watermark=false, $prefix=false){
        require_once '../app/libs/class.upload.php';

        $thumb = new Upload($img);
        $thumb->image_resize          = true;

        if($width && $height){
            $thumb->image_x         = $width;
            $thumb->image_y         = $height;

        }elseif($width){
            $thumb->image_x         = $width;
            $thumb->image_ratio_y         = true;

        }elseif ($height){
            $thumb->image_y         = $height;
            $thumb->image_ratio_x         = true;
        }

        if($prefix){
            $thumb->file_name_body_pre = $prefix;
        }


        $thumb->file_overwrite = true;
        $thumb->process($save_path);

        unset($thumb);
    }

    public function menus($id=false){
        $id_=($id) ? " `id`=:id AND `status`!='2' " : " `status`!='2'  AND `id`>5";


        $q=$this->db->prepare("SELECT * FROM `".SETTINGS."` WHERE ".$id_." ORDER BY `order` ASC");

        if ($id){
            $q->bindParam(':id', $id, PDO::PARAM_INT);
        }

        $q->execute();

        return $q->fetchAll();
    }


    private function noPage($file){
       exit("<center>PAGE NOT FOUND: <b>$file</b></center>");
    }

    public function render($pages=array(), $user_page=false, $fields=false) {
        if(!$user_page){
            require_once VIEWS."template/header.php";
        }

        foreach($pages as $key => $value){
            if($value!=null){
                $file=VIEWS.$value.'.php';
                if(file_exists($file)){

                    if($fields){
                        require $file;
                    }else{
                        require_once $file;
                    }

                }else{
                    $this->noPage($file);
                }
            }
        }

        if(!$user_page){
            require_once VIEWS."template/footer.php";
        }
    }

    public function sha512($string){
        if (CRYPT_SHA512 != 1) {
            exit('Hashing mechanism not supported.');
        }

        return hash("sha512", $string);
    }

    public function loadModel($modelName){
        $file=MODELS.strtolower($modelName).'.php';
        if(file_exists($file)){
            require_once $file;
            $class=$modelName."Model";
            if(class_exists($class)){
                return new $class();
            }
        }else{
            $this->noPage($file);
        }
    }

    public function load_css($files=array()){
        $css="";
        foreach($files as $key => $value){
            $file="/css/".$value.".css";
            if(file_exists("public".$file)){
                $css .="<link rel='stylesheet' type='text/css' href='".PUBLIC_URL.$file."' />";
            }else{
                $this->noPage($file);
            }
        }

        return $css;
    }

    public function load_js($files=array()){
        $js="";
        foreach($files as $key => $value){
            $file="/js/".$value.".js";
            if(file_exists("public".$file)){
                $js .="<script type='text/javascript' src='".PUBLIC_URL.$file."'></script>";
            }else{
                $this->noPage($file);
            }
        }

        return $js;
    }

    public function createCookie($names=array(), $time=false){
        $time=($time) ? LONG_COOKIE : SMALL_COOKIE;
        $date=new DateTime("+".$time);
        $date=$date->getTimestamp();

        foreach($names as $key => $value){
            setcookie($key, $value, $date, "/", null, null, true);
        }
    }

    public function deleteCookie($cookie=false){
        $date=new DateTime("-".LONG_COOKIE);
        $date=$date->getTimestamp();

        $not_delete=array('CURRENT_CURRENCY', 'CURRENCY_2', 'CURRENCY_3');

        if(!empty($cookie) && is_array($cookie)){

            foreach($cookie as $key => $value){

                if (!in_array($value, $not_delete)){
                    unset($_COOKIE[$value]);
                    setcookie($value, "", $date, "/", null, null, true);
                }
            }


        }else{
            if(!in_array($cookie, $not_delete)){
                setcookie($cookie, "", $date, "/", null, null, true);
            }

        }
    }



    public function objectToArray($object) {
        if(is_object($object)) {
            return get_object_vars($object);
        }
        if(is_array($object)) {
            return array_map(__FUNCTION__, $object); 
        } else {
            return $object;
        }
    }

    public function post_date($date, $time=false){
        $date_time=explode(" ", $date);
        $explode=explode("-", $date_time[0]);
        $a='';
        if($time){
            $a=' '.$date_time[1];
        }

        return $explode[2].".".$explode[1].".".$explode[0].$a;
    }

    public function langList(){
        $lang_list='lang_list';


            $stmt=$this->db->prepare("
            SELECT `id`, `title`, `slug`, `default` FROM `languages` AS `l` WHERE l.`status`!=2
            ORDER BY l.`order` ASC
        ");
            $stmt->execute();
           return $data= $stmt->fetchAll();

    }
    
    /* Admin permission */
    public function getSettingList(){
        $setting_list='setting_list';

       // if(is_null(Cache::getCache($setting_list))){

            $q =$this->db->prepare("SELECT `id`, `title` FROM `".SETTINGS."` WHERE `status`!=2");
            $q->execute();

            $data=$q->fetchAll();

            //Cache::Make($setting_list, $data, 100000);
        //}

        $this->sytem_language=$data; //Cache::getCache($setting_list);


    }
}
