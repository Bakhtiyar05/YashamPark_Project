<?php

if(!defined('check')){exit;}

class Model{
    protected $stmt;
    protected $lang_id;
    protected $lang_slug;
    protected $slug;
    private static $instance = NULL;

    private function __construct($lang_id, $lang_slug, $slug)
    {

        $this->lang_id = (int)$lang_id;
        $this->lang_slug = $lang_slug;
        $this->slug = $slug;
    }

    private function __clone() {}

    public static function getInstance($lang_id, $lang_slug, $slug)
    {
        if(is_null(self::$instance)){
            self::$instance=new Model($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }

    public  function returnData($data, $type="plural"){


        if(!empty($data)){
            $array=array();

            if($type=="plural"){

                foreach($data as $k => $v){
                    $array[]=$this->arr($v);
                }

            }else{
                $array=$this->arr($data);
            }


            return ($type=="plural") ? $array : (object)$array;
        }

        return null;
    }

    private function replaceSource($data){
        if( (is_array($data) || is_object($data) ) && !empty((array)$data)){

            $array=array();
            foreach ((array)$data as $k => $v){
                $array[$k] =  $this->replaceSource($v);
            }

            return (object)$array;

        }else{
            return !empty($data) ? str_replace(array(APP_PRE, '../', 'uploads/', '\\'), array(BASE_URL.'/uploads', '', BASE_URL.'/uploads/', '/'), $data) : $data;
        }

    }

    //private methods
    private function arr($v){
        if (isset($v->id)){
            $json=json_decode($this->getOptions($v->type)->options, true);
            $page=$json['templates'][$v->template]['key']  ?? '';
            $template=($v->template!=0 && $json['template']) ? "pages/".$page : "posts/".$v->s_slug;

            return array(
                'id' => $v->id,
                'type' => $v->type,
                'date' => $v->created_at,
                'parent' => $v->parent ?? 0,
                'parent_name' => $v->parent_name ?? '',
                'template' => $template,
                'author_id' => $v->author_id ?? '',
                'author_name' => $v->author_name ?? '',
                'author_image' => (!empty($v->author_image)) ? self::replaceSource($v->author_image) : null,
                'view' => $v->view,
                'title' => $v->title,
                'featured' => (!empty($v->featured)) ? $this->replaceSource($v->featured) : null,
                'post_file' => (!empty($v->post_file)) ? $this->replaceSource($v->post_file) : null,
                'link' => BASE_URL."/".$this->lang_slug.$v->slug,
                'slug' => $v->slug,
                'content' => !empty($v->content) ? str_replace(["<table ", "</table>"], ["<div class=\"full table_box_swipe\"><table ", "</table></div>"], $this->replaceSource($v->content)) : $v->content,
                'excerpt' => $v->excerpt,
                'metas' => $this->makeMetas($v->type, $v->id, $json),
                'categories' => (!empty($v->cat_title)) ? $this->makeCategory(explode(",", $v->cat_title), explode(",", $v->cat_content), explode(",", $v->cat_slug), explode(",", $v->cat_ids)) : ""
            );
        }

        return null;
    }


    private function getOptions($id){
        $db=DB::getInstance();
        $stmt=$db->prepare("            
           SELECT * FROM `settings` AS `s` WHERE s.`status`='1' AND s.id=:id
        ");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $data=$stmt->fetch();

        return $data;
    }

    private function makeMetas($type, $rel, $json){
        $array=array();

        $db=DB::getInstance();
        $stmt=$db->prepare("            
           SELECT `key`, `value` FROM `metas` AS `m` WHERE m.type=:nov AND m.rel=:rel 
            AND m.`status` IN(1,3)
        ");
        $stmt->bindParam(':nov', $type, PDO::PARAM_INT);
        $stmt->bindParam(':rel', $rel, PDO::PARAM_INT);
        $stmt->execute();
        $data=$stmt->fetchAll();

        if(!empty((array)$data)){
            foreach($data as $k => $v){
                @$key=$json['custom_fields'][$v->key]['key'];
                @$field_type=$json['custom_fields'][$v->key]['type'];

                if(isset($json['custom_fields'][$v->key]['status']) && isset($json['fields'])){

                    if ( in_array($field_type, array('text', 'textarea', 'gallery') ) ){
                        $array[$key]=$v->value;

                        if($json['custom_fields'][$v->key]['json']){
                            $array[$key]=$this->replaceSource(json_decode($v->value));
                        }

                    }elseif($json['custom_fields'][$v->key]['json']){
                        $array[$key]=$this->replaceSource(json_decode($v->value));

                    }else{
                        $array[$key]=$this->replaceSource($v->value);
                    }
                }
            }

            return (object)$array;
        }
        return null;
    }

    private function makeCategory($titles=array(), $contents=array(), $slugs=array(), $ids=array()){
        $array=array();
        foreach($titles as $k => $v){
            $array[]=array(
                'id' => $ids[$k],
                'title' => $v,
                'content' => $contents[$k] ?? '',
                'link' => BASE_URL."/".$this->lang_slug.$slugs[$k],
                'slug' => $slugs[$k]
            );
        }
        return $array;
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

        if($cookie){
            setcookie($cookie, "", $date, "/", null, null, true);
        }else{
            foreach($_COOKIE as $key => $value){
                unset($_COOKIE[$key]);
                setcookie($key, "", $date, "/", null, null, true);
            }
        }
    }




}
