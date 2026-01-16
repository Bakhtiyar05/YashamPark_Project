<?php

if(!defined('check')){exit;}

class UserModel extends Model{
    private $db=NULL;
    protected $lang_id;
    protected $lang_slug;
    protected $slug;
    private static $instance = NULL;

    private function __construct($lang_id, $lang_slug, $slug){
        $this->db=DB::getInstance();

        $this->lang_id=$lang_id;
        $this->lang_slug=$lang_slug;
        $this->slug=$slug;
    }

    private function __clone() {}

    public static function getInstance($lang_id=1, $lang_slug='az', $slug='')
    {
        if(is_null(self::$instance)){
            self::$instance=new UserModel($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }

    public function checkEmail($email){

        $l=$this->db->prepare("SELECT `post_id`, `email` FROM `users` WHERE `email`=:email AND `status`!=2");
        $l->bindParam(':email', $email, PDO::PARAM_STR);
        $l->execute();

        return ($l->rowCount()==1) ? $l->fetch() : false;
    }

    public function registerUser($post_id, $email, $password){
        $verify_code=$this->getRandomNumber();
        $user_token=sha1(sha1($email).md5($email));
        $parol=$this->hashPass($password);

        $q=$this->db->prepare("
            INSERT INTO `users` SET 
            `post_id`=:post_id, `email`=:email, `password`=:password,
            `user_token`=:user_token, `verify_code`=:verify_code, `verify_code_create_at`='".DATE_TIME."',
            `ip`='".IP."'
        ");
        $q->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q->bindParam(':email', $email, PDO::PARAM_STR);
        $q->bindParam(':password', $parol, PDO::PARAM_STR);
        $q->bindParam(':user_token', $user_token, PDO::PARAM_STR);
        $q->bindParam(':verify_code', $verify_code, PDO::PARAM_INT);
        $q->execute();

    }


    public function login($email, $password){
        $parol=trim($this->hashPass($password));

        $q=$this->db->prepare("
            SELECT 
                post_id, email, password, user_token, profile_status
            FROM `users` WHERE email=:email AND `password`=:password AND `status`=1 
        ");
        $q->bindParam(':email', $email, PDO::PARAM_STR);
        $q->bindParam(':password', $parol, PDO::PARAM_STR);
        $q->execute();

        if ($q->rowCount() == 1){
            return  $q->fetch();
        }

        return false;
    }

    public function resetPassword($post_id, $pass=false){
        $new_pass=$pass ? $pass : $this->getRandomNumber();
        $pass=$this->hashPass($new_pass);

        $this->db->beginTransaction();

        $u=$this->db->prepare("
              UPDATE `users` SET `password`=:password WHERE `post_id`=:post_id");
        $u->bindParam(':password', $pass, PDO::PARAM_STR);
        $u->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $u->execute();

        $this->db->commit();

        return $new_pass;
    }

    public function updateProfile($featured_path){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $post_id=$_SESSION['logged_user']->id;

        $this->db->beginTransaction();

        if (!empty($featured_path)){
            $q1=$this->db->prepare("
              UPDATE `posts` SET `featured`=:featured WHERE `id`=:post_id");
            $q1->bindParam(':featured', $featured_path, PDO::PARAM_STR);
            $q1->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $q1->execute();
        }

        //
        $q2=$this->db->prepare("
              UPDATE `posts_translate` SET `title`=:title WHERE `post_id`=:post_id");
        $q2->bindParam(':title', $title, PDO::PARAM_STR);
        $q2->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q2->execute();

        //
        $q3=$this->db->prepare("
              UPDATE `metas` SET `value`=:value_ WHERE `type`=11 AND `key`=:key_ AND `rel`=:post_id");

        foreach ($meta as $k => $v){

            $q3->bindParam(':value_', $v, PDO::PARAM_STR);
            $q3->bindParam(':key_', $k, PDO::PARAM_STR);
            $q3->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $q3->execute();
        }

        //
        $q4=$this->db->prepare("
              DELETE FROM  `category_relationship` WHERE `post_id`=:post_id");
        $q4->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q4->execute();

        //
        $q5=$this->db->prepare("
              INSERT INTO  `category_relationship` SET `type`=11, `cat_id`=:cat_id, `post_id`=:post_id");
        $q5->bindParam(':cat_id', $cat_id, PDO::PARAM_INT);
        $q5->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q5->execute();

        //
        /*$q6=$this->db->prepare("
              UPDATE `users` SET `email`=:email WHERE `post_id`=:post_id");
        $q6->bindParam(':email', $meta[5], PDO::PARAM_STR);
        $q6->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q6->execute();*/

        $this->db->commit();
    }

    public function updateProfileStatus($user_id, $new_status){
        $this->db->beginTransaction();

        $q=$this->db->prepare("
              UPDATE `users` SET `profile_status`=:profile_status WHERE `post_id`=:post_id");
        $q->bindParam(':profile_status', $new_status, PDO::PARAM_INT);
        $q->bindParam(':post_id', $user_id, PDO::PARAM_INT);
        $q->execute();

        $this->db->commit();
    }

    /**/
    public function getWaitingAppointments($status){
        $user_id=$_SESSION['logged_user']->id;
        $gender=$_SESSION['logged_user']->metas->gender;

        $parent_id=0;

        $query ="SELECT 
            p.id, p.status, p.parent,
            tr.title,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=1) as app_date,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=3) as adr,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=6) as note
            FROM `posts` AS p
            INNER JOIN posts_translate as tr ON 
            p.type=10 AND 
            ";


        if($status==2){
            $parent_id=$user_id;
            $query .=" p.`status`=5 AND p.parent=:parent_id ";

        }else if($status==3){
            $parent_id=$user_id;
            $query .=" p.`status` IN(3,4,5) AND p.id IN(SELECT post_id FROM cancelled_appointments WHERE doctor_id=:parent_id) ";

        }else{
            $query .=" p.`status`=4 AND p.parent=:parent_id ";
        }

        $query .="
            AND tr.post_id=p.id AND tr.lang=2
            INNER JOIN `metas` AS `m` ON m.type=p.type AND m.rel=p.id AND m.key=5 AND m.status IN(3,4,5) AND m.value=:gender
            GROUP BY p.id
            ORDER BY `app_date` DESC
        ";

        $q=$this->db->prepare($query);


        $q->bindParam(':parent_id', $parent_id, PDO::PARAM_INT);
        $q->bindParam(':gender', $gender, PDO::PARAM_STR);
        $q->execute();

        return $q->fetchAll();
    }

    public function getAppointmentById($post_id){

        $q=$this->db->prepare("
            SELECT 
            p.id, p.status, p.parent,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=1) as app_date,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=2) as phone_number
            FROM `posts` AS p
            WHERE p.id=:post_id
        ");
        $q->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q->execute();
        return $q->fetch();
    }

    public function checkAppointmentStatus($id){

        $q=$this->db->prepare("
            SELECT 
            p.id, p.status, p.parent,
            (SELECT `value` FROM metas WHERE rel=p.id AND `key`=1) as app_date
            FROM `posts` AS p
            WHERE p.id=:post_id
        ");
        $q->bindParam(':post_id', $id, PDO::PARAM_INT);
        $q->execute();
        return $q->fetch();
    }

    public function checkPromoCode($promo_code){

        $q=$this->db->prepare("
           SELECT
                (
                SELECT
                    `value`
                FROM
                    metas AS m3
                WHERE
                    m3.type = p.type AND m3.rel = p.id AND m3.key = 1 AND m3.status = 1
                LIMIT 1
            ) AS `discount`
            FROM
                `posts` AS `p`
            INNER JOIN `posts_translate` AS `tr`
            ON
                tr.title LIKE :promo_code AND tr.post_id = p.id AND p.status = 1 AND tr.status = 1 AND p.type = 15
            INNER JOIN metas AS m1
            ON
                m1.type = p.type AND m1.rel = p.id AND m1.key = 2 AND m1.value <= NOW() AND m1.status = 1
            INNER JOIN metas AS m2
            ON
                m2.type = p.type AND m2.rel = p.id AND m2.key = 3 AND m2.value >= NOW() AND m2.status = 1
            GROUP BY
                p.id
        ");
        $q->bindParam(':promo_code', $promo_code, PDO::PARAM_STR);
        $q->execute();
        return $q->fetch();
    }

    public function acceptOrCancelService($post_id, $new_status, $parent_id=0){

        $this->db->beginTransaction();

        $q=$this->db->prepare("
              UPDATE `posts` SET `parent`=:parent_id, `status`=:new_status WHERE `id`=:post_id");
        $q->bindParam(':parent_id', $parent_id, PDO::PARAM_INT);
        $q->bindParam(':new_status', $new_status, PDO::PARAM_INT);
        $q->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $q->execute();

        $this->db->commit();
    }

    private function getRandomNumber(){
        return rand(111111, 999999);
    }

    public function hashPass($string){
        if (CRYPT_SHA512 != 1) {
            exit('Hashing mechanism not supported.');
        }

        return hash("sha512", $string);
    }
}
