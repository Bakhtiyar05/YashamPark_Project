<?php

if(!defined("check")){exit;}

class HomeModel extends MainModel{

    //get site data
    public function getSiteData(){

        $q=$this->db->prepare("SELECT `options` FROM `".SETTINGS."` WHERE `id`='3'");
        $q->execute();

        return $q->fetch();
    }

    //get data for chart
    public function getChartData(){


        $q=$this->db->prepare("
            SELECT s.title AS `category`, COUNT(p.id) AS `value` FROM `".SETTINGS."` AS `s` INNER JOIN `".POSTS."` AS `p` ON
            s.status!='2' AND s.id>'5' AND p.type=s.id AND p.status!='2'
            GROUP BY p.type
        ");
        $q->execute();

        return $q->fetchAll();
    }

    //update site info
    public function updateSiteData(){
        $options=array();

        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        foreach($title as $k => $v){
            $options['title'][$k]=$v;
            $options['description'][$k]=$description[$k];
            $options['keywords'][$k]=$keywords[$k];

        }

        $options['google_index']=(isset($index)) ? 1 : 0;

        $options=json_encode($options);

        $this->db->beginTransaction();

        $up=$this->db->prepare("UPDATE `".SETTINGS."` SET `options`=:options WHERE `id`=3");
        $up->bindParam(':options', $options, PDO::PARAM_STR);
        $up->execute();

        $this->db->commit();

    }
}
