<?php

if(!defined("check")){exit;}

class MenuTypeModel extends MainModel{


    private function getSettings(){
        $q=$this->db->prepare("SELECT `id`, `title` FROM `".SETTINGS."` WHERE `status`='1'");
        $q->execute();

        return $q->fetchAll();
    }


    //get category by setting
    public function getCategory($setting, $sub=0){
        $lang_id=$this->def_lang_id;

        $q=$this->db->prepare("
            SELECT c.id, c.sub, tr.title
            FROM  `".CATEGORY."` AS `c` JOIN `".CATEGORY_TRANSLATE."` AS `tr` ON
            c.rel=:rel AND c.rel!='6' AND c.sub=:sub_ AND c.status='1'
            AND tr.lang=:lang_id AND tr.cat=c.id AND tr.status='1'
            ORDER BY c.order ASC
        ");
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $q->bindParam(':rel', $setting, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }


    public function getCategoryOption($edit=false, $sub=0, $setting=true, $minus=""){
        $option="";

        foreach($this->getSettings() as $s){
            if($setting) {
                $option .= "<optgroup label='".$s->title."'>";
            }

            foreach($this->getCategory($s->id, $sub) as $k => $v){
                $selected=($edit && $edit==$v->id) ? "selected" : "";

                $option.="<option value='".$v->id."' $selected >".$minus." ".$v->title."</option>";

                if($this->getCategory($s->id, $v->id)){
                    $option.=$this->getCategoryOption($edit, $v->id, false, $minus."-");
                }
            }

            if($setting){
                $option.="</optgroup>";
            }
        }

        return $option;
    }


    //get post by setting
    public function getPost($setting){
        $lang_id=$this->def_lang_id;

        $q=$this->db->prepare("
           SELECT p.id, tr.title
            FROM  `".POSTS."` AS `p` JOIN `".POSTS_TRANSLATE."` AS `tr` ON
            p.type=:type_ AND p.status='1'
            AND tr.lang=:lang_id AND tr.post_id=p.id AND tr.status='1'
            WHERE p.type!='6'
            ORDER BY p.id ASC
        ");
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->bindParam(':type_', $setting, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();


    }

    public function getPostOption($edit=false, $setting=true){
        $option="";

        foreach($this->getSettings() as $s){

            if($setting && $s->id!=6) {
                $option .= "<optgroup label='".$s->title."'>";
            }

            foreach($this->getPost($s->id) as $k => $v){
                $selected=($edit && $edit==$v->id) ? "selected" : "";

                $option.="<option value='".$v->id."' $selected >".$v->title."</option>";
            }

            if($setting && $s->id!=6){
                $option.="</optgroup>";
            }
        }

        return $option;
    }


    //get post by setting
    public function getPage(){
        $lang_id=$this->def_lang_id;

        $q=$this->db->prepare("
           SELECT p.id, tr.title
            FROM  `".POSTS."` AS `p` JOIN `".POSTS_TRANSLATE."` AS `tr` ON
            p.type='6' AND p.status='1'
            AND tr.lang=:lang_id AND tr.post_id=p.id AND tr.status='1'
            ORDER BY p.id DESC
        ");
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }

    public function getPagesOptions($edit=false){
        $option="";
        $option .= "<optgroup label='Səhifələr''>";

        foreach($this->getPage() as $k => $v){
            $selected=($edit && $edit==$v->id) ? "selected" : "";

            $option.="<option value='".$v->id."' $selected >".$v->title."</option>";
        }

        $option.="</optgroup>";

        return $option;
    }
}