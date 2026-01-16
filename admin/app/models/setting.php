<?php

if(!defined("check")){exit;}

class SettingModel extends MainModel{


    public function getSystemLanguages(){
        $q=$this->db->prepare("SELECT `id`, `title`, `slug`, `cms_default` FROM `".LANGUAGES."` WHERE `status`=1 AND `cms`=1");
        $q->execute();

        return $q->fetchAll();
    }

    public function updateSystemLanguge(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $this->db->beginTransaction();

        $q=$this->db->prepare("UPDATE `".LANGUAGES."` SET `cms_default`=0 WHERE `cms`=1");
        $q->execute();

        $q2=$this->db->prepare("UPDATE `".LANGUAGES."` SET `cms_default`=1 WHERE `id`=:id");
        $q2->bindParam(':id', $system_language, PDO::PARAM_INT);
        $q2->execute();

        $this->db->commit();

        return true;
    }
}
