<?php

if(!defined("check")){exit;}

class PostModel extends Model{
    private $q;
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

    public static function getInstance($lang_id, $lang_slug, $slug)
    {
        if(is_null(self::$instance)){
            self::$instance=new PostModel($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }

    public function getFloorAndRoomsByBlock($block_id)
    {
        $stmt=$this->db->prepare("
            SELECT 
            p.id,
            p.parent3,
            COUNT(p.parent3) AS apartment_count
            FROM `posts` AS p WHERE p.`type` = 10 AND p.`parent2` LIKE :block_id AND p.status=1
            GROUP BY p.parent3
        ");
        $stmt->bindParam(':block_id', $block_id, PDO::PARAM_STR);
        $stmt->execute();
        $room_ids=$stmt->fetchAll();

        $f_name=$this->db->prepare("
            SELECT 
            post_id AS flor_id,
            GROUP_CONCAT(title) AS floor_names,
            GROUP_CONCAT(post_id) AS floor_ids,
            (SELECT GROUP_CONCAT(DISTINCT(m.`value`)) FROM metas AS m WHERE 
            m.rel IN(SELECT p.id FROM posts AS p WHERE p.`parent2` LIKE :block_id AND p.`parent3` LIKE :floor_ids1 AND p.status=1) AND m.type=10 AND m.`key`=1 AND m.status=1) AS room_types
            FROM posts_translate WHERE FIND_IN_SET(post_id, :floor_ids) AND lang=:lang_id AND status=1
        ");

        $name_list=[];

        foreach ($room_ids as $k => $v){
            $f_name->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
            $f_name->bindParam(':block_id', $block_id, PDO::PARAM_STR);
            $f_name->bindParam(':floor_ids1', $v->parent3, PDO::PARAM_STR);
            $f_name->bindParam(':floor_ids', $v->parent3, PDO::PARAM_STR);
            $f_name->execute();
            $names=$f_name->fetch();

            $exp_floor=explode(',', $names->floor_names);
            $flor_temp_array=[$exp_floor[0]];

            if(count($exp_floor) > 1){
                $flor_temp_array[]=$exp_floor[count($exp_floor) - 1];
            }

            $name_list[]=[
                'flor_id' => $names->flor_id,
                'floor_ids' => $names->floor_ids,
                'floor_names' => implode('-', $flor_temp_array),
                'apartment_count' => $v->apartment_count,
                'room_types' => implode(', ', explode(',', $names->room_types))
            ];
        }

        return $name_list;
    }

    public function getApartmentsByBlock($block_id, $floor_ids)
    {
        $stmt=$this->db->prepare("
                SELECT id FROM `posts` WHERE `type` = 10 AND `parent2` LIKE :block_id AND 
                            `parent3` LIKE :floor_ids AND `status` = 1
        ");
        $stmt->bindParam(':block_id', $block_id, PDO::PARAM_STR);
        $stmt->bindParam(':floor_ids', $floor_ids, PDO::PARAM_STR);
        $stmt->execute();
        $ids=$stmt->fetchAll();

        $apartments=[];

        foreach ($ids as $k => $v){
            $apartments[]=$this->getPostById($v->id);
        }

        return $apartments;
    }

    public function getParent($ids){
        $ids=implode(',', $ids);
        $arr=array();

        $stmt=$this->db->prepare("            
           SELECT
                p.id, REPLACE(p.featured, '../', '".BASE_URL."/') AS `featured`,
                tr.`title`
                FROM `posts` AS `p` INNER JOIN `posts_translate` AS `tr` ON
                tr.post_id=p.id AND FIND_IN_SET(p.id, :ids)
                AND tr.lang=:lang_id  AND p.`status`='1' AND tr.`status`='1'          
        ");
        $stmt->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':ids', $ids, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch();

        foreach ($data as $k => $v){

            $arr[$v->id]=array(
                'featured' => $v->featured,
                'title' => $v->title,
            );

        }

        return $arr;
    }


    public function getParents($ids){
        $ids=implode(',', $ids);
        $arr=array();

        $stmt=$this->db->prepare("            
           SELECT
                p.id, REPLACE(p.featured, '../', '".BASE_URL."/') AS `featured`,
                tr.`title`
                FROM `posts` AS `p` INNER JOIN `posts_translate` AS `tr` ON
                tr.post_id=p.id AND FIND_IN_SET(p.id, :ids)
                AND tr.lang=:lang_id  AND p.`status`='1' AND tr.`status`='1'          
        ");
        $stmt->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':ids', $ids, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll();

        foreach ($data as $k => $v){

            $arr[$v->id]=array(
                'featured' => $v->featured,
                'title' => $v->title,
            );

        }

        return $arr;
    }
    
    //get post data
    public function postData($slug=false){
        $slug=($slug) ? $slug : $this->slug;

        $stmt=$this->db->prepare("            
           SELECT
                p.*,
                tr.`title`, tr.`content`, tr.`excerpt`,
                `setting`.`slug` AS `s_slug`,
                s.slug,		
                s.rel,
                CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
                GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
                GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
                GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
                GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`,
                (SELECT `title` FROM `posts_translate` WHERE post_id=p.parent AND `lang`=:lang_id AND `status`=1) AS `parent_name`
                FROM `posts` AS `p` INNER JOIN `posts_translate` AS `tr` ON
                tr.post_id=p.id AND tr.lang=:lang_id  AND p.`status` IN(1,3)  AND tr.`status` IN(1,3)
                INNER JOIN `settings` AS `setting` ON setting.id=p.type AND setting.`status` IN(1,3)
                INNER JOIN `slugs` AS `s` ON s.`slug`=:slug_in AND s.`lang`=:lang_id AND s.rel=p.id AND s.`status` IN(1,3)	
                LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status` IN(1,3)
                LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.`status` IN(1,3)
                LEFT JOIN `slugs` AS `s2` ON s2.type IN(1,3) AND s2.rel=c_rel.cat_id AND s2.lang=:lang_id
                LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang_id AND c_tr.`status` IN(1,3)  
        ");
        $stmt->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':slug_in', $slug, PDO::PARAM_STR);
        $stmt->execute();
        $data=$stmt->fetch();

        return $this->returnData($data, "single");

    }
    
    public function getPostById($id){
        $stmt=$this->db->prepare("            
           SELECT
                 p.*,
                tr.`title`, tr.`content`, tr.`excerpt`,
                `setting`.`slug` AS `s_slug`,
                s.slug,		
                s.rel,
                CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
                GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
                GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
                GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
                GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`
                FROM `posts` AS `p` INNER JOIN `posts_translate` AS `tr` ON
                p.id=:id AND
                tr.post_id=p.id AND tr.lang=:lang_id  AND p.`status` IN(1,3) AND tr.`status`IN(1,3)
                INNER JOIN `settings` AS `setting` ON setting.id=p.type AND setting.`status` IN(1,3)
                LEFT JOIN `slugs` AS `s` ON  s.`lang`=:lang_id AND s.rel=p.id AND s.type=p.type AND s.`status` IN(1,3)		
                LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status` IN(1,3)
                LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.`status` IN(1,3)
                LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang_id
                LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang_id AND c_tr.`status` IN(1,3)    
                GROUP BY p.id
        ");
        $stmt->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $data=$stmt->fetch();


        return $this->returnData($data, "single");
    }

    //get posts
    public function getPosts($type, $show_limit=false, $paginate=false, $ids=false, $order_by="p.created_at DESC"){
        $start=0;
        $limit=LIMIT;

        if($show_limit && $paginate){
            $start=(PAGE-1) * $show_limit;
            $limit=$show_limit;

        }elseif($show_limit){
            $limit=$show_limit;
        }


        $in_ids=null;

        if($ids){
            $in_ids=" AND FIND_IN_SET(p.id, :ids) ";
        }


        /**/
        $q_query="";
        $parent_query="";
        $cat_query="";
        $cat_join_type=" LEFT JOIN ";
        $meta_join="";

        $bind_param=false;

        if (in_array($type, [9])){
            $check_q=(isset($_GET['q']) && !empty($_GET['q'])) ? $_GET['q'] : null;
            $check_parent=(isset($_GET['parent_ids']) && !empty($_GET['parent_ids'])) ? $_GET['parent_ids'] : 0;
            $check_cat=(isset($_GET['cat_ids']) && !empty($_GET['cat_ids'])) ? $_GET['cat_ids'] : 0;


            $q_query=(!is_null($check_q)) ? " AND ( `tr`.title LIKE CONCAT('%', :q, '%') ) " : "";
            $parent_query=($check_parent > 0) ? " AND FIND_IN_SET(p.`parent`, :parent_ids) " : "";
            $cat_query=($check_cat > 0) ? " AND FIND_IN_SET(c_rel.`cat_id`, :cat_ids) " : "";

            if ($check_cat > 0){
                $cat_join_type=" INNER JOIN ";
            }

            $bind_param=true;
        }


        $stmt=$this->db->prepare("            
           SELECT
            SQL_CALC_FOUND_ROWS
            p.id, p.type, p.created_at, p.featured, p.template, p.view, p.post_file, p.parent,
            tr.title,
            tr.content,
            tr.excerpt,
            (SELECT slug FROM `slugs` AS `s` WHERE s.slug!='' AND s.rel=p.id AND s.type=p.type AND s.`status`=1 AND s.lang=:lang LIMIT 1) AS `slug`,
            (SELECT `slug` FROM `settings`  WHERE `id`=:nov LIMIT 1) AS `s_slug`,
            GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
            GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
            GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
            GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`,
            (SELECT `title` FROM `posts_translate` WHERE post_id=p.parent AND `lang`=:lang AND `status`=1) AS `parent_name`,
            a.id as author_id,                                         
            CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
            a.avatar AS `author_image`    
            FROM posts AS p
            INNER JOIN posts_translate AS tr
            ON 
            ".$meta_join."
            tr.post_id=p.id AND tr.lang=:lang AND tr.`status`=1 AND 
             p.type=:nov AND p.`status`=1 ".$parent_query." AND (tr.title!='' || tr.content!='')
             ".$q_query."
            ".$cat_join_type." `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.status='1'
            ".$cat_query."
            
            LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang AND s2.slug!=''
            LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang AND c_tr.status='1'
            LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
             GROUP BY p.id
            ORDER BY ".$order_by."
            LIMIT :basla, :son ;
            SELECT FOUND_ROWS() AS `total`
        ");

        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);

        $types=(is_array($type)) ? implode(',', $type) : $type;

        $stmt->bindParam(':nov', $types, PDO::PARAM_INT);

        if(!is_null($in_ids)){
            $ids=(is_array($ids)) ? implode(',', $ids) : $ids;

            $stmt->bindParam(':ids', $ids, PDO::PARAM_INT);
        }

        if ($bind_param){
            if (!is_null($check_q)){
                $stmt->bindParam(':q', $check_q, PDO::PARAM_STR);
            }

            if ($check_parent > 0){
                $get_ids=implode(',', $check_parent);
                $stmt->bindParam(':parent_ids', $get_ids, PDO::PARAM_STR);
            }

            if ($check_cat > 0){
                $get_ids=implode(',', $check_cat);
                $stmt->bindParam(':cat_ids', $get_ids, PDO::PARAM_STR);
            }
        }

        $stmt->bindParam(':basla', $start, PDO::PARAM_INT);
        $stmt->bindParam(':son', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $data=$stmt->fetchAll();

        $stmt->nextRowset();
        $t = $stmt->fetch();

        return (object)array(
            'data' => $this->returnData($data),
            'total' => $t->total
        );
    }

    public function similarPosts($type, $limit=3, $category=false){
        $order_by=($type==15) ? ' RAND() ' : ' p.created_at DESC ';

        if($category){
            $stmt=$this->db->prepare("            
                SELECT
                  SQL_CALC_FOUND_ROWS
                  p.id, p.type, p.created_at, p.featured, p.template, p.view, p.parent,
                  se.slug AS `s_slug`,
                    tr.title, tr.content, tr.excerpt,		
                    s.slug,
                    CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
                    GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
                    GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
                    GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
                    GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`,
                    (SELECT `title` FROM `posts_translate` WHERE post_id=p.parent AND `lang`=:lang AND `status`=1) AS `parent_name`
                    FROM `settings` AS `se` INNER JOIN `posts` AS `p` 
                    INNER JOIN `posts_translate` AS `tr`
                    INNER JOIN `slugs` AS `smsl` ON 
                    se.id=:nov AND
                    smsl.slug=:slug AND smsl.slug!='' AND smsl.type=p.type AND smsl.lang=:lang AND smsl.`status`='1'
                    INNER JOIN `category_relationship` AS `sm_c_rel` ON sm_c_rel.type=p.type AND sm_c_rel.post_id=smsl.rel AND sm_c_rel.status='1'
                    INNER JOIN `category_relationship` AS `sm_c_rel2` ON sm_c_rel2.type=p.type AND sm_c_rel2.cat_id=sm_c_rel.cat_id 
                    AND sm_c_rel2.status='1'
                    AND se.`status`='1' AND p.type=se.id AND se.id=:nov  AND p.id=sm_c_rel2.post_id AND p.id!=smsl.rel
                    AND p.`status`='1' AND tr.post_id=p.id AND tr.lang=:lang AND tr.`status`='1'
                    AND (tr.title!='' || tr.content!='')
                    LEFT JOIN `slugs` AS `s` ON s.rel=p.id AND s.type=p.type AND s.lang=:lang AND s.`status`='1' AND s.slug!=''                
                    LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
                    LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.status='1'
                    LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang AND s2.slug!=''
                    LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang AND c_tr.status='1'
                    AND (c_tr.title!='' || c_tr.content!='')
                    GROUP BY p.id
                    ORDER BY ".$order_by."
                    LIMIT :hedd ;
                    SELECT FOUND_ROWS() AS `total`
            ");
            $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
            $stmt->bindParam(':nov', $type, PDO::PARAM_INT);
            $stmt->bindParam(':slug', $this->slug, PDO::PARAM_INT);
            $stmt->bindParam(':hedd', $limit, PDO::PARAM_INT);
            $stmt->execute();


            $data=$stmt->fetchAll();

            $stmt->nextRowset();
            $t = $stmt->fetch();

            return (object)array(
                'data' => $this->returnData($data),
                'total' => $t->total
            );


        }else{


            $stmt=$this->db->prepare("            
                SELECT
                SQL_CALC_FOUND_ROWS
                  p.id, p.type, p.created_at, p.featured, p.template, p.view, p.parent,
                se.slug AS `s_slug`,
                    tr.title, tr.content, tr.excerpt,		
                    s.slug,
                    CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
                    GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
                    GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
                    GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
                    GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`,
                    (SELECT `title` FROM `posts_translate` WHERE post_id=p.parent AND `lang`=:lang AND `status`=1) AS `parent_name`
                    FROM `settings` AS `se` INNER JOIN `posts` AS `p` 
                    INNER JOIN `posts_translate` AS `tr`
                    INNER JOIN `slugs` AS `smsl` ON 
                    se.id=:nov AND
                    smsl.slug=:slug AND smsl.slug!='' AND smsl.type=p.type AND smsl.lang=:lang AND smsl.`status`='1' 
                    AND se.`status`='1' AND p.type=se.id AND se.id=:nov AND p.id!=smsl.rel
                    AND p.`status`='1' AND tr.post_id=p.id AND tr.lang=:lang AND tr.`status`='1'
                    AND (tr.title!='' || tr.content!='')
                    INNER JOIN `slugs` AS `s` ON s.rel=p.id AND s.type=p.type AND s.lang=:lang AND s.`status`='1' AND s.slug!=''
                    LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
                    LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.status='1'
                    LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang AND s2.slug!=''
                    LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang AND c_tr.status='1'
                    AND (c_tr.title!='' || c_tr.content!='')
                    GROUP BY p.id
                    ORDER BY ".$order_by."
                    LIMIT :hedd ;
                    SELECT FOUND_ROWS() AS `total`
            ");
            $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
            $stmt->bindParam(':nov', $type, PDO::PARAM_INT);
            $stmt->bindParam(':slug', $this->slug, PDO::PARAM_INT);
            $stmt->bindParam(':hedd', $limit, PDO::PARAM_INT);
            $stmt->execute();



            $data=$stmt->fetchAll();


            $stmt->nextRowset();
            $t = $stmt->fetch();

            return (object)array(
                'data' => $this->returnData($data),
                'total' => $t->total
            );
        }


    }

    //get child posts
    public function getChildPosts($type, $parent, $show_limit=false, $paginate=false, $order_by="p.created_at DESC"){
        $start=0;
        $limit=LIMIT;

        if($show_limit && $paginate){
            $start=(PAGE-1)*$show_limit;
            $limit=$show_limit;

        }elseif($show_limit){
            $limit=$show_limit;
        }


        $q=$this->db->prepare("
                  SELECT
                   SQL_CALC_FOUND_ROWS
                    p.*,
                    se.slug AS `s_slug`,
                    tr.title, tr.content, tr.excerpt,		
                    s.slug,
                    CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
                    GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
                    GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
                    GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
                    GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`
                    FROM `settings` AS `se` INNER JOIN `posts` AS `p` INNER JOIN `posts_translate` AS `tr`
                    ON 
                    se.id=:nov AND p.parent=:parent AND
                    se.`status`='1' AND p.type=se.id
                    AND p.`status`='1' AND tr.post_id=p.id AND tr.lang=:lang_id AND tr.`status`='1'
                    LEFT JOIN `slugs` AS `s` ON s.rel=p.id AND s.type=p.type AND s.lang=:lang_id AND s.`status`='1'
                    LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
                    LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.status='1'
                    LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang_id
                    LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang_id AND c_tr.status='1'
                    GROUP BY p.id
                    ORDER BY ".$order_by."
                     LIMIT :basla, :son ;
                      SELECT FOUND_ROWS() AS `total`
                  ");

        $q->bindParam(':nov', $type, PDO::PARAM_INT);
        $q->bindParam(':parent', $parent, PDO::PARAM_INT);
        $q->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        

        $q->bindParam(':basla', $start, PDO::PARAM_INT);
        $q->bindParam(':son', $limit, PDO::PARAM_INT);

        $q->execute();

        $data=$q->fetchAll();

        $q->nextRowset();
        $t = $q->fetch();

        return (object)array(
            'data' => $this->returnData($data),
            'total' => $t->total
        );
    }

    public function getPostIdBySlug($slug, $type){

        $q=$this->db->prepare("SELECT * FROM `slugs` WHERE `slug`=:slug AND `type`=:nov AND `lang`=:lang AND `slug`!='' AND `status`='1'");

        $q->bindParam(':slug', $slug, PDO::PARAM_STR);
        $q->bindParam(':nov', $type, PDO::PARAM_INT);
        $q->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $q->execute();

        $data=$q->fetch();
        $count=$q->rowCount();
        unset($q);

        return $data;
    }

    public function updateView($id){
        $this->db->beginTransaction();
        $q=$this->db->prepare("UPDATE `posts` SET `view`=`view`+1 WHERE `id`=:id  AND `status`='1'");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();
        $this->db->commit();
    }

    public function checkMetaByTypeAndKey($post_type, $meta_key, $meta_value){

        $q=$this->db->prepare("
            SELECT 
             p.id AS `post_id` 
            FROM  `metas` AS `m`
            INNER JOIN `posts` AS `p` ON 
                p.`type`=:nov AND p.`status`!='2' AND m.rel=p.id AND
                m.`key`=:key_ AND m.`value`=:value_ AND m.`status`!='2'
                AND p.created_at >= (NOW() - INTERVAL 1 DAY)
            ");

        $q->bindParam(':nov', $post_type, PDO::PARAM_INT);
        $q->bindParam(':key_', $meta_key, PDO::PARAM_INT);
        $q->bindParam(':value_', $meta_value, PDO::PARAM_STR);
        $q->execute();

        return $q->fetch();
    }

    public function insertEmailReport($post_id, $email_id){
        $post=$this->db->prepare("
            INSERT INTO `email_report` SET 
            `post_id`=:post_id, `email_id`=:email_id,  `created_at`='".DATE_TIME."'
        ");
        $post->bindParam(':post_id', $post_id, PDO::PARAM_INT);
        $post->bindParam(':email_id', $email_id, PDO::PARAM_INT);
        $post->execute();
    }

    public function contactForm($nov, $images=[], $get_metas=[], $featured=false){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $status=3;
        $lang_id=DEF_LANG_ID;
        @$meta=isset($get_metas) && !empty($get_metas) ? $get_metas : $meta;

        $check_content=(isset($content) && !empty($content)) ? $content : '';
        @$check_parent=(isset($parent_id) && !empty($parent_id)) ? $parent_id : 0;
        $make_title=(isset($titles) ) ? implode(' ', $titles) : $title;

        $check_featured=(isset($featured) ) ? $featured : '';

        //1
        $post=$this->db->prepare("
            INSERT INTO `posts` SET 
            `type`=:nov, `parent`=:parent,  `created_at`='".DATE_TIME."', `author`=1, 
            `featured`=:featured,
            `status`='".$status."', `ip`='".IP."'
            
        ");
        $post->bindParam(':nov', $nov, PDO::PARAM_INT);
        $post->bindParam(':parent', $check_parent, PDO::PARAM_INT);
        $post->bindParam(':featured', $check_featured, PDO::PARAM_STR);
        $post->execute();
        $post_id=$this->db->lastInsertId();


        //2
        $post_tr=$this->db->prepare("
            INSERT INTO `posts_translate` SET 
            `post_id`=:post_id, `lang`=:lang_id, `title`=:title, `content`=:content, `status`='".$status."'
        ");

        if($nov==9){
            //feedback
            foreach ($GLOBALS['LANG_LIST'] as $k => $v){
                $post_tr->bindValue(':post_id', $post_id, PDO::PARAM_INT);
                $post_tr->bindValue(':lang_id', $v, PDO::PARAM_INT);
                $post_tr->bindValue(':title', $make_title, PDO::PARAM_STR);
                $post_tr->bindValue(':content', $check_content, PDO::PARAM_STR);
                $post_tr->execute();
            }

        }else{
            $post_tr->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $post_tr->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $post_tr->bindParam(':title', $make_title, PDO::PARAM_STR);
            $post_tr->bindParam(':content', $check_content, PDO::PARAM_STR);
            $post_tr->execute();
        }



        $c=$this->db->prepare("
            INSERT INTO `category_relationship` SET 
                `type`=:nov, `cat_id`=:cat_id, `post_id`=:post_id, `status`=1
            ");

        if (isset($cat_id) && !empty($cat_id) && is_numeric($cat_id) && $cat_id > 0){


            $c->bindParam(':nov', $nov, PDO::PARAM_INT);
            $c->bindParam(':cat_id', $cat_id, PDO::PARAM_INT);
            $c->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $c->execute();
        }

        if (isset($cats_ids) && !empty($cats_ids)  ){

            foreach ($cats_ids as $ids){
                $get_id=explode(',', $ids);

                foreach ($get_id as $id){
                    $c->bindParam(':nov', $nov, PDO::PARAM_INT);
                    $c->bindParam(':cat_id', $id, PDO::PARAM_INT);
                    $c->bindParam(':post_id', $post_id, PDO::PARAM_INT);
                    $c->execute();
                }
            }


        }

        //4
        $metas=$this->db->prepare("
            INSERT INTO `metas` 
                   (`type`, `rel`, `key`, `value`, `status`)
            VALUES(:nov, :rel, :sira, :deyer, :status)
        ");

        if (isset($meta)){
            foreach ($meta as $k => $v){
                $metas->bindParam(':nov', $nov, PDO::PARAM_INT);
                $metas->bindParam(':rel', $post_id, PDO::PARAM_INT);
                $metas->bindParam(':sira', $k, PDO::PARAM_INT);
                $metas->bindParam(':deyer', $v, PDO::PARAM_STR);
                $metas->bindParam(':status', $status, PDO::PARAM_INT);
                $metas->execute();

            }
        }

        if (isset($gallery) || isset($images) && !empty($images)){
            $img=(!isset($gallery) && !empty($gallery)) ? $gallery : $images;

            if (!empty($img)){
                foreach ($img as $k => $v){
                    $val=json_encode([$v]);

                    $metas->bindParam(':nov', $nov, PDO::PARAM_INT);
                    $metas->bindParam(':rel', $post_id, PDO::PARAM_INT);
                    $metas->bindParam(':sira', $k, PDO::PARAM_INT);
                    $metas->bindParam(':deyer', $val, PDO::PARAM_STR);
                    $metas->bindParam(':status', $status, PDO::PARAM_INT);
                    $metas->execute();
                }
            }
        }

        return $post_id;
    }


}
