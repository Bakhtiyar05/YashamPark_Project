<?php
define('check', true);
define('FILE_PATH', str_replace(array('sitemap_images.php', '\\'), array('', '/'), __FILE__));

require_once FILE_PATH.'app/config/config.php';
require_once FILE_PATH.'app/libs/db.php';


/* sitemap defines */
define('SHOW_LIMIT', 800);
define('SITEMAP_XML', 'sitemap.xml');
define('SITEMAP_IMAGES_XML', 'sitemap-images');

class Sitemap
{
    private $db;

    public function __construct()
    {
        $this->db = DB::getInstance();
    }

    public function getImagesByType($type, $gallery_id, $page=1, $total=false){
        $start=($page-1) * SHOW_LIMIT;
        $show_limit=SHOW_LIMIT;

        $limit=(!$total) ? ' LIMIT '.$start.', '.$show_limit : null;

        //(SELECT `value` FROM `metas` WHERE `type`=15 AND rel=p.id AND `key`=1 AND `status`=1) AS `adr`,

        $q=$this->db->prepare("
                        SELECT 
                        p.id,
                        m.value AS `images`,
                        tr.title,
                        s.slug
                        FROM `posts` AS `p` INNER JOIN `metas` AS `m` ON 
                        p.type=:nov AND m.`type` = p.type AND m.rel=p.id AND m.`key`=:acar AND m.value!='' AND p.`status`=1 AND m.`status`=1
                        INNER JOIN `posts_translate` AS `tr` ON 
                        tr.post_id=p.id AND tr.lang=1 AND tr.`status`=1
                        INNER JOIN `slugs` AS `s` ON
                        s.type=p.type AND s.rel=p.id AND s.`status`=1
                        GROUP BY p.id 
                        ORDER BY p.created_at DESC
                         ");
        $q->bindParam(':acar', $gallery_id, PDO::PARAM_INT);
        $q->bindParam(':nov', $type, PDO::PARAM_INT);
        $q->execute();
        return ($total) ? $q->rowCount() : $q->fetchAll();
    }

    public function __destruct()
    {
        unset($this->db);
    }
}

$sitemap=new Sitemap();

header('Content-type: application/xml; charset="utf8" ',true);

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\"
        xmlns:image=\"http://www.google.com/schemas/sitemap-image/1.1\">
";

$data=$sitemap->getImagesByType(15, 12);

if(!empty($data)){
    foreach ($data as $k => $v){
        echo "
            <url>
                <loc>".BASE_URL."/".$v->slug."</loc>";

            $images=json_decode($v->images, true);
            if(!empty($images)){
                foreach ($images as $img){
                    echo "
                        <image:image>
                          <image:loc>".BASE_URL."/".str_replace("\\", "/", $img)."</image:loc>
                          <image:title>".strip_tags($v->title)."</image:title>
                          <image:geo_location>Azerbaijan, Baku</image:geo_location>
                        </image:image>
                    ";
                }
            }

            echo "</url>";
    }
}

echo "</urlset>";


?>