<?php

if(!defined("check")){exit;}

class CategoryModel extends MainModel{

   // get cats
   public function getCats($sub=0){
        $type=TYPE;
        $lang_id=$this->def_lang_id;

        $q=$this->db->prepare("SELECT cat.id, cat.sub, tr.title, s.slug FROM `".CATEGORY."` AS `cat`  INNER JOIN
            `".CATEGORY_TRANSLATE."` AS `tr` ON
             tr.lang=:lang_id AND tr.cat=cat.id
             AND cat.sub=:sub_
             AND cat.rel=:type_ AND cat.status!='2'
             INNER JOIN `".SLUGS."` AS `s` ON s.type='1' AND s.rel=cat.id AND s.`status`!='2' AND s.lang='1'
             ORDER BY cat.order ASC
        ");
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();

   }


   //get cate width all data
   public function getCat(){
       $type=TYPE;
       $id=ID;

       $q=$this->db->prepare("
            SELECT c.id, c.sub, c.featured, c.status,
            l.id AS l_id, l.title AS l_title, tr.title, tr.content, s.slug
            FROM  `".CATEGORY."` AS `c`
            INNER JOIN `".CATEGORY_TRANSLATE."` AS `tr` INNER JOIN `slugs` AS `s`
            RIGHT JOIN `".LANGUAGES."` AS `l`  ON
            c.rel=:type_ AND c.id=:id AND c.status!='2'
            AND tr.cat=c.id AND tr.lang=l.id
            AND s.type='1' AND s.rel=c.id AND s.lang=l.id
            WHERE l.status!='2'"
       );
       $q->bindParam(':id', $id, PDO::PARAM_INT);
       $q->bindParam(':type_', $type, PDO::PARAM_INT);
       $q->execute();

       return $q->fetchAll();
   }

   //insert new category
   public function addCategory(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $type=TYPE;
        $featured_=($featured) ? $this->featured($featured): null;
        $status=($status) ? 1 : 0;

        $o=$this->db->prepare("SELECT MAX(`order`) AS `max` FROM `".CATEGORY."` WHERE `sub`=:sub AND `status`!='2'");
        $o->bindParam(':sub', $sub, PDO::PARAM_INT);
        $o->execute();
        $order_data=$o->fetch();
        $order=$order_data->max+1;


        $c=$this->db->prepare("INSERT INTO `".CATEGORY."` SET `rel`=:rel, `sub`=:sub_, `featured`=:featured, `created_at`='".DATE_TIME."', `order`=:order_, `status`=:status_");
        $c->bindParam(':rel', $type, PDO::PARAM_INT);
        $c->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $c->bindParam(':featured', $featured_, PDO::PARAM_STR);
        $c->bindParam(':order_', $order, PDO::PARAM_INT);
        $c->bindParam(':status_', $status, PDO::PARAM_INT);
        $c->execute();

        $cat_id=$this->db->lastInsertId();

        $cat_tr=$this->db->prepare("INSERT INTO `".CATEGORY_TRANSLATE."` SET `lang`=:lang,  `cat`=:cat, `title`=:title, `content`=:content, `status`=:status_");

        foreach($title as $k => $v){
            $content_=$content[$k];

            $cat_tr->bindParam(':lang', $k, PDO::PARAM_INT);
            $cat_tr->bindParam(':cat', $cat_id, PDO::PARAM_INT);
            $cat_tr->bindParam(':title', $v, PDO::PARAM_STR);
            $cat_tr->bindParam(':content', $content_, PDO::PARAM_STR);
            $cat_tr->bindParam(':status_', $status, PDO::PARAM_INT);
            $cat_tr->execute();
        }

        $slug_q=$this->db->prepare("INSERT INTO `".SLUGS."` SET `type`=1,  `rel`=:rel, `slug`=:slug, `lang`=:lang, `status`=:status_");

        foreach($slug as $k => $v){

            $slug_q->bindParam(':rel', $cat_id, PDO::PARAM_INT);
            $slug_q->bindParam(':slug', $v, PDO::PARAM_STR);
            $slug_q->bindParam(':lang', $k, PDO::PARAM_STR);
            $slug_q->bindParam(':status_', $status, PDO::PARAM_INT);
            $slug_q->execute();
        }


        return $cat_id;
   }


   //update category
   public function updateCategory(){
       @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
       $status=($status) ? 1 : 0;
       $id=ID;
       $type=TYPE;
       $featured_=($featured) ? $this->featured($featured): null;

       $this->db->beginTransaction();

       $up=$this->db->prepare("UPDATE `".CATEGORY."` SET `sub`=:sub_, `featured`=:featured, `status`=:status_ WHERE `id`=:id");
       $up->bindParam(':sub_', $sub, PDO::PARAM_INT);
       $up->bindParam(':featured', $featured_, PDO::PARAM_STR);
       $up->bindParam(':status_', $status, PDO::PARAM_INT);
       $up->bindParam(':id', $id, PDO::PARAM_INT);
       $up->execute();

       $this->db->commit();


       $ins=$this->db->prepare("INSERT INTO `".CATEGORY_TRANSLATE."` SET `title`=:title, `content`=:content, `status`=:status_, `lang`=:lang, `cat`=:cat");
       $up=$this->db->prepare("UPDATE `".CATEGORY_TRANSLATE."` SET `title`=:title, `content`=:content, `status`=:status_ WHERE `lang`=:lang AND `cat`=:cat");

       foreach($title as $k => $v){
           $content_=$content[$k];

           $yoxla=$this->db->prepare("SELECT `lang`, `cat` FROM `".CATEGORY_TRANSLATE."` WHERE `lang`=:lang AND `cat`=:cat");
           $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
           $yoxla->bindParam(':cat', $id, PDO::PARAM_INT);
           $yoxla->execute();


           if($yoxla->rowCount() > 0){

               $this->db->beginTransaction();


               $up->bindParam(':title', $v, PDO::PARAM_STR);
               $up->bindParam(':content', $content_, PDO::PARAM_STR);
               $up->bindParam(':status_', $status, PDO::PARAM_INT);
               $up->bindParam(':lang', $k, PDO::PARAM_INT);
               $up->bindParam(':cat', $id, PDO::PARAM_INT);
               $up->execute();

               $this->db->commit();


           }else{


               $ins->bindParam(':title', $v, PDO::PARAM_STR);
               $ins->bindParam(':content', $content_, PDO::PARAM_STR);
               $ins->bindParam(':status_', $status, PDO::PARAM_INT);
               $ins->bindParam(':lang', $k, PDO::PARAM_INT);
               $ins->bindParam(':cat', $id, PDO::PARAM_INT);
               $ins->execute();
           }

       }


       $slug_q=$this->db->prepare("INSERT INTO `".SLUGS."` SET `type`=1,  `rel`=:rel, `slug`=:slug, `lang`=:lang, `status`=:status_");
       $up=$this->db->prepare("UPDATE `".SLUGS."` SET `slug`=:slug, `status`=:status_ WHERE `type`=1 AND `lang`=:lang AND `rel`=:rel");

       foreach($slug as $k => $v){

           $yoxla=$this->db->prepare("SELECT `id` FROM `".SLUGS."` WHERE `type`=1 AND `lang`=:lang AND `rel`=:rel");
           $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
           $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
           $yoxla->execute();


           if($yoxla->rowCount() > 0){

               $this->db->beginTransaction();

               $up->bindParam(':slug', $v, PDO::PARAM_STR);
               $up->bindParam(':status_', $status, PDO::PARAM_INT);
               $up->bindParam(':lang', $k, PDO::PARAM_INT);
               $up->bindParam(':rel', $id, PDO::PARAM_INT);
               $up->execute();

               $this->db->commit();

           }else{
               $slug_q->bindParam(':rel', $cat_id, PDO::PARAM_INT);
               $slug_q->bindParam(':slug', $v, PDO::PARAM_STR);
               $slug_q->bindParam(':lang', $k, PDO::PARAM_STR);
               $slug_q->bindParam(':status_', $status, PDO::PARAM_INT);
               $slug_q->execute();
           }

       }


       $m=$this->db->prepare("SELECT `options` FROM `".SETTINGS."` WHERE id=1");
       $m->execute();
       $menus=$m->fetch();

       $menus=json_decode($menus->options);

       $menu_list=$menus->positions;


       return true;
   }


   //delete category
   public function deleteCategory($id){
        $this->db->beginTransaction();

        $up1=$this->db->prepare("UPDATE `".CATEGORY."` SET `status`=2 WHERE `id`=:id");
        $up1->bindParam(':id', $id, PDO::PARAM_INT);
        $up1->execute();

       $up2=$this->db->prepare("UPDATE `".CATEGORY_TRANSLATE."` SET `status`=2 WHERE `cat`=:id");
       $up2->bindParam(':id', $id, PDO::PARAM_INT);
       $up2->execute();

       $up3=$this->db->prepare("UPDATE `".CATEGORY_RELATIONSHIP."` SET `status`=2 WHERE `cat_id`=:id");
       $up3->bindParam(':id', $id, PDO::PARAM_INT);
       $up3->execute();

       $up4=$this->db->prepare("UPDATE `".SLUGS."` SET `status`=2 WHERE `type`=1 AND `rel`=:id");
       $up4->bindParam(':id', $id, PDO::PARAM_INT);
       $up4->execute();


       $this->db->commit();

   }


   //update category order
   public function orderCategory($data, $type, $sub=0){
       $up=$this->db->prepare("UPDATE `".CATEGORY."` SET `sub`=:sub, `order`=:order_ WHERE `id`=:id");

       foreach($data as $k => $v){
           $order=$k+1;
           $id=$v['id'];

           $this->db->beginTransaction();


           $up->bindParam(':sub', $sub, PDO::PARAM_INT);
           $up->bindParam(':order_', $order, PDO::PARAM_INT);
           $up->bindParam(':id', $id, PDO::PARAM_INT);
           $up->execute();

           $this->db->commit();


           if(!empty($v['children'])){
               $this->orderCategory($v['children'], $type, $v['id']);
           }

       }

   }


   //catnestable
   public function catNestable($sub=0){
       $li="";
       foreach($this->getCats($sub) as $k => $v){
           $li .="
                <li class='dd-item dd3-item' data-id='".$v->id."'>
                    <div class='dd-handle dd3-handle'></div>
                        <div class='dd3-content'>
                            <a href='".BASE_URL."?cont=category&act=edit&type=".$_GET['type']."&id=".$v->id."'> ".$v->title." <small>[".$v->id."][".$v->slug."]</small> 
                            </a>
                                <button type='button' class='btn btn-danger delete_category delete_category_btn' data-title='".$v->title."' data-id='".$v->id."' data-type='".$_GET['type']."' data-sub='".$sub."' ><i class='fa fa-times'></i></button>
                            
                        </div>
           ";

           if($this->catNestable($v->id)){
               $li.="<ol class='dd-list'>".$this->catNestable($v->id)."</ol>";
           }

           $li .="</li>";
       }

       return $li;
   }


   //cat option
   public function catOptions($sub=0, $minus=""){
       $option="";
       foreach($this->getCats($sub) as $k => $v){
           if(ACT=="edit" && $v->id!=ID) {
               $selected=(ACT=="edit" && $v->id==$this->getCat()[0]->sub) ? "selected" : "";
               $option .= "<option value='" . $v->id . "' $selected > $minus  ".$v->title."</option>";
           }elseif($_GET['act']=='all'){
               $option .= "<option value='" . $v->id . "'  > $minus  ".$v->title."</option>";
           }

           if($this->catOptions($v->id)){
               $option.=$this->catOptions($v->id, $minus."-");
           }
       }

       return $option;
   }

}
