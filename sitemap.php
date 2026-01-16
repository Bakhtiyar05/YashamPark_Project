<?php
define('check', true);
define('FILE_PATH', str_replace(array('sitemap.php', '\\'), array('', '/'), __FILE__));

require_once FILE_PATH.'app/config/config.php';
require_once FILE_PATH.'app/libs/db.php';


class Sitemap{
    private $db;

    public function __construct()
    {
        $this->db=DB::getInstance();
    }

    public function getSlugs($lang=1){

        $q=$this->db->prepare("
            SELECT 
               `slug`, 
            (CASE 
                WHEN `type`=1 THEN
                (SELECT DATE_FORMAT(`created_at`, '%Y-%m-%d') FROM `category` WHERE id=`rel` AND `status`=1 LIMIT 1)
            ELSE
                (SELECT DATE_FORMAT(`created_at`, '%Y-%m-%d') FROM `posts` WHERE id=`rel` AND `status`=1 LIMIT 1)
            END) AS `created_at`
            FROM `slugs` WHERE
            `status`='1' AND `slug`!='' AND `lang`=:lang
         ");
        $q->bindParam(':lang', $lang, PDO::PARAM_INT);
        $q->execute();
        return $q->fetchAll();
    }




    public function __destruct()
    {
       unset($this->db);
    }
}

$sitemap=new Sitemap();


header("Content-type: text/xml");
echo '<?xml version="1.0" encoding="UTF-8" ?>';
echo '<urlset xmlns="http://www.google.com/schemas/sitemap/0.84" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.google.com/schemas/sitemap/0.84 http://www.google.com/schemas/sitemap/0.84/sitemap.xsd"><url>
    <loc>'.BASE_URL.'</loc>
    <priority>1.00</priority>
</url>';

$slugs_az=$sitemap->getSlugs(1);


foreach ($slugs_az as $k => $v){
    echo "<url>
                <loc>".BASE_URL."/".$v->slug."</loc>
                <lastmod>".$v->created_at."</lastmod>
            </url>";
}

$slugs_en=$sitemap->getSlugs(2);


foreach ($slugs_en as $k => $v){
    echo "<url>
                <loc>".BASE_URL."/en/".$v->slug."</loc>
                <lastmod>".$v->created_at."</lastmod>
            </url>";
}

echo '</urlset>';

?>
