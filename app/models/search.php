<?php

if(!defined('check')){exit;}

class SearchModel extends Model{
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
            self::$instance=new SearchModel($lang_id, $lang_slug, $slug);
        }

        return self::$instance;
    }


    public function search($query, $show_limit=false, $paginate=false){
        $start=0;
        $limit=LIMIT;

        if($show_limit && $paginate){
            $start=(PAGE-1) * $show_limit;
            $limit=$show_limit;

        }elseif($show_limit){
            $limit=$show_limit;
        }

        $stmt=$this->db->prepare(" 
              SELECT 
              SQL_CALC_FOUND_ROWS
            p.id, p.featured,
            tr.title,
            (SELECT CONCAT('".BASE_URL."/', '".$this->lang_slug."', s.`slug`) FROM `slugs` AS `s` WHERE s.type=p.type AND s.rel=p.id AND s.lang=:lang_id AND s.`status`=1) AS `link`
            FROM `posts` AS `p` INNER JOIN posts_translate AS `tr` ON
            p.type IN(6,8,10,21,22,23,24,25) AND p.`status`=1 AND tr.post_id=p.id AND
            tr.title LIKE CONCAT('%', :q, '%') AND
            tr.lang=:lang_id AND tr.`status`=1
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :basla, :son ;
            SELECT FOUND_ROWS() AS `total`
        ");

        $stmt->bindParam(':q', $query, PDO::PARAM_STR);
        $stmt->bindParam(':lang_id', $this->lang_id, PDO::PARAM_INT);
        $stmt->bindParam(':basla', $start, PDO::PARAM_INT);
        $stmt->bindParam(':son', $limit, PDO::PARAM_INT);
        $stmt->execute();


        $data=$stmt->fetchAll();

        $stmt->nextRowset();
        $t = $stmt->fetch();

        return (object)array(
            'data' => $data,
            'total' => $t->total
        );

    }


}