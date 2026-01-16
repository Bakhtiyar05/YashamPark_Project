<?php

if(!defined('check')){exit;}

class Controller{
    public $translate;
    public $lang_slug;
    private $model_lang;
    public $lang_id;
    public $data;
    public $post;
    public $global;
    public $globalPosts;
    private $db=NULL;
    public $validate;
    public $user_info;
    private static $loadedModels=array();
    private static $getSlugForLangMenu=array();
    public $list=null;
    public $basket_total=0;



    public function __construct(){
        $this->db=DB::getInstance();



        $this->lang();

        $this->global=$this->loadModel('Main');

        $this->callGlobalPosts();

        $this->validate=Validate::getInstance();


        if (isset($_POST['request_call_form'])){
            $this->request_call_form();
        }

        if (isset($_POST['wp_click_history'])){
            $this->wp_click_history();
        }

        if (isset($_POST['subscribe_form'])){
            $this->subscribe_form();
        }
    }

    private function subscribe_form(){
        if(isset($_POST['subscribe_form'])){
            extract($_POST, EXTR_SKIP);

            $this->user_info = new stdClass();
            $this->user_info->show_alert=true;
            $this->user_info->type='error';
            $this->user_info->redirect=$this->post->link;
            $this->user_info->message_title='';

            $val=$this->validate;

            if(!$val->checkToken($token) || !$val->checkToken($validate, BASE_URL)){
                header('location:'.BASE_URL); exit;
            }

            if(
                /*isset($_POST['g-recaptcha-response']) &&
                !empty($_POST['g-recaptcha-response']) && $val->validateCaptcha()*/
            true
            ) {

                /*$mailer=Mailer::getInstance();

                $subject='Contact Form';
                $message="
                   Ad/Soyad: ".implode(' ', $titles)." <br/>
                   Mobil nömrə: ".$meta[1]." <br/>
                   Emai: ".$meta[2]." <br/>
                   Mesaj: ".$content." <br/>
                   Göndərilmə tarixi: ".DATE_TIME." <br/>
               ";

                $to_list=[];

                $send=$mailer->sendMail($to_list, $subject, '', $message, false, $files);*/

                $post_model=$this->loadModel('Post');

                $order=$post_model->contactForm(14);

                header('location:'.BASE_URL);
                exit;

                $this->user_info->type='success';
            }else{
                $this->user_info->message=$this->translate->v_form;
            }



            return $this->user_info;
        }

    }

    private function wp_click_history(){
        if(isset($_POST['wp_click_history'])){
            extract($_POST, EXTR_SKIP);

            $val=$this->validate;

            if(!$val->checkToken($token) || !$val->checkToken($validate, BASE_URL)){
                header('location:'.BASE_URL); exit;
            }


            $q=$this->db->prepare("
                INSERT INTO `wp_click_history` SET 
                `page_link`=:page_link, `ip`='".IP."',  `click_at`='".DATE_TIME."'
            ");
            $q->bindParam(':page_link', $page_link, PDO::PARAM_STR);
            $q->execute();

            header('location: https://wa.me/+994552471661?text=Keçid linki: '.$page_link); exit;

        }

    }


    private function request_call_form(){
        if(isset($_POST['request_call_form'])){
            extract($_POST, EXTR_SKIP);

            $this->user_info = new stdClass();
            $this->user_info->show_alert=true;
            $this->user_info->type='error';
            $this->user_info->redirect=BASE_URL;
            $this->user_info->message=$this->translate->send_success;

            $val=$this->validate;

            if(!$val->checkToken($token) || !$val->checkToken($validate, BASE_URL)){
                header('location:'.BASE_URL); exit;
            }

            if(
                isset($_POST['g-recaptcha-response']) &&
                !empty($_POST['g-recaptcha-response']) && $val->validateCaptcha()
            ) {

                /*$mailer=Mailer::getInstance();

                $subject='Contact Form';
                $message="
                   Ad/Soyad: ".implode(' ', $titles)." <br/>
                   Mobil nömrə: ".$meta[1]." <br/>
                   Emai: ".$meta[2]." <br/>
                   Mesaj: ".$content." <br/>
                   Göndərilmə tarixi: ".DATE_TIME." <br/>
               ";

                $to_list=[];

                $send=$mailer->sendMail($to_list, $subject, '', $message, false, $files);*/

                $post_model=$this->loadModel('Post');

                $order=$post_model->contactForm(12);

                $this->user_info->type='success';
            }else{
                $this->user_info->message=$this->translate->v_form;
            }



            return $this->user_info;
        }

    }

    public function getSlugForLangMenu(){
        $type=(defined('CURRENT_POST_TYPE')) ? CURRENT_POST_TYPE : null;
        $rel=(defined('CURRENT_POST_ID')) ? CURRENT_POST_ID : null;

        if(!is_null($type) && !is_null($rel)){
            $slug_list=array();


            if(empty(self::$getSlugForLangMenu)){


                $q=$this->db->prepare("            
                    SELECT `slug`, `lang` 
                    FROM `slugs` WHERE `type`=:nov AND `rel`=:rel AND `lang`!=:lang AND `status`='1'
                ");

                $q->bindParam(':nov', $type, PDO::PARAM_INT);
                $q->bindParam(':rel', $rel, PDO::PARAM_INT);
                $q->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
                $q->execute();
                $data=$q->fetchAll();


                foreach ($data as $k => $v){
                    $slug_list[$v->lang]=$v->slug;
                }

                self::$getSlugForLangMenu=$slug_list;
            }

            return self::$getSlugForLangMenu;
        }

        return null;
    }

    public function getSlug($type, $rel, $lang=false, $full_link=true){
        $dil=($lang) ? $lang : $this->lang_id;

        $q=$this->db->prepare("            
            SELECT `slug` 
            FROM `slugs` WHERE `type`=:nov AND `rel`=:rel AND `lang`=:lang AND `status`='1'
        ");

        $q->bindParam(':nov', $type, PDO::PARAM_INT);
        $q->bindParam(':rel', $rel, PDO::PARAM_INT);
        $q->bindParam(':lang', $dil, PDO::PARAM_INT);
        $q->execute();
        $data=$q->fetch();

        return ($full_link) ?  BASE_URL.'/'.$this->lang_slug.$data->slug : $data->slug;
    }

    public function getLangList(){
        $stmt=$this->db->prepare("
            SELECT `id`, `title`, `slug`, `default` FROM `".LANGUAGES_TABLE."` AS `l` WHERE l.`status`='1' AND l.`site`='1' 
            ORDER BY l.`order` ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function lang(){
        $stmt=$this->db->prepare("
            SELECT `id`, `slug`, `default` FROM `".LANGUAGES_TABLE."` AS `l` WHERE l.`status`='1' AND l.`site`='1' AND l.`slug`=:lang_slug
        ");
        $l_slug=LANG_SLUG;
        $stmt->bindParam(':lang_slug', $l_slug, PDO::PARAM_STR);
        $stmt->execute();
        $lang_q=$stmt->fetch();

        if(!empty($lang_q)){
            $this->lang_slug=($lang_q->default!=1) ? $lang_q->slug.'/' : null;
            $this->model_lang=$lang_q->slug;
            $this->lang_id=$lang_q->id;

        }else{
            $this->getDefaultLang();
        }


        $this->getTranslate();
    }

    private function getDefaultLang(){
        $stmt=$this->db->prepare("            
            SELECT `id`, `slug`, `default` FROM `".LANGUAGES_TABLE."` AS `l` WHERE l.`site`='1' AND l.`default`='1' 
	      AND l.`status`='1'
        ");

        $stmt->execute();
        $lang_q=$stmt->fetch();

        $this->lang_slug=($lang_q->default!=1) ? $lang_q->slug.'/' : null;
        $this->model_lang=$lang_q->slug;
        $this->lang_id=$lang_q->id;
    }

    private function getTranslate(){
        $stmt=$this->db->prepare("            
            SELECT t.id, t.`key`, tl.`value` 
            FROM `translate` AS `t` INNER JOIN `translate_list` AS `tl`
            ON t.`status`='1' AND tl.`status`='1' AND tl.tr_id=t.id AND tl.lang=:lang
        ");

        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->execute();
        $q=$stmt->fetchAll();

        if(!empty((array)$q)){
            $data=array();

            foreach($q as $k => $v){
                $data[$v->key]=$v->value;
            }

            return $this->translate=$this->arrayToObject($data);
        }

        return null;
    }



    private function callGlobalPosts(){
        //call models
        //$post_model=$this->loadModel('Post');
        //$category_model=$this->loadModel('Category');

        //make stand class
        $this->globalPosts=new stdClass();



    }

    public function siteTitle(){
        $title=$this->global->setting()->title;

        if(isset($this->post->meta_title)){
            $title=$this->post->meta_title;

        }else if(isset($this->post->metas->title_1) && $this->lang_id == 1){
            $title=$this->post->metas->title_1;

        }else if(isset($this->post->metas->title_2) && $this->lang_id == 2){
            $title=$this->post->metas->title_2;

        }else if(isset($this->post->title)){
            $title=$this->post->title;
        }

        return $title;
    }

    public function  siteMetaTags(){
        $index=($this->global->setting()->google_index) ? 'all, index, follow' : 'noindex';

        /* make url */
        $url=BASE_URL;
        if(LANG_SLUG){
            $url.='/'.LANG_SLUG;
        }

        if(SLUG){
            $url.='/'.SLUG;
        }

        /* make description */
        if(isset($this->post->metas->desc_1) && $this->lang_id == 1){
            $desc=strip_tags($this->post->metas->desc_1);

        }elseif(isset($this->post->metas->desc_2) && $this->lang_id == 2){
            $desc=strip_tags($this->post->metas->desc_2);

        }elseif (isset($this->post->meta_desc) || isset($this->post->meta_title)){
            $t=(!empty($this->post->meta_desc)) ? $this->post->meta_desc : $this->post->meta_title;
            $desc=strip_tags($t);

        }else if(isset($this->post->excerpt)){
            $desc=$this->post->excerpt;

        }else if(isset($this->post->content)){
            $desc=$this->post->content;
        }else{
            $desc=$this->global->setting()->description;
        }

        $desc=(defined('META_TITLE') && empty($this->post->meta_desc)) ? $this->post->title : $desc;

        $desc=substr(strip_tags($desc), 0, 160);

        //keywords
        if(isset($this->post->metas->key_1) && $this->lang_id == 1){
            $key_words=$this->post->metas->key_1;

        }elseif(isset($this->post->metas->key_2) && $this->lang_id == 2){
            $key_words=$this->post->metas->key_2;

        }elseif(isset($this->post->meta_keys)){
            $key_words=$this->post->meta_keys;

        }elseif (isset($this->post->seo_keys)){
            $key_words=$this->post->seo_keys;
        }else{
            $key_words=$this->global->setting()->keywords;
        }

        /* make share img */
        if(isset($this->post->featured)){
            $img=$this->post->featured;
        }else{
            $img=ASSETS.'images/share_image.jpg?v=2';
        }

        $site_type=(isset($this->post->title)) ? 'article' : 'website';

        $meta="
        <!--
        <noscript>
            <meta http-equiv='refresh' content='0;url=noJs.html'>
        </noscript>
        -->

        
        <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no, minimal-ui' />
        <meta name='HandheldFriendly' content='True' />
        ";
        if(IS_MOBILE){
            echo "
                <meta name='apple-mobile-web-app-capable' content='yes' />
                <meta name='apple-mobile-web-app-status-bar-style' content='black' />
            ";
        }
        echo "
        <meta name='format-detection' content='telephone=yes'  />
        <meta property='og:locale' content='".$this->lang_slug."' />
        <meta http-equiv='Content-Language' content='".$this->lang_slug."' />
        <link rel='alternate' href='".BASE_URL."/".$_SERVER['REQUEST_URI']."' hreflang='".$this->model_lang."' />
        <meta name='google' content='notranslate' />


        <meta name='robots' content='$index'>
        <meta name='googlebot' content='$index'>
        
        <meta name='revisit-after' content='2 Days' />

        <meta name='description' content='".$desc."' />
        <meta name='keywords' content='".$key_words."' />
        
        <meta property=\"fb:app_id\" content=\"".FB_APP_ID."\"/>
        <meta name='facebook-domain-verification' content='5cpxfb4w1j305pu82g5ouedyho7431' />
        <meta property='og:type' content='".$site_type."' />
        ";

        if(isset($this->post->title)){
            $author=(isset($this->post->author)) ? $this->post->author : '';
            $meta .="
            <meta property='article:published_time' content='".$this->post->date."' />
            <meta property='article:author' content='".$author."' />
        ";
        }

        $meta .="
        <meta property='og:url' content='".$url."' />
        <meta property='og:title' content='".$this->siteTitle()."' />
        <meta property='og:image' content='".$img."' />
        <meta property='og:description' content='".$desc."' />
        <meta property='og:site_name' content='".$this->siteTitle()."' />

        <meta name='twitter:site' content='".$url."' />
        <meta name='twitter:title' content='".$this->siteTitle()."' />
        <meta name='twitter:description' content='".$desc."' />
        <meta name='twitter:image' content='".$img."' />       
        
        <script>const BASE_URL='".BASE_URL."';</script>
        ";

        return $meta;
    }

    private function noPage($file){
        exit((DEBUG) ? '<center><q><b>'.$file.'</b></q> FILE NOT FOUND</center>' : null);
    }

    public function render($pages=array()) {
        foreach($pages as $key => $value){
            if($value!=null){
                $file=VIEWS.$value.'.php';
                if(file_exists($file)){
                    require $file;
                }else{
                    $this->noPage($file);
                }
            }
        }
    }

    public function loadModel($modelName){
        if(!array_key_exists($modelName, self::$loadedModels)){
            $file=MODELS.strtolower($modelName).'.php';
            if(file_exists($file)){
                require_once $file;
                $class=$modelName.'Model';
                if(class_exists($class)){
                    $lang_id=$this->lang_id;
                    $lang_slug=$this->lang_slug;

                    self::$loadedModels[$modelName] = $class::getInstance($lang_id, $lang_slug, SLUG);
                }
            }else{
                $this->noPage($file);
            }
        }

        return self::$loadedModels[$modelName];
    }


    public function showWords($string, $length){
        $explode=explode(' ', $string);
        $txt='';
        $limit=($length<count($explode)) ? $length : count($explode);

        for ($i=0; $i <$limit ; $i++) {
            $txt .=$explode[$i].' ';
        }

        return $txt.'...';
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

    private function array_to_obj($array, $obj){
        if(!empty((array)$array)){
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

        return null;
    }

    public function arrayToObject($array){
        $object= new stdClass();
        return $this->array_to_obj($array,$object);
    }

    public function postDate($date, $show_time=false){
        if (!empty($date)){
            $explode_=explode(' ', $date);
            $explode=explode('-', $explode_[0]);

            $time=explode(':', $explode_[1]);

            return ($show_time) ? $explode[2].'/'.$explode[1].'/'.$explode[0]." ".$time[0].":".$time[1] : $explode[2].'/'.$explode[1].'/'.$explode[0];
        }

        return null;
    }

    private function customPaginationLink($link, $page, $search, $search_link){
        $s=($search) ? '/'.$search_link : null;

        return $link.'/'.$page.$s;
    }

    public function customPagination($totalPages, $link, $page, $search=false, $search_link=false, $paginateLimit=3){

        if($totalPages>0){
            if($page<0 || !is_numeric($page) || $page>$totalPages){

                header('location:'.$link); exit;
            }
        }



        $pagination="<section class='pagination_section full' data-aos='fade-up'  data-aos-delay='500'>
        <div class='center'>
            <div class='full pagination_in'>
                <ul class='flex align_center pagination'>
            ";

        if(IS_MOBILE && $page>1){
            $pagination .="
                <li class='first'><a href='".$this->customPaginationLink($link, 1, $search, $search_link)."'></a></li>
            ";
        }

        if($page>1){
            $prev=$page-1;

            $pagination .="
                <li class='prev'>
                  <a class='page_prev' rel='prev' href='".$this->customPaginationLink($link, $prev, $search, $search_link)."' >&#171;</a>
                </li>
            ";
        }

        $dots= true;

        for($i=1; $i<=$totalPages; $i++){
            if (
                ($i <=1 || $i > $totalPages -1) ||
                $i == $totalPages ||
                ($i >= $page - $paginateLimit && $i <= $page + $paginateLimit)
            ){
                $dots = true;

                if($i==$page){
                    $pagination .="
                    <li class=''>
                      <a class='active'>$i</a>
                    </li>
                    ";
                }else{
                    $pagination .="
                    <li><a href='".$this->customPaginationLink($link, $i, $search, $search_link)."' class='page-numbers'>$i</a></li>
                ";
                }

            }else if ($dots == true){
                $dots = false;
                $pagination .="
                    <li>
                      <a class='dots'>...</a>
                    </li>
                ";
            }


        }

        if($page<$totalPages){
            $next=$page+1;

            $pagination .="
                <li class='next'>
                  <a href='".$this->customPaginationLink($link, $next, $search, $search_link)."' rel='next' class='page_next'>&#187;</a>
                </li>
            ";
        }

        if(IS_MOBILE && $page<$totalPages){
            $pagination .="
                <li class='last'><a href='".$this->customPaginationLink($link, $totalPages, $search, $search_link)."'></a></li>
            ";
        }

        $pagination .="</ul></div></div></section>";

        return $pagination;


    }

    public function uploadFile($file, $upload_img=true){
        $types=array(IMAGETYPE_JPEG, IMAGETYPE_PNG);
        $types2=array('image/png', 'image/jpeg', 'image/jpg');


        $base_folder='../uploads/fields';
        $year_folder=$base_folder.'/'.date('Y');
        $month_folder=$year_folder.'/'.date('m');

        if(!file_exists($year_folder)){mkdir($year_folder);}
        if(!file_exists($month_folder)){mkdir($month_folder);}


        $upload_folder=$month_folder;

        $img_name=bin2hex(openssl_random_pseudo_bytes(16));
        $ext_allow_list=array('.jpg', '.jpeg', '.png');

        require_once '../app/libs/class.upload.php';




        if($upload_img){
            list($w, $h, $mime)=getimagesize($file['tmp_name']);

            if (in_array($mime, $types) && $w > 0 && $h>0){
                $upload = new Upload($file);
                if ($upload->uploaded) {

                    $file_ext=substr($file['name'], -4, 4);
                    $file_ext=($file_ext=='jpeg') ? '.jpeg' : $file_ext;

                    $upload->allowed = $types2;
                    $upload->image_resize          = true;

                    if(!in_array($file_ext, $ext_allow_list)){
                        $upload->image_convert = 'jpeg';
                    }

                    $upload->file_new_name_body = $img_name;

                    @$exif = exif_read_data($file["tmp_name"]);
                    if(!empty($exif['Orientation'])) {
                        switch($exif['Orientation']) {
                            case 8:
                                $upload->image_rotate = 270;
                                break;
                            case 3:
                                $upload->image_rotate = 180;
                                break;
                            case 6:
                                $upload->image_rotate = 90;
                                break;
                        }
                    }

                    $upload->image_x         = 800;
                    $upload->image_ratio_y         = true;

                    $upload->file_overwrite = true;
                    $upload->process($upload_folder);

                    $big_img=$upload->file_dst_path . $upload->file_dst_name;




                    if ($upload->processed) {

                        $find=array('../', "\\");
                        $replace=array('', '/');

                        $big_img=str_replace($find, $replace, $big_img);



                        $names['ok']=array(
                            'file_path' => $big_img,
                        );

                    } else {
                        //$upload->error;
                        $names['error'] = $upload->error;
                    }

                } else {
                    //echo $upload->error;
                    $names['error'] = $upload->error;
                }
            }



            unset($upload);

        }else if (!$upload_img){
            $upload = new Upload($file);
            if ($upload->uploaded) {


                $upload->file_overwrite = true;
                $upload->process($upload_folder);

                $big_img=$upload->file_dst_path . $upload->file_dst_name;




                if ($upload->processed) {

                    $find=array('../', "\\");
                    $replace=array('', '/');

                    $big_img=str_replace($find, $replace, $big_img);



                    $names['ok']=array(
                        'file_path' => $big_img,
                    );

                } else {
                    //$upload->error;
                    $names['error'] = $upload->error;
                }

            } else {
                //echo $upload->error;
                $names['error'] = $upload->error;
            }

            unset($upload);
        }

        return $names;
    }

    public function langExplode($key, $delimiter=','){
        return explode($delimiter, $this->translate->{$key});
    }

    public function json_generate($value)
    {
        $from = array('/u00fc','/u00f6','/u011f','/u0131','/u0259','/u00e7','/u015f','/u00dc','/u00d6','/u011e','/u0130','/u018f','/u00c7','/u015e');
        $to = array('ü','ö','ğ','ı','ə','ç','ş','Ü','Ö','Ğ','İ','Ə','Ç','Ş');
        return str_replace($from, $to, $value);
    }

    public function checkUserLogin(){

        if( isset($_SESSION['user_login']) && isset($_SESSION['logged_user']) && !empty($_SESSION['logged_user']) ){
            return $_SESSION['logged_user'];
        }

        return false;
    }

    public function createSessions($sessions=array()){

        if(!empty($sessions) && is_array($sessions)){
            foreach ($sessions as $k => $v){
                if(isset($_SESSION[$k])){
                    unset($_SESSION[$k]);
                }

                $_SESSION[$k]=$v;
            }
        }
    }

    public function deleteSession($names=array()){

        foreach ($names as $name){

            unset($_SESSION[$name]);
        }
    }

    final public function cleanVars(){
        $vars = array_keys(get_defined_vars());
        for ($i = 0; $i < sizeOf($vars); $i++) {
            unset($$vars[$i]);
        }
        unset($vars,$i);
    }

    public function __destruct()
    {
        $this->cleanVars();
    }
}
