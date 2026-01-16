<?php

if(!defined("check")){exit;}

class MenuModel extends MainModel{


    // get menus
    public function getMenus($sub=0){
        $type=TYPE;
        $lang_id=$this->def_lang_id;

        $q=$this->db->prepare("
            SELECT
          m.*, tr.title, tr.content
        FROM `".MENUS."` AS `m` JOIN `".MENUS_TRANSLATE."` AS `tr` ON
            m.type=:type_ AND m.status!='2'
            AND tr.menu_id=m.id AND tr.status!='2'
            AND tr.lang=:lang_id
            AND m.sub=:sub_
            ORDER BY m.order ASC
        ");
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }


    //get menu width all data
    public function getMenu(){
        $type=TYPE;
        $id=ID;

        $q=$this->db->prepare("
            SELECT m.*,
            l.id AS l_id, l.title AS l_title, tr.title, tr.content
            FROM  `".MENUS."` AS `m`
            INNER JOIN `".MENUS_TRANSLATE."` AS `tr`
            RIGHT JOIN `".LANGUAGES."` AS `l`  ON
            m.type=:type_ AND m.id=:id
            AND tr.menu_id=m.id AND tr.lang=l.id
            WHERE l.status!='2'"
        );
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }

    //insert new menu
    public function addMenu(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $type=TYPE;
        $featured_=($featured) ? $this->featured($featured): null;
        $status=($status) ? 1 : 0;
        $rel_id=(isset($rel_id)) ? $rel_id : 0;

        $o=$this->db->prepare("SELECT MAX(`order`) AS `max` FROM `".MENUS."` WHERE `sub`=:sub AND `type`=:type_ AND `status`!='2'");
        $o->bindParam(':sub', $sub, PDO::PARAM_INT);
        $o->bindParam(':type_', $type, PDO::PARAM_INT);
        $o->execute();
        $order_data=$o->fetch();
        $order=$order_data->max+1;

        $c=$this->db->prepare("INSERT INTO `".MENUS."` SET `type`=:type_, `sub`=:sub_, `rel_type`=:rel_type, `rel_id`=:rel_id, `featured`=:featured, `created_at`='".DATE_TIME."', `order`=:order_, `status`=:status_");
        $c->bindParam(':type_', $type, PDO::PARAM_INT);
        $c->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $c->bindParam(':rel_type', $rel_type, PDO::PARAM_INT);
        $c->bindParam(':rel_id', $rel_id, PDO::PARAM_INT);
        $c->bindParam(':featured', $featured_, PDO::PARAM_STR);
        $c->bindParam(':order_', $order, PDO::PARAM_INT);
        $c->bindParam(':status_', $status, PDO::PARAM_INT);
        $c->execute();

        $menu_id=$this->db->lastInsertId();

        $cat_tr=$this->db->prepare("INSERT INTO `".MENUS_TRANSLATE."` SET `lang`=:lang,  `menu_id`=:menu_id, `title`=:title, `content`=:content, `status`=:status_");

        foreach($title as $k => $v){
            $content_=$content[$k];

            $cat_tr->bindParam(':lang', $k, PDO::PARAM_INT);
            $cat_tr->bindParam(':menu_id', $menu_id, PDO::PARAM_INT);
            $cat_tr->bindParam(':title', $v, PDO::PARAM_STR);
            $cat_tr->bindParam(':content', $content_, PDO::PARAM_STR);
            $cat_tr->bindParam(':status_', $status, PDO::PARAM_INT);
            $cat_tr->execute();
        }


        return $menu_id;
    }


    //update menu
    public function updateMenu(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $status=($status) ? 1 : 0;
        $id=ID;
        $type=TYPE;
        $featured_=($featured) ? $this->featured($featured): null;
        $rel_id=($rel_id) ? $rel_id : 0;

        $this->db->beginTransaction();

        $up=$this->db->prepare("UPDATE `".MENUS."` SET `sub`=:sub_, `featured`=:featured, `status`=:status_, `rel_type`=:rel_type, `rel_id`=:rel_id WHERE `id`=:id");
        $up->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $up->bindParam(':featured', $featured_, PDO::PARAM_STR);
        $up->bindParam(':status_', $status, PDO::PARAM_INT);
        $up->bindParam(':rel_type', $rel_type, PDO::PARAM_INT);
        $up->bindParam(':rel_id', $rel_id, PDO::PARAM_INT);
        $up->bindParam(':id', $id, PDO::PARAM_INT);
        $up->execute();

        $this->db->commit();

        $ins=$this->db->prepare("INSERT INTO `".MENUS_TRANSLATE."` SET `title`=:title, `content`=:content, `status`=:status_, `lang`=:lang, `menu_id`=:menu_id");

        foreach($title as $k => $v){
            $content_=$content[$k];

            $yoxla=$this->db->prepare("SELECT `id` FROM `".MENUS_TRANSLATE."` WHERE `lang`=:lang AND `menu_id`=:menu_id");
            $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
            $yoxla->bindParam(':menu_id', $id, PDO::PARAM_INT);
            $yoxla->execute();


            if($yoxla->rowCount() > 0){

                $this->db->beginTransaction();

                $up=$this->db->prepare("UPDATE `".MENUS_TRANSLATE."` SET `title`=:title, `content`=:content, `status`=:status_ WHERE `lang`=:lang AND `menu_id`=:menu_id");
                $up->bindParam(':title', $v, PDO::PARAM_STR);
                $up->bindParam(':content', $content_, PDO::PARAM_STR);
                $up->bindParam(':status_', $status, PDO::PARAM_INT);
                $up->bindParam(':lang', $k, PDO::PARAM_INT);
                $up->bindParam(':menu_id', $id, PDO::PARAM_INT);
                $up->execute();

                $this->db->commit();
                

            }else{

                $ins->bindParam(':title', $v, PDO::PARAM_STR);
                $ins->bindParam(':content', $content_, PDO::PARAM_STR);
                $ins->bindParam(':status_', $status, PDO::PARAM_INT);
                $ins->bindParam(':lang', $k, PDO::PARAM_INT);
                $ins->bindParam(':menu_id', $id, PDO::PARAM_INT);
                $ins->execute();
            }

        }



        return true;
    }


    //delete menu
    public function deleteMenu($id, $type=1, $sub=0){

        $this->db->beginTransaction();

        $up1=$this->db->prepare("UPDATE `".MENUS."` SET `status`=2 WHERE `id`=:id");
        $up1->bindParam(':id', $id, PDO::PARAM_INT);
        $up1->execute();

        $up2=$this->db->prepare("UPDATE `".MENUS_TRANSLATE."` SET `status`=2 WHERE `menu_id`=:id");
        $up2->bindParam(':id', $id, PDO::PARAM_INT);
        $up2->execute();

        $this->db->commit();
    }


    //update menu order
    public function orderMenu($data, $type=1, $sub=0){

        $up=$this->db->prepare("UPDATE `".MENUS."` SET `sub`=:sub, `order`=:order_ WHERE `id`=:id");
        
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
                $this->orderMenu($v['children'], $type, $v['id']);
            }

        }

    }




    //menu nestable
    public function menuNestable($sub=0, $permission_list=[]){
        $li="";


        $view=($permission_list[1]['view']==1) ? true : false;
        $add=($permission_list[1]['add']==1) ? true : false;
        $edit=($permission_list[1]['edit']==1) ? true : false;
        $delete=($permission_list[1]['delete']==1) ? true : false;


        foreach($this->getMenus($sub) as $k => $v){
            $link=($edit) ? BASE_URL."?cont=menu&act=edit&type=".$_GET['type']."&id=".$v->id : 'javascript:';

            $li .="
                <li class='dd-item dd3-item' data-id='".$v->id."'>
                    <div class='dd-handle dd3-handle'></div>
                        <div class='dd3-content'>
                            <a href='".$link."'> ".strip_tags($v->title)." <small>[".$v->id."]</small>
                            </a>
                ";

            if ($delete){
                $li .="<button type='button' class='btn btn-danger delete_menu delete_category_btn' data-title='".strip_tags($v->title)."' data-id='".$v->id."' data-type='".$_GET['type']."' data-sub='".$sub."' ><i class='fa fa-times'></i></button>";
            }

            $li .="</div>";

            if($this->menuNestable($v->id, $permission_list)){
                $li.="<ol class='dd-list'>".$this->menuNestable($v->id, $permission_list)."</ol>";
            }

            $li .="</li>";
        }

        return $li;
    }


    //cat option
    public function menuOptions($sub=0, $minus=""){
        $option="";
        foreach($this->getMenus($sub) as $k => $v){
            if(ACT=="edit" && $v->id!=ID) {
                $selected=(ACT=="edit" && $v->id==$this->getMenu()[0]->sub) ? "selected" : "";

                $option .= "<option value='" . $v->id . "' $selected > $minus  ".$v->title."</option>";
            }elseif(ACT=='all'){
                $option .= "<option value='" . $v->id . "'  > $minus  ".$v->title."</option>";
            }

            if($this->menuOptions($v->id)){
                $option.=$this->menuOptions($v->id, $minus."-");
            }
        }

        return $option;
    }

}
