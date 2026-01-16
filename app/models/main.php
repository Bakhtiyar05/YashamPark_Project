<?php

if(!defined("check")){exit;}

class MainModel{
    private $db=NULL;
    private $lang_id;
    private $lang_slug;
    private $slug;

    private static $instance = NULL;

    private function __construct($lang_id, $lang_slug, $slug){
        $this->db=DB::getInstance();

        $this->lang_id=$lang_id;
        $this->lang_slug=$lang_slug;
        $this->slug=$slug;
    }

    private function __clone() {}

    public static function getInstance($lang_id, $lang_slug, $slug)
    {
        if(is_null(self::$instance)){
            self::$instance=new MainModel($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }

    public function getLangList(){
        $stmt=$this->db->prepare("
            SELECT `id`, `title`, `slug` FROM `languages` WHERE `site`='1'  AND `status`='1'
        ");

        $stmt->execute();
        $data=$stmt->fetchAll();

        $array=array();
        foreach($data as $k => $v){
            $sl=(!empty(SLUG) && SLUG!=DEF_LANG) ? $v->slug.'/'.SLUG : null;
            $sl=(DEF_LANG==$v->slug) ? str_replace($v->slug.'/', '', $sl) : $sl;

            $array[]=array(
                'id' => $v->id,
                'title' => $v->title,
                'slug' => $v->slug,
                'link' => BASE_URL."/".$sl,
                'active' => ($v->slug==$this->lang_slug) ? true : false
            );
        }

        return $this->arrayToObject($array);
    }

    public function menus($type=1, $sub=0){

        $stmt=$this->db->prepare("            
           SELECT
                m.id, m.type, m.sub, m.rel_type, m.rel_id, m.`order`, m.featured,       
                tr.title, tr.content,
                (CASE
                WHEN m.rel_type='1' THEN
                                c_slug.slug
                WHEN m.rel_type IN(2,6) THEN
                        p_slug.slug
                ELSE
                tr.content
                END) AS `slug`
                FROM `menus` AS `m` INNER JOIN `menus_translate` AS `tr`
                ON m.type=:nov AND m.sub=:sub  AND tr.menu_id=m.id AND tr.lang=:lang AND m.`status`='1' AND tr.`status`='1'
                LEFT JOIN `category` AS `c` ON c.id=m.rel_id AND  c.`status`='1'
                LEFT JOIN `slugs` AS `c_slug` ON c_slug.type='1' AND c_slug.rel=c.id AND c_slug.lang=:lang AND c_slug.`status`='1' 
                LEFT JOIN `posts` AS `p` ON p.id=m.rel_id AND p.`status`='1'
                LEFT JOIN `slugs` AS `p_slug` ON p_slug.rel=p.id AND p_slug.type=p.type AND p_slug.lang=:lang AND p_slug.`status`='1' 
                GROUP BY m.id
                ORDER BY m.`order` ASC
        ");
        $stmt->bindParam(':nov', $type, PDO::PARAM_INT);
        $stmt->bindParam(':sub', $sub, PDO::PARAM_INT);
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->execute();
        $data=$stmt->fetchAll();

        return $this->getMenus($data, $type, $sub);
    }

    private function getMenus($data, $type, $sub=0){
        if(!empty((array)$data)){
            $array=array();

            foreach($data as $k => $v){
                $request_uri=SERVER_TYPE.'://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
                $link=BASE_URL."/".$this->lang_slug.$v->slug;
                if(!empty($v->slug) && (($request_uri==$link) || $v->slug==$request_uri)){$active=true;}else{$active=false;}
                $array[]=array(
                    'id' => $v->id,
                    'rel_type' => $v->rel_type,
                    'rel_id' => $v->rel_id,
                    'title' => $v->title,
                    'content' => $v->content,
                    'link' => ($v->rel_type==3) ? $v->slug : $link,
                    'active' => $active,
                    'featured' => (!empty($v->featured)) ? $this->replaceSource($v->featured) : null,
                    'subs' => $this->menus($type, $v->id)
                );
            }

            return $this->arrayToObject($array);
        }

        return null;
    }

    //get site setting
    public function setting(){
        $stmt=$this->db->prepare("            
           SELECT * FROM `settings` AS `s` WHERE s.`status`='1' AND s.id=:id
        ");
        $id=3;
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $data=$stmt->fetch();

        $json=json_decode($data->options, true);

        $setting=new stdClass();

        $setting->title=$json['title'][$this->lang_id];
        $setting->description=$json['description'][$this->lang_id];
        $setting->keywords=$json['keywords'][$this->lang_id];
        $setting->google_index=$json['google_index'];

        return $setting;
    }

    /**/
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

    private function array_to_obj($array, $obj){
        foreach ($array as $key => $value){

            if (is_array($value)){
                $obj->$key = new stdClass();
                $this->array_to_obj($value, $obj->$key);
            }
            else{
                $obj->$key = $value;
            }
        }
        return $obj;
    }

    public function arrayToObject($array){
        $object= new stdClass();
        return $this->array_to_obj($array,$object);
    }

    private function replaceSource($data){
        if( (is_array($data) || is_object($data) ) && !empty((array)$data)){

            $array=array();
            foreach ((array)$data as $k => $v){
                $array[$k] =  $this->replaceSource($v);
            }

            return (object)$array;

        }else{
            return str_replace(array(APP_PRE, '../', 'uploads/', '\\'), array(BASE_URL.'/uploads', '', BASE_URL.'/uploads/', '/'), $data);
        }

    }

}