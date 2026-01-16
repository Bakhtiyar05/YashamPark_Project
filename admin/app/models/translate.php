<?php

if(!defined("check")){exit;}

class TranslateModel extends MainModel{

    public function getTranslateByLang($lang, $tr){

        $q=$this->db->prepare("
            SELECT * FROM `".TRANSLATE_LIST."` WHERE `tr_id`=:tr_id AND `lang`=:lang
        ");
        $q->bindParam(':tr_id', $tr, PDO::PARAM_INT);
        $q->bindParam(':lang', $lang, PDO::PARAM_INT);
        $q->execute();

        return $q->fetch();
    }

    public function getTranslate(){
        $id=ID;

        $q=$this->db->prepare("
            SELECT
            t.*, tl.`value`
            FROM `translate` AS `t` INNER JOIN `translate_list` AS `tl` ON
            t.id=:id AND tl.tr_id=t.id AND t.`status`!='2' AND tl.`status`!='2'
            WHERE tl.`value`!=''
            ORDER BY tl.id ASC
        ");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetch();
    }

    public function getTranslates($limit_q='', $axtar=false, $total=false){

        $search='';
        if(isset($axtar) && !empty($axtar)){
            $search=" AND ( l.`value` LIKE CONCAT('%', :axtar, '%')  OR  tr.`key` LIKE CONCAT('%', :axtar, '%') )";
        }

        $q=$this->db->prepare("
           SELECT 
           SQL_CALC_FOUND_ROWS
           tr.id, tr.key, GROUP_CONCAT(l.value SEPARATOR '||') AS `titles`, tr.`status`
            FROM `translate`  AS `tr` INNER JOIN `translate_list` AS `l`
            ON tr.`status`!=2 AND l.`status`!=2 
            ".$search."
            INNER JOIN `languages` AS `lang` ON
            l.lang=lang.id AND l.tr_id=tr.id AND lang.`status`!=2
            GROUP BY tr.id
            ORDER BY tr.id DESC
             ".$limit_q.";
             SELECT FOUND_ROWS() AS `total`
             ");

        if (isset($axtar) && !empty($axtar)){
            $q->bindParam(':axtar', $axtar, PDO::PARAM_STR);
        }

        $q->execute();
        $data=$q->fetchAll();
        $row=$q->rowCount();

        $q->nextRowset();
        $total = $q->fetch();

        return (object)array(
            'data' => $data,
            'total' => $total->total,
            'row' => $row
        );
    }

    //check key
    public function checkKey($key, $edit=false, $count=0){


        if($edit){
            $q=$this->db->prepare("SELECT `id`, `key` FROM `".TRANSLATE."` WHERE `key`=:key_ AND `id`!=:id AND `status`!=2");
            $q->bindParam(':key_', $key, PDO::PARAM_STR);
            $q->bindParam(':id', $edit, PDO::PARAM_INT);
            $q->execute();


        }else{
            $q=$this->db->prepare("SELECT `id`, `key` FROM `".TRANSLATE."` WHERE `key`=:key_ AND `status`!=2");
            $q->bindParam(':key_', $key, PDO::PARAM_STR);
            $q->execute();

        }


        if($q->rowCount() > 0){
            $count++;

            for($i=0; $i<$count; $i++){
                $key=str_replace(array($i, '_'), array('', ''), $key);
            }

            $key=$key."_".$count;

            return $this->checkKey($key, $edit, $count);
        }else{
            return $key;
        }
    }

    //add translate
    public function addTranslate(){
        if(!DEVELOPER_MODE){header('location: '.BASE_URL); exit;}

        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $status=($status) ? 1 : 0;

        $q=$this->db->prepare("INSERT INTO `".TRANSLATE."` SET `key`=:key_, `date`='".DATE_TIME."', `status`=:status");
        $q->bindParam(':key_', $key, PDO::PARAM_STR);
        $q->bindParam(':status', $status, PDO::PARAM_INT);
        $q->execute();

        $tr_id=$this->db->lastInsertId();

        $tr=$this->db->prepare("INSERT INTO `".TRANSLATE_LIST."` SET `tr_id`=:tr_id, `lang`=:lang, `value`=:value_, `status`=:status");

        foreach($value as $k => $v){

            $tr->bindParam(':tr_id', $tr_id, PDO::PARAM_INT);
            $tr->bindParam(':lang', $k, PDO::PARAM_INT);
            $tr->bindParam(':value_', $v, PDO::PARAM_STR);
            $tr->bindParam(':status', $status, PDO::PARAM_INT);
            $tr->execute();
        }



        return $tr_id;
    }

    //update translate
    public function updateTranslate(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $status=($status) ? 1 : 0;
        $id=ID;

        $this->db->beginTransaction();

        $up=$this->db->prepare("UPDATE `".TRANSLATE."` SET `key`=:key_, `status`=:status_ WHERE `id`=:id");
        $up->bindParam(':key_', $key, PDO::PARAM_STR);
        $up->bindParam(':status_', $status, PDO::PARAM_INT);
        $up->bindParam(':id', $id, PDO::PARAM_INT);
        $up->execute();

        $this->db->commit();

        $ins=$this->db->prepare("INSERT INTO `".TRANSLATE_LIST."` SET `tr_id`=:tr_id, `lang`=:lang, `status`=:status_, `value`=:value_");
        $up=$this->db->prepare("UPDATE `".TRANSLATE_LIST."` SET `value`=:value_, `status`=:status_ WHERE `tr_id`=:tr_id AND `lang`=:lang");

        foreach($value as $k => $v){

            $yoxla=$this->db->prepare("SELECT `id` FROM `".TRANSLATE_LIST."` WHERE `lang`=:lang AND `tr_id`=:tr_id");
            $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
            $yoxla->bindParam(':tr_id', $id, PDO::PARAM_INT);
            $yoxla->execute();

            if($yoxla->rowCount() > 0){

                $this->db->beginTransaction();


                $up->bindParam(':value_', $v, PDO::PARAM_STR);
                $up->bindParam(':status_', $status, PDO::PARAM_INT);
                $up->bindParam(':lang', $k, PDO::PARAM_INT);
                $up->bindParam(':tr_id', $id, PDO::PARAM_INT);
                $up->execute();

                $this->db->commit();


            }else{

                $ins->bindParam(':tr_id', $id, PDO::PARAM_STR);
                $ins->bindParam(':value_', $v, PDO::PARAM_STR);
                $ins->bindParam(':status_', $status, PDO::PARAM_INT);
                $ins->bindParam(':lang', $k, PDO::PARAM_INT);
                $ins->execute();
            }
        }




        return true;
    }

    public function deleteTranslate($ids){
        if(!DEVELOPER_MODE){header('location: '.BASE_URL); exit;}

        if(is_array($ids)){
            foreach($ids as $id){
                $this->upDelTr($id);
            }
        }else{
            $this->upDelTr($ids);
        }

        return true;
    }

    //delete post or posts
    private function upDelTr($id){
        if(!DEVELOPER_MODE){header('location: '.BASE_URL); exit;}
        $update=array('status' => '2');

        $this->db->beginTransaction();

        $up1=$this->db->prepare("UPDATE `".TRANSLATE."` SET `status`=2 WHERE `id`=:id");
        $up1->bindParam(':id', $id, PDO::PARAM_INT);
        $up1->execute();

        $up2=$this->db->prepare("UPDATE `".TRANSLATE_LIST."` SET `status`=2 WHERE `tr_id`=:id");
        $up2->bindParam(':id', $id, PDO::PARAM_INT);
        $up2->execute();

        $this->db->commit();

    }
}
