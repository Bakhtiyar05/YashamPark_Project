<?php

if(!defined("check")){exit;}

class CategoryModel extends Model{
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
            self::$instance=new CategoryModel($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }

    public function categoryDataById($cat_id){
        $stmt=$this->db->prepare("
             SELECT
				c.*,
				settings.`slug` AS `template`,
				s.`slug` AS `slug`,
				tr.title, tr.content
            FROM
            `settings`    
            INNER JOIN `category` AS `c` ON c.id=:cat_id AND c.rel = settings.id AND c.`status` = '1' AND settings.`status` = '1'
            INNER JOIN `slugs` AS `s` ON s.type =1  AND s.rel =:cat_id AND  s.lang =:lang AND s.`status` = '1'
            INNER JOIN `category_translate` AS `tr` ON tr.cat = c.id AND tr.lang =:lang AND tr.`status` = '1'
        ");
        $stmt->bindParam(':cat_id', $cat_id, PDO::PARAM_STR);
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->execute();
        $v=$stmt->fetch();

        $data = new stdClass();

        $data->id = $v->id;
        $data->type = $v->rel;
        $data->date = $v->created_at;
        $data->featured = (!empty($v->featured)) ? $this->replaceSource($v->featured) : null;
        $data->template = $v->template;
        $data->link = BASE_URL."/".$this->lang_slug.$v->slug;
        $data->title = $v->title;
        $data->content = $v->content;

        return $data;
    }

    public function categoryData(){
        $stmt=$this->db->prepare("
             SELECT
				c.*,
				settings.`slug` AS `template`,
				s.`slug` AS `slug`,
				tr.title, tr.content
            FROM
            `settings`    
            INNER JOIN `category` AS `c` ON c.rel = settings.id AND c.`status` = '1' AND settings.`status` = '1'
            INNER JOIN `slugs` AS `s` ON s.type = '1' AND s.slug =:slug AND s.lang =:lang AND s.rel = c.id AND s.`status` = '1'
            INNER JOIN `category_translate` AS `tr` ON tr.cat = c.id AND tr.lang =:lang AND tr.`status` = '1'
        ");
        $stmt->bindParam(':slug', $this->slug, PDO::PARAM_STR);
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->execute();
        $v=$stmt->fetch();

        $data = new stdClass();

        $data->id = $v->id;
        $data->type = $v->rel;
        $data->date = $v->created_at;
        $data->featured = (!empty($v->featured)) ? $this->replaceSource($v->featured) : null;
        $data->template = $v->template;
        $data->link = BASE_URL."/".$this->lang_slug.$this->slug;
        $data->title = $v->title;
        $data->content = $v->content;

        return $data;
    }

    public function postsByCategoryId($cat_ids, $show_limit=false, $paginate=false, $order_by="p.created_at DESC"){
        $start=0;
        $limit=LIMIT;

        if($show_limit && $paginate){
            $start=(PAGE-1) * $show_limit;
            $limit=$show_limit;

        }elseif($show_limit){
            $limit=$show_limit;
        }

        /**/
        $q_query="";
        $parent_query="";
        $cat_query="";
        $cat_join_type=" INNER JOIN ";
        $meta_join="";

        /**/

        $stmt=$this->db->prepare("
            SELECT
              SQL_CALC_FOUND_ROWS
				p.*,
				p_tr.title, p_tr.content, p_tr.excerpt,
				s3.slug AS slug,	
				`set`.`slug` AS `s_slug`,
				CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
				GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
				GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
				GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
				GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`,
				(SELECT `title` FROM `posts_translate` WHERE post_id=p.parent AND `lang`=:lang AND `status`=1) AS `parent_name`
            FROM 
            `category` AS `c` 
            ".$cat_join_type." `category_relationship` AS `rel` ON
            FIND_IN_SET(rel.cat_id, :cat_id) AND rel.`status` ='1' AND FIND_IN_SET(c.id, :cat_id) AND c.`status` = '1'
            ".$cat_query."
            INNER JOIN `settings` AS `set` ON c.rel=`set`.id AND `set`.status='1'
            INNER JOIN `posts` AS `p` ON p.id=rel.post_id AND p.`status`='1'
            ".$meta_join."
            INNER JOIN `posts_translate` AS `p_tr` ON p_tr.post_id=p.id AND p_tr.lang=:lang AND p_tr.`status`='1'
             ".$parent_query."
            ".$q_query."
            LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
            LEFT JOIN `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.`status`='1'
            LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang AND s2.`status`='1'
            LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang AND c_tr.`status`='1'
            LEFT JOIN  `slugs` AS `s3` ON s3.type=`p`.type AND s3.rel=p.id AND s3.lang=:lang AND s3.`status`='1' 
            GROUP BY p.id
            ORDER BY ".$order_by."
            LIMIT :start, :limit ;
            SELECT FOUND_ROWS() AS `total`
        ");

        $cat_id=(is_array($cat_ids)) ? implode(',', $cat_ids) : $cat_ids;

        $stmt->bindParam(':cat_id', $cat_id, PDO::PARAM_STR);
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':start', $start, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);


        $stmt->execute();
        $data=$stmt->fetchAll();


        $stmt->nextRowset();
        $t = $stmt->fetch();

        return (object)array(
            'data' => $this->returnData($data),
            'total' => $t->total
        );

    }

    public function postByCategory($show_limit=false, $paginate=false, $slug=false){
        $start=0;
        $limit=LIMIT;
        $slug=($slug) ? $slug : $this->slug;

        if($show_limit && $paginate){
            $start=(PAGE-1)* $show_limit;
            $limit=$show_limit;

        }elseif($show_limit){
            $limit=$show_limit;
        }

        /**/
        $q_query="";
        $parent_query="";
        $cat_query="";
        $cat_join_type=" LEFT JOIN ";

        $bind_param=true;


        $check_q=(isset($_GET['q']) && !empty($_GET['q'])) ? $_GET['q'] : null;
        $check_parent=(isset($_GET['parent_id']) && !empty($_GET['parent_id']) && is_numeric($_GET['parent_id']) && $_GET['parent_id'] > 0) ? $_GET['parent_id'] : 0;
        $check_cat=(isset($_GET['cat_id']) && !empty($_GET['cat_id']) && is_numeric($_GET['cat_id']) && $_GET['cat_id'] > 0) ? $_GET['cat_id'] : 0;

        $q_query=(!is_null($check_q)) ? " AND ( `tr`.title LIKE CONCAT('%', :q, '%') ) " : "";
        $parent_query=($check_parent > 0) ? " AND p.`parent`=:parent_id " : "";
        $cat_query=($check_cat > 0) ? " AND c_rel.`cat_id`=:cat_id " : "";

        if ($check_cat > 0){
            $cat_join_type=" INNER JOIN ";
        }
        /**/

        $stmt=$this->db->prepare("
            SELECT
              SQL_CALC_FOUND_ROWS
				p.*,
				p_tr.title, p_tr.content, p_tr.excerpt,
				s3.slug AS slug,	
				`set`.`slug` AS `s_slug`,
				CONCAT(a.`name`, ' ', a.`surname`) AS `author_name`,
				GROUP_CONCAT(DISTINCT(s2.slug)) AS `cat_slug`,
				GROUP_CONCAT(DISTINCT(c_tr.title)) AS `cat_title`,
				GROUP_CONCAT(DISTINCT(c_tr.content)) AS `cat_content`,
				GROUP_CONCAT(DISTINCT(c_tr.cat)) AS `cat_ids`
            FROM
            `slugs` AS `s1`
            INNER JOIN `category` AS `c` ON s1.slug=:slug AND s1.lang=:lang AND s1.rel=c.id AND s1.`status`='1' AND s1.type='1' AND c.`status` = '1'
            INNER JOIN `category_relationship` AS `rel` ON rel.cat_id=c.id AND rel.`status` ='1'
            INNER JOIN `settings` AS `set` ON c.rel=`set`.id AND `set`.status='1'
            INNER JOIN `posts` AS `p` ON p.id=rel.post_id AND p.`status`='1' ".$parent_query."
            INNER JOIN `posts_translate` AS `p_tr` ON p_tr.post_id=p.id AND p_tr.lang=:lang AND p_tr.`status`='1' ".$q_query."
            LEFT JOIN `admins` AS `a` ON a.id=p.author AND a.`status`='1'
            ".$cat_join_type." `category_relationship` AS `c_rel` ON c_rel.post_id=p.id  AND c_rel.type=p.type AND c_rel.`status`='1' ".$cat_query."
            LEFT JOIN `slugs` AS `s2` ON s2.type='1' AND s2.rel=c_rel.cat_id AND s2.lang=:lang AND s2.`status`='1'
            LEFT JOIN `category_translate` AS `c_tr` ON c_tr.cat=c_rel.cat_id AND c_tr.lang=:lang AND c_tr.`status`='1'
            LEFT JOIN  `slugs` AS `s3` ON s3.type=`set`.id AND s3.rel=p.id AND s3.lang=:lang AND s3.`status`='1'
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :start, :limit ;
            SELECT FOUND_ROWS() AS `total`
        ");
        $stmt->bindParam(':slug', $slug, PDO::PARAM_STR);
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':start', $start, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);

        if ($bind_param){
            if (!is_null($check_q)){
                $stmt->bindParam(':q', $check_q, PDO::PARAM_STR);
            }

            if ($check_parent > 0){
                $stmt->bindParam(':parent_id', $check_parent, PDO::PARAM_INT);
            }

            if ($check_cat > 0){
                $stmt->bindParam(':cat_id', $check_cat, PDO::PARAM_INT);
            }
        }

        $stmt->execute();
        $data=$stmt->fetchAll();

        $stmt->nextRowset();
        $t = $stmt->fetch();

        return (object)array(
            'data' => $this->returnData($data),
            'total' => $t->total
        );

    }

    //get category by setting
    public function getCategories($setting, $sub=0){
        $stmt=$this->db->prepare("
            SELECT
            sett.slug AS `template`,
            c.*,
            tr.title, tr.content,
            s.slug
            FROM `settings` AS `sett`
            INNER JOIN `category` AS `c` ON 
            sett.id=:setting AND c.rel=sett.id AND c.sub=:sub AND c.status='1' AND sett.status='1'
            INNER JOIN `category_translate` AS `tr` ON tr.cat=c.id AND tr.lang=:lang AND tr.status='1'
            INNER JOIN `slugs` AS `s` ON s.type='1' AND s.rel=c.id AND s.lang=:lang AND s.status='1'
            ORDER BY c.`order` ASC
        ");
        $stmt->bindParam(':lang', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':setting', $setting, PDO::PARAM_STR);
        $stmt->bindParam(':sub', $sub, PDO::PARAM_INT);
        $stmt->execute();
        $query=$stmt->fetchAll();

        return $this->makeCatArray($query, $setting);
    }

    //private methods
    private function makeCatArray($data, $setting){
        if(!empty((array)$data)){
            $array=array();
            foreach($data as $k => $v){
                $array[]=array(
                    'id' => $v->id,
                    'type' => $v->rel,
                    'link' => BASE_URL."/".$this->lang_slug.$v->slug,
                    'featured' => (!empty($v->featured)) ? $this->replaceSource($v->featured) : null,
                    'slug' => $v->slug,
                    'template' => $v->template,
                    'title' => $v->title,
                    'content' => $v->content,
                    'subs' => $this->getCategories($setting, $v->id)
                );

            }

            return $array;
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
            return str_replace(array(APP_PRE, '../', 'uploads/', '\\'), array(BASE_URL.'/uploads', '', BASE_URL.'/uploads/', '/'), $data);
        }

    }
}
