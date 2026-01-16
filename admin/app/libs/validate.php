<?php

if(!defined("check")){exit;}

class Validate {
    private $token_words=array("salam", "sdjbwfwe", "sdjfvsdjfvduf247234723rdjfvbfdj", "234-=-1=-12321dwjkdhwiegfeu");

    public function createHash($string){
        return password_hash($string, PASSWORD_BCRYPT);
    }

    public function checkHash($string, $hash){
        return password_verify($string, $hash);
    }

    public function createToken(){
        return $this->createHash($this->token_words[rand(0, count($this->token_words)-1)]);
    }

    public function checkToken($hash){
        $return=false;
        foreach($this->token_words as $value){
            if($this->checkHash($value, $hash)){
                $return=true;
                break;
            }
        }

        return $return;
    }

    public function filter_input($name){
        $post=$_POST[$name];
        if(isset($post)){
            return htmlspecialchars($post, ENT_QUOTES, "UTF-8");
        }
    }

    public function filterGet($input){
        $search=array("`", "!", "#", "$", "%", "^", "&", "*", "(", ")", "-",  ".", ",", "?", "/", "[", "]", "{", "}", "|");
        $replace=array("", "", "", "", "", "", "", "", "", "", "", "", "", "",  "", "", "", "", "");
        $input=str_replace($search, $replace, $input);
        $input=trim($input);
        return filter_var($input, FILTER_SANITIZE_STRING);

    }

    /*public function filterGet($input){
        return $this->cleanXSS($input);
    }*/

    public function fillField($name, $email=false, $text_are=false){

        if(isset($_POST[$name])){
            if($email){
                return (filter_var($_POST[$name], FILTER_VALIDATE_EMAIL)) ? "value='".filter_var($_POST[$name], FILTER_VALIDATE_EMAIL)."'" : null;

            }elseif ($text_are){
                return filter_var($this->cleanXSS($_POST[$name]), FILTER_SANITIZE_STRING);
            }else{
                return "value='".filter_var($this->cleanXSS($_POST[$name]), FILTER_SANITIZE_STRING)."'";
            }
        }

        return null;
    }

    public function cleanXSS($data){
        // Fix &entity\n;
        $data = str_replace(array('&amp;','&lt;','&gt;'), array('&amp;amp;','&amp;lt;','&amp;gt;'), $data);
        $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
        $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
//        $search=array("`", "!", "#", "$", "%", "^", "&", "*", "(", ")", "-",  ".", ",", "?", "/", "[", "]", "{", "}", "|", "<", ">", "+", "-", "'", '"', ";", ":", '\\', "_", '&nbsp;');
//        $replace=array("", "", "", "", "", "", "", "", "", "", "", "", "", "",  "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "");
//        $data=str_replace($search, $replace, $data);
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

    public function jsonCleanDecode($json, $assoc = false, $depth = 512, $options = 0) {
        // search and remove comments like /* */ and //
        $json = preg_replace("#(/\*([^*]|[\r\n]|(\*+([^*/]|[\r\n])))*\*+/)|([\s\t]//.*)|(^//.*)#", '', $json);

        if(version_compare(phpversion(), '5.4.0', '>=')) {
            $json = json_decode($json, $assoc, $depth, $options);
        }
        elseif(version_compare(phpversion(), '5.3.0', '>=')) {
            $json = json_decode($json, $assoc, $depth);
        }
        else {
            $json = json_decode($json, $assoc);
        }

        return $json;
    }

}