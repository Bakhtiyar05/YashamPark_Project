<?php

if(!defined('check')){exit;}

class Bootstrap{
    private $db=NULL;
    private $lang_slug;
    private $slug;
    private $page=null;
    private $page2=null;
    private $slug2;
    private $controller;

    public function __construct(){




        $this->db=DB::getInstance();

        //check site status
        //$this->siteStatus();

        $this->splitUrl();

        $this->makeDefine();


        /**/


        if(
             isset($_GET['q'])  && $this->slug=='search')
        {
            define('SEARCH_SLUG', '?q='.$this->cleanXSS($_GET['q']));

            $this->callController('Search');


        }elseif(isset($this->slug)){
            $lang_slug=(is_null($this->lang_slug)) ? DEF_LANG : $this->lang_slug;

            $lang_id=$GLOBALS['LANG_LIST'][$lang_slug];

            if (in_array($this->slug, ['en', 'ru'])){
                header('location:'.BASE_URL);
                exit;
            }

            $q=DB::checkSlug($this->slug, $lang_id);


            if(!empty($q)){
                define('CURRENT_POST_TYPE', $q->type);
                define('CURRENT_POST_ID', $q->rel);

                if($q->type==1){
                    $this->controller='Category';

                }else{
                    $this->controller='Post';
                }

                $this->callController($this->controller);

            }else{
                //header('location:'.BASE_URL.'/404');
                //exit;
                //$this->homeCont();
            }

            



        }else{
            $this->homeCont();
        }
    }

    private function splitUrl(){
        if(isset($_GET['url'])){
            $url=rtrim($_GET['url']);
            //$url=filter_var($url, FILTER_SANITIZE_URL);
            $url=explode('/', $url);

            $multi_lang=true;

            $lang_list=$GLOBALS['LANG_LIST'];

            unset($lang_list[DEF_LANG]);

            if(isset($url[0]) &&  array_key_exists($url[0], $lang_list) && $multi_lang==true){
                $this->lang_slug=(isset($url[0]) && !is_numeric($url[0]) && !empty($url[0])) ? $url[0] : null;
                $this->slug=(isset($url[1]) && !empty($url[1])) ? trim($url[1]) : null;
                $this->slug2=(isset($url[2]) && !empty($url[2]) ) ? trim($url[2]) : null;
                $this->page=(isset($url[2]) && is_numeric($url[2]) && $url[2]>0 && !empty($url[2])) ? $url[2] : 1;
                $this->page2=(isset($url[3]) && !empty($url[3]) && is_numeric($url[3]) && $url[3]>0) ? trim($url[3]) : 1;

            }else{
                $this->lang_slug=null;
                $this->slug=(isset($url[0]) && !empty($url[0])) ? trim($url[0]) : null;
                $this->slug2=(isset($url[1]) && !empty($url[1]) ) ? trim($url[2]) : null;
                $this->page=(isset($url[1]) && is_numeric($url[1]) && $url[1]>0 && !empty($url[1])) ? $url[1] : 1;
                $this->page2=(isset($url[2]) && is_numeric($url[2]) && $url[2]>0 && !empty($url[2])) ? $url[2] : 1;
            }


        }
    }

    private function makeDefine(){
        define('LANG_SLUG', $this->lang_slug);
        define('SLUG', $this->slug);
        define('SLUG2', $this->slug2);
        define('PAGE', $this->page);
        define('PAGE2', $this->page2);
    }

    private function callController($controllerName){
        require_once CONTROLLERS.strtolower($controllerName).'.php';
        $contName=$controllerName.'Controller';
        $cont=new $contName();
        return $cont->index();
    }


    private function homeCont(){
        $this->callController('Home');
    }

    private function siteStatus(){
        $db=DB::getInstance();
        $stmt=$db->prepare("            
           SELECT `options` FROM `settings` WHERE `id`='3' AND `status`='1'
        ");
        $stmt->execute();
        $q=$stmt->fetch();

        $json=json_decode($q->options);
        if($json->status==0){
            require_once VIEWS.'template/underconstruction.php';
            exit;
        }

    }

    private function cleanXSS($data, $input=false){
        // Fix &entity\n;
        $data = str_replace(array('&amp;','&lt;','&gt;'), array('&amp;amp;','&amp;lt;','&amp;gt;'), $data);
        $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
        $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);

        if($input){
            $search=array("`", "!", "#", "$", "%", "^", "&", "*", "(", ")", "-",  ".", ",", "?", "/", "[", "]", "{", "}", "|", "<", ">", "+", "-", "'", '"', ";", ":", '\\', "_", '&nbsp;');
            $replace=array("", "", "", "", "", "", "", "", "", "", "", "", "", "",  "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "");
            $data=str_replace($search, $replace, $data);
        }

        $data=trim($data);
        $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');

        // Remove any attribute starting with "on" or xmlns
        $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

        // Remove javascript: and vbscript: protocols
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

        // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

        // Remove namespaced elements (we do not need them)
        $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);

        do{
            // Remove really unwanted tags
            $old_data = $data;
            $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
        }
        while ($old_data !== $data);

        // we are done...
        return htmlentities($data, ENT_QUOTES | ENT_HTML5, "UTF-8");
    }
}
