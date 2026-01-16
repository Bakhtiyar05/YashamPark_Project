<?php

if(!defined("check")){exit;}

class Validate{
    private static $instance = NULL;
    private static $token_words=array("salam", "sdjbwfwe", "sdjfvsdjfvduf247234723rdjfvbfdj", "234-=-1=-12321dwjkdhwiegfeu");

    private function __construct(){}

    private function __clone() {}

    public static function getInstance()
    {
        if(is_null(self::$instance)){
            self::$instance=new Validate();
        }

        return self::$instance;
    }

    public static function createHash($string){
        return hash('sha512', $string); //password_hash($string, PASSWORD_BCRYPT);
    }

    public function checkHash($string, $hash){
        return (self::createHash($string) == $hash ) ? true : false; //password_verify($string, $hash);
    }

    public static function createToken($string=false){
        $string=($string) ? $string : self::$token_words[rand(0, count(self::$token_words)-1)];

        return self::createHash($string);
    }

    public function checkToken($hash, $string=false){
        if($string){
            if($this->checkHash($string, $hash)){
                return true;
            }
        }else{
            foreach(self::$token_words as $value){
                if($this->checkHash($value, $hash)){
                    return true;
                    break;
                }
            }
        }

        return false;
    }

    public function filterGet($input){
        return $this->cleanXSS($input);
    }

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


    public function jsonEncode($json){
        return json_encode($json, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
    }

    public function validateCaptcha(){
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.SECRET_KEY.'&response='.$_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);

        if($responseData->success){return true;}else{return false;}
    }

    public function validateCaptchaV3($response){
        $url='https://www.google.com/recaptcha/api/siteverify';

        $data=array(
            'secret' => SECRET_KEY,
            'response' => $response,
            'remoteip' => IP
        );

        $ch = curl_init();
        curl_setopt( $ch, CURLOPT_URL, $url );
        curl_setopt( $ch, CURLOPT_POST, true );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);

        $responseData=json_decode($result);

        return ($responseData->success) ? true : false;

    }


    public function getMimeType( $filename ) {
        $realpath = realpath( $filename );
        if ( $realpath
            && function_exists( 'finfo_file' )
            && function_exists( 'finfo_open' )
            && defined( 'FILEINFO_MIME_TYPE' )
        ) {
            // Use the Fileinfo PECL extension (PHP 5.3+)
            return finfo_file( finfo_open( FILEINFO_MIME_TYPE ), $realpath );
        }
        if ( function_exists( 'mime_content_type' ) ) {
            // Deprecated in PHP 5.3
            return mime_content_type( $realpath );
        }
        return false;
    }

}