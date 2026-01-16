<?php

if(!defined('check')){exit;}

class DB {
    private static $instance = NULL;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance() {
        if (!isset(self::$instance)) {

            try{
                self::$instance=new PDO('mysql:host='.HOST_NAME.'; dbname='.DB_NAME.'; charset=utf8;', USER_NAME, PASSWORD);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
                self::$instance->query("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

            }catch (PDOException $e){
                exit((DEBUG) ? $e->getMessage() : null);
            }

        }
        return self::$instance;
    }


    public static function checkSlug($slug, $lang=1){
        $db=self::getInstance();
        $link=trim($slug);
        $stmt=$db->prepare("SELECT `type`, `rel` FROM `slugs` WHERE `slug`=:slug AND `slug`!='' AND lang=:lang AND `status` IN(1,3)");
        $stmt->bindParam(':slug', $link, PDO::PARAM_STR);
        $stmt->bindParam(':lang', $lang, PDO::PARAM_INT);
        $stmt->execute();

        unset($link);

        return $stmt->fetch();
    }

}