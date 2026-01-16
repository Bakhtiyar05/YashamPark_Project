<?php

if(!defined("check")){exit;}

class PostModel extends MainModel{


    //insert new post
    public function insertPost(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $status=(isset($custom_status)) ? $custom_status : ((isset($status)) ? 1 : 0);
        $type=TYPE;
        $parent=(isset($parent)) ? implode(',', $parent) : 0;
        $parent2=(isset($parent2)) ? implode(',', $parent2) : 0;
        $parent3=(isset($parent3)) ? implode(',', $parent3) : 0;
        @$author=($author) ? $author : 1;
        @$featured_=(isset($featured) && !empty($featured)) ? $this->featured($featured) : null;
        @$post_file=(isset($post_file) && !empty($post_file)) ? $this->featured($post_file) : null;
        @$template=($template) ? $template : 0;
        $order_by = (isset($order_by)) ? $order_by : 0;

        $c=$this->db->prepare("INSERT INTO `".POSTS."` SET 
        `type`=:type_, `parent`=:parent,  `parent2`=:parent2, `parent3`=:parent3, `author`=:author, `featured`=:featured, 
        `post_file`=:post_file, `template`=:template,
        `created_at`=:created_at, `order_by`=:order_by, `status`=:status_");
        $c->bindParam(':type_', $type, PDO::PARAM_INT);
        $c->bindParam(':parent', $parent, PDO::PARAM_STR);
        $c->bindParam(':parent2', $parent2, PDO::PARAM_STR);
        $c->bindParam(':parent3', $parent3, PDO::PARAM_STR);
        $c->bindParam(':author', $author, PDO::PARAM_INT);
        $c->bindParam(':featured', $featured_, PDO::PARAM_STR);
        $c->bindParam(':post_file', $post_file, PDO::PARAM_STR);
        $c->bindParam(':template', $template, PDO::PARAM_INT);
        $c->bindParam(':created_at', $created_at, PDO::PARAM_STR);
        $c->bindParam(':order_by', $order_by, PDO::PARAM_INT);
        $c->bindParam(':status_', $status, PDO::PARAM_INT);
        $c->execute();

        $post_id=$this->db->lastInsertId();

        $post_tr=$this->db->prepare("INSERT INTO `".POSTS_TRANSLATE."` SET `lang`=:lang,  `post_id`=:post_id, `title`=:title, `content`=:content, `excerpt`=:excerpt, `status`=:status_");

        foreach($title as $k => $v){
            $content_=($content[$k]) ? $content[$k] : '';
            $excerpt_=($excerpt[$k]) ? $excerpt[$k] : '';

            $post_tr->bindParam(':lang', $k, PDO::PARAM_INT);
            $post_tr->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $post_tr->bindParam(':title', $v, PDO::PARAM_STR);
            $post_tr->bindParam(':content', $content_, PDO::PARAM_STR);
            $post_tr->bindParam(':excerpt', $excerpt_, PDO::PARAM_STR);
            $post_tr->bindParam(':status_', $status, PDO::PARAM_INT);
            $post_tr->execute();
        }

        if (isset($slug)){

            $slug_q=$this->db->prepare("INSERT INTO `".SLUGS."` SET `type`=:type_,  `rel`=:rel, `slug`=:slug, `lang`=:lang, `status`=:status_");

            foreach($slug as $k => $v){

                $slug_q->bindParam(':type_', $type, PDO::PARAM_INT);
                $slug_q->bindParam(':rel', $post_id, PDO::PARAM_INT);
                $slug_q->bindParam(':slug', $v, PDO::PARAM_STR);
                $slug_q->bindParam(':lang', $k, PDO::PARAM_INT);
                $slug_q->bindParam(':status_', $status, PDO::PARAM_INT);
                $slug_q->execute();
            }
        }


        if(!empty($categories)){

            $cat_rel=$this->db->prepare("INSERT INTO `".CATEGORY_RELATIONSHIP."` SET `type`=:type_,  `cat_id`=:cat_id, `post_id`=:post_id, `status`=:status_");


            foreach($categories as $k => $v){

                $cat_rel->bindParam(':type_', $type, PDO::PARAM_INT);
                $cat_rel->bindParam(':cat_id', $v, PDO::PARAM_INT);
                $cat_rel->bindParam(':post_id', $post_id, PDO::PARAM_INT);
                $cat_rel->bindParam(':status_', $status, PDO::PARAM_INT);
                $cat_rel->execute();
            }
        }

        //add text field
        if(isset($text)){
            $this->addText($post_id, $status);
        }

        //add photo gallery
        if(!empty($gallery_keys)){
            foreach($gallery_keys as $k => $v){
                $this->addGallery($_GET['type'], $v, $post_id, $_POST["gallery_img_".$v]);
            }
        }

        if (!empty($files_keys)){

            foreach($files_keys as $k => $v){

                $this->addGallery(TYPE, $v, $post_id, $_POST["file_".$v]);
            }
        }


        //add textarea
        if(isset($textarea)){
            $this->addTextArea($post_id, $status);
        }

        //add map
        if(isset($lat)){
            $this->addMap($post_id, $status);
        }

        //add spec
        if(isset($spec)){

            $m=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");

            foreach ($spec as $k => $v){
                $spec_arr=array();

                foreach ($specs[$v] as $k2 => $v2){
                    foreach ($v2['key'] as $a => $b){
                        if(!empty($b)){
                            $spec_arr[$a][$k2]=array(
                                'key' => $b,
                                'value' => ($v2['value'][$a]) ? $v2['value'][$a] : ' '
                            );
                        }
                    }
                }

                $val=$this->json_generate($spec_arr);

                $m->bindParam(':type_', $type, PDO::PARAM_INT);
                $m->bindParam(':rel', $post_id, PDO::PARAM_INT);
                $m->bindParam(':key_', $v, PDO::PARAM_INT);
                $m->bindParam(':value_', $val, PDO::PARAM_STR);
                $m->bindParam(':status_', $status, PDO::PARAM_INT);
                $m->execute();
            }
        }


        if(isset($multiples)){

            $m=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");

            foreach ($multiples as $k => $v){

                $spec_arr=array();

                foreach ($multiple[$v] as $k2 => $v2){

                    foreach ($v2 as $a => $b){
                        if(!empty($b)){
                            $spec_arr[$a][$k2]=array(
                                $v2[$a]
                            );
                        }
                    }

                }


                $val=$this->json_generate($spec_arr);

                $m->bindParam(':type_', $type, PDO::PARAM_INT);
                $m->bindParam(':rel', $post_id, PDO::PARAM_INT);
                $m->bindParam(':key_', $v, PDO::PARAM_INT);
                $m->bindParam(':value_', $val, PDO::PARAM_STR);
                $m->bindParam(':status_', $status, PDO::PARAM_INT);
                $m->execute();


            }

        }

        return $post_id;
    }

    public function updatePost(){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $status=(isset($custom_status)) ? $custom_status : ((isset($status)) ? 1 : 0);
        $type=TYPE;
        $parent=(isset($parent)) ? implode(',', $parent) : 0;
        $parent2=(isset($parent2)) ? implode(',', $parent2) : 0;
        $parent3=(isset($parent3)) ? implode(',', $parent3) : 0;
        @$author=($author) ? $author : 1;
        @$featured_=(isset($featured) && !empty($featured)) ? $this->featured($featured) : null;
        @$post_file=(isset($post_file) && !empty($post_file)) ? $this->featured($post_file) : null;
        @$template=($template) ? $template : 0;
        $order_by = (isset($order_by)) ? $order_by : 0;
        $id=ID;

        $this->db->beginTransaction();

        $c=$this->db->prepare("UPDATE `".POSTS."` SET 
        `type`=:type_, `parent`=:parent, `parent2`=:parent2, `parent3`=:parent3, `created_at`=:created_at, `author`=:author, `featured`=:featured, 
        `post_file`=:post_file, `template`=:template, `order_by`=:order_by, `status`=:status_ WHERE `id`=:id");
        $c->bindParam(':type_', $type, PDO::PARAM_INT);
        $c->bindParam(':parent', $parent, PDO::PARAM_STR);
        $c->bindParam(':parent2', $parent2, PDO::PARAM_STR);
        $c->bindParam(':parent3', $parent3, PDO::PARAM_STR);
        $c->bindParam(':created_at', $created_at, PDO::PARAM_STR);
        $c->bindParam(':author', $author, PDO::PARAM_INT);
        $c->bindParam(':featured', $featured_, PDO::PARAM_STR);
        $c->bindParam(':post_file', $post_file, PDO::PARAM_STR);
        $c->bindParam(':template', $template, PDO::PARAM_INT);
        $c->bindParam(':order_by', $order_by, PDO::PARAM_INT);
        $c->bindParam(':status_', $status, PDO::PARAM_INT);
        $c->bindParam(':id', $id, PDO::PARAM_INT);
        $c->execute();

        $this->db->commit();

        if(TYPE==10){
            if ($old_status==3 && $custom_status==4){
                //get active doctors
                $gender=$text[5];

                //get active doctors
                $d=$this->db->prepare("
                    SELECT 
                    u.email 
                    FROM `users` AS u INNER JOIN `metas` AS `m` ON 
                    u.profile_status=1 AND u.`status`=1 AND
                    m.type=11 AND m.rel=u.post_id AND m.key=8 AND m.status=1
                    AND m.value=:gender
                ");
                $d->bindParam(':gender', $gender, PDO::PARAM_STR);
                $d->execute();
                $doctors=$d->fetchAll();



                //send mail to doctors
                if(!empty($doctors)){
                    require_once '../app/libs/mailer.php';

                    $mailer=Mailer::getInstance();


                    $subject='Yeni müraciət';
                    $message="Yeni müraciət daxil olmuşdur. Profilinizə daxil olaraq qəbul edə və ya imtina edə bilərsiniz. <br/>";
                    $message .="<a href='".SITE_URL."/log-in'>Daxil ol</a>";
                
                    foreach ($doctors as $k => $v){
                        $send=$mailer->sendMail($v->email, $subject, $message);
                    }
                }

            }
        }

        $up=$this->db->prepare("UPDATE `".POSTS_TRANSLATE."` SET `title`=:title, `content`=:content, `excerpt`=:excerpt, `status`=:status_ WHERE `lang`=:lang AND `post_id`=:post_id");
        $ins=$this->db->prepare("INSERT INTO `".POSTS_TRANSLATE."` SET `title`=:title, `content`=:content, `excerpt`=:excerpt, `status`=:status_, `lang`=:lang, `post_id`=:post_id");

        foreach($title as $k => $v){
            $content_=$content[$k];
            $excerpt_=$excerpt[$k];

            $yoxla=$this->db->prepare("SELECT `id` FROM `".POSTS_TRANSLATE."` WHERE `lang`=:lang AND `post_id`=:post_id");
            $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
            $yoxla->bindParam(':post_id', $id, PDO::PARAM_INT);
            $yoxla->execute();


            if($yoxla->rowCount() > 0){

                $this->db->beginTransaction();


                $up->bindParam(':title', $v, PDO::PARAM_STR);
                $up->bindParam(':content', $content_, PDO::PARAM_STR);
                $up->bindParam(':excerpt', $excerpt_, PDO::PARAM_STR);
                $up->bindParam(':status_', $status, PDO::PARAM_INT);
                $up->bindParam(':lang', $k, PDO::PARAM_INT);
                $up->bindParam(':post_id', $id, PDO::PARAM_INT);
                $up->execute();

                $this->db->commit();


            }else{
                $ins->bindParam(':title', $v, PDO::PARAM_STR);
                $ins->bindParam(':content', $content_, PDO::PARAM_STR);
                $ins->bindParam(':excerpt', $excerpt_, PDO::PARAM_STR);
                $ins->bindParam(':status_', $status, PDO::PARAM_INT);
                $ins->bindParam(':lang', $k, PDO::PARAM_INT);
                $ins->bindParam(':post_id', $id, PDO::PARAM_INT);
                $ins->execute();
            }
        }

        if (isset($slug)){

            $slug_q=$this->db->prepare("INSERT INTO `".SLUGS."` SET `type`=:type_,  `rel`=:rel, `slug`=:slug, `lang`=:lang, `status`=:status_");
            $up=$this->db->prepare("UPDATE `".SLUGS."` SET `slug`=:slug, `status`=:status_ WHERE `type`=:type_ AND `lang`=:lang AND `rel`=:rel");

            foreach($slug as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".SLUGS."` WHERE `type`=:type_ AND `lang`=:lang AND `rel`=:rel");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':lang', $k, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->execute();

                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $up->bindParam(':slug', $v, PDO::PARAM_STR);
                    $up->bindParam(':status_', $status, PDO::PARAM_INT);
                    $up->bindParam(':type_', $type, PDO::PARAM_INT);
                    $up->bindParam(':lang', $k, PDO::PARAM_INT);
                    $up->bindParam(':rel', $id, PDO::PARAM_INT);
                    $up->execute();

                    $this->db->commit();

                }else{
                    $slug_q->bindParam(':rel', $id, PDO::PARAM_INT);
                    $slug_q->bindParam(':slug', $v, PDO::PARAM_STR);
                    $slug_q->bindParam(':lang', $k, PDO::PARAM_INT);
                    $slug_q->bindParam(':type_', $type, PDO::PARAM_INT);
                    $slug_q->bindParam(':status_', $status, PDO::PARAM_INT);
                    $slug_q->execute();
                }

            }
        }else{
            $del=$this->db->prepare("DELETE FROM `".SLUGS."` WHERE `type`=:type_");
            $del->bindParam(':type_', $type, PDO::PARAM_INT);
            $del->execute();
        }


        $this->db->beginTransaction();

        $c_rel_up=$this->db->prepare("UPDATE `".CATEGORY_RELATIONSHIP."` SET `status`=2 WHERE `type`=:type_ AND `post_id`=:post_id");
        $c_rel_up->bindParam(':type_', $type, PDO::PARAM_INT);
        $c_rel_up->bindParam(':post_id', $id, PDO::PARAM_INT);
        $c_rel_up->execute();

        $this->db->commit();

        if(!empty($categories)){

            $c_rel_ins=$this->db->prepare("INSERT INTO `".CATEGORY_RELATIONSHIP."` SET `type`=:type_,  `cat_id`=:cat_id, `post_id`=:post_id, `status`=:status_");
            $c_rel_up2=$this->db->prepare("UPDATE `".CATEGORY_RELATIONSHIP."` SET `status`=:status_ WHERE `post_id`=:post_id AND `type`=:type_ AND `cat_id`=:cat_id");


            foreach($categories as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".CATEGORY_RELATIONSHIP."` WHERE `type`=:type_ AND `post_id`=:post_id AND `cat_id`=:cat_id");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':cat_id', $v, PDO::PARAM_STR);
                $yoxla->bindParam(':post_id', $id, PDO::PARAM_STR);
                $yoxla->execute();


                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $c_rel_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $c_rel_up2->bindParam(':cat_id', $v, PDO::PARAM_STR);
                    $c_rel_up2->bindParam(':post_id', $id, PDO::PARAM_STR);
                    $c_rel_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $c_rel_up2->execute();

                    $this->db->commit();

                }else{

                    $c_rel_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $c_rel_ins->bindParam(':cat_id', $v, PDO::PARAM_STR);
                    $c_rel_ins->bindParam(':post_id', $id, PDO::PARAM_STR);
                    $c_rel_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $c_rel_ins->execute();
                }
            }
        }

        $this->db->beginTransaction();

        $m_up=$this->db->prepare("DELETE FROM `".METAS."`  WHERE `type`=:type_ AND `rel`=:rel");
        $m_up->bindParam(':type_', $type, PDO::PARAM_INT);
        $m_up->bindParam(':rel', $id, PDO::PARAM_INT);
        $m_up->execute();

        $this->db->commit();

        //add text field
        if(isset($text)){
            $m_ins=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
            $m_up2=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");


            foreach($text as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $k, PDO::PARAM_INT);
                $yoxla->execute();


                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $m_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_up2->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_up2->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_up2->bindParam(':value_', $v, PDO::PARAM_STR);
                    $m_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_up2->execute();

                    $this->db->commit();

                }else{

                    $m_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_ins->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_ins->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_ins->bindParam(':value_', $v, PDO::PARAM_STR);
                    $m_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_ins->execute();

                }
            }


        }

        //add photo gallery
        if(!empty($gallery_keys)){
            foreach($gallery_keys as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();


                if($yoxla->rowCount() > 0){
                    $this->updateGallery($_GET['type'], $v, $_GET['id'], $_POST["gallery_img_".$v]);
                }else{
                    $this->addGallery($_GET['type'], $v, $_GET['id'], $_POST["gallery_img_".$v]);
                }
            }
        }

        if (!empty($files_keys)){

            foreach($files_keys as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();


                if($yoxla->rowCount() > 0){
                    $this->updateGallery(TYPE, $v, ID, $_POST["file_".$v]);
                }else{
                    $this->addGallery(TYPE, $v, $_GET['id'], $_POST["file_".$v]);
                }
            }
        }


        //add textarea
        if(isset($textarea)){

            $m_ins=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
            $m_up2=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");

            foreach ($textarea as $k => $v){

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();

                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $m_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_up2->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_up2->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_up2->bindParam(':value_', $v, PDO::PARAM_STR);
                    $m_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_up2->execute();

                    $this->db->commit();
                }else{

                    $m_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_ins->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_ins->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_ins->bindParam(':value_', $v, PDO::PARAM_STR);
                    $m_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_ins->execute();

                }
            }

        }

        //add map
        if(isset($lat) && isset($lon)){
            $m_ins=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
            $m_up2=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");

            foreach ($lat as $k => $v){
                $json=array(
                    'status' => $map_status[$k],
                    'lat' => $lat[$k],
                    'lon' => $lon[$k],
                    'zoom' => $zoom[$k],
                );

                $json= $this->json_generate($json);

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();

                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $m_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_up2->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_up2->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_up2->bindParam(':value_', $json, PDO::PARAM_STR);
                    $m_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_up2->execute();

                    $this->db->commit();
                }else{

                    $m_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_ins->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_ins->bindParam(':key_', $k, PDO::PARAM_INT);
                    $m_ins->bindParam(':value_', $json, PDO::PARAM_STR);
                    $m_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_ins->execute();

                }
            }

        }




        //add spec
        if(isset($spec)){
            $m_ins=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
            $m_up2=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");

            foreach ($spec as $k => $v){

                $spec_arr=array();

                foreach ($specs[$v] as $k2 => $v2){

                    foreach ($v2['key'] as $a => $b){
                        if(!empty($b)){
                            $spec_arr[$a][$k2]=array(
                                'key' => $b,
                                'value' => ($v2['value'][$a]) ? $v2['value'][$a] : ' '
                            );
                        }
                    }

                }

                $val=$this->json_generate($spec_arr);

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();



                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $m_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_up2->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_up2->bindParam(':key_', $v, PDO::PARAM_INT);
                    $m_up2->bindParam(':value_', $val, PDO::PARAM_STR);
                    $m_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_up2->execute();


                    $this->db->commit();
                }else{

                    $m_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_ins->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_ins->bindParam(':key_', $v, PDO::PARAM_INT);
                    $m_ins->bindParam(':value_', $val, PDO::PARAM_STR);
                    $m_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_ins->execute();


                }


            }
        }

        if(isset($multiples)){
            $m_ins=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
            $m_up2=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");

            foreach ($multiples as $k => $v){

                $spec_arr=array();

                foreach ($multiple[$v] as $k2 => $v2){

                    foreach ($v2 as $a => $b){
                        if(!empty($b)){
                            $spec_arr[$a][$k2]=array(
                                $v2[$a]
                            );
                        }
                    }

                }

                $val=$this->json_generate($spec_arr);

                $yoxla=$this->db->prepare("SELECT `id` FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel AND `key`=:key_");
                $yoxla->bindParam(':type_', $type, PDO::PARAM_INT);
                $yoxla->bindParam(':rel', $id, PDO::PARAM_INT);
                $yoxla->bindParam(':key_', $v, PDO::PARAM_INT);
                $yoxla->execute();

                if($yoxla->rowCount() > 0){

                    $this->db->beginTransaction();

                    $m_up2->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_up2->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_up2->bindParam(':key_', $v, PDO::PARAM_INT);
                    $m_up2->bindParam(':value_', $val, PDO::PARAM_STR);
                    $m_up2->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_up2->execute();

                    $this->db->commit();
                }else{

                    $m_ins->bindParam(':type_', $type, PDO::PARAM_INT);
                    $m_ins->bindParam(':rel', $id, PDO::PARAM_INT);
                    $m_ins->bindParam(':key_', $v, PDO::PARAM_INT);
                    $m_ins->bindParam(':value_', $val, PDO::PARAM_STR);
                    $m_ins->bindParam(':status_', $status, PDO::PARAM_INT);
                    $m_ins->execute();

                }
            }

        }




        $m=$this->db->prepare("SELECT `options` FROM `".SETTINGS."` WHERE id=1");
        $m->execute();
        $menus=$m->fetch();

        $menus=json_decode($menus->options);

        $menu_list=$menus->positions;


        

    }//update post

    //get post
    public function getPost(){
            $type=TYPE;
            $id=ID;

            $q=$this->db->prepare("SELECT
                    p.id, p.parent, p.parent2,  p.parent3, p.created_at, p.author, p.order_by, p.view,
                    p.featured,  p.template, p.status, p.post_file,
                    s.slug,
                    tr.title AS `title`,
                    tr.content AS `content`,
                    tr.excerpt AS `excerpt`,
                    l.id AS `l_id`,
                    l.title AS `l_title`
                    FROM `".POSTS."` AS `p`
                    INNER JOIN `".LANGUAGES."` AS `l` 
                    INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
                    p.type=:type_ AND p.id=:id AND p.status!='2' AND
                    tr.post_id=p.id AND  tr.lang=l.id
                    LEFT JOIN `".SLUGS."` AS `s` ON s.type=p.type AND s.rel=p.id AND s.lang=l.id
                    WHERE l.status!='2'
            ");
            $q->bindParam(':type_', $type, PDO::PARAM_INT);
            $q->bindParam(':id', $id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetchAll();

    }


    //get metas
    public function getMetas($type, $rel, $key){

        $q=$this->db->prepare("SELECT * FROM `".METAS."` WHERE `type`=:type_ AND `rel`=:rel
        AND `key`=:key_ AND `status` NOT IN(2)");
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->bindParam(':rel', $rel, PDO::PARAM_INT);
        $q->bindParam(':key_', $key, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }

    //delete post or posts
    private function upDelPost($id, $type){
        $this->db->beginTransaction();

        $up1=$this->db->prepare("UPDATE `".POSTS."` SET `status`=2 WHERE `id`=:id");
        $up1->bindParam(':id', $id, PDO::PARAM_INT);
        $up1->execute();

        $up2=$this->db->prepare("UPDATE `".POSTS_TRANSLATE."` SET `status`=2 WHERE `post_id`=:id");
        $up2->bindParam(':id', $id, PDO::PARAM_INT);
        $up2->execute();

        $up3=$this->db->prepare("UPDATE `".SLUGS."` SET `status`=2 WHERE `rel`=:id AND `type`=:type_");
        $up3->bindParam(':id', $id, PDO::PARAM_INT);
        $up3->bindParam(':type_', $type, PDO::PARAM_INT);
        $up3->execute();

        $up4=$this->db->prepare("UPDATE `".CATEGORY_RELATIONSHIP."` SET `status`=2 WHERE `type`=:type_ AND `post_id`=:id");
        $up4->bindParam(':id', $id, PDO::PARAM_INT);
        $up4->bindParam(':type_', $type, PDO::PARAM_INT);
        $up4->execute();

        $up5=$this->db->prepare("UPDATE `".METAS."` SET `status`=2 WHERE `type`=:type_ AND `rel`=:id");
        $up5->bindParam(':id', $id, PDO::PARAM_INT);
        $up5->bindParam(':type_', $type, PDO::PARAM_INT);
        $up5->execute();


        $this->db->commit();

        $m=$this->db->prepare("SELECT `options` FROM `".SETTINGS."` WHERE id=1");
        $m->execute();
        $menus=$m->fetch();


        $menus=json_decode($menus->options);

        $menu_list=$menus->positions;



    }


    public function deletePost($ids, $type){
        if(is_array($ids)){
            foreach($ids as $id){
                $this->upDelPost($id, $type);
            }
        }else{
            $this->upDelPost($ids, $type);
        }
    }


    //get cat rel
    public function getCatsRel($cat){
        $type=TYPE;
        $id=ID;
        
        $q=$this->db->prepare("SELECT * FROM `".CATEGORY_RELATIONSHIP."` WHERE
        `type`=:type_ AND `cat_id`=:cat_id  AND `post_id`=:post_id AND `status`!='2' AND `status`!='3'
        ");
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->bindParam(':cat_id', $cat, PDO::PARAM_INT);
        $q->bindParam(':post_id', $id, PDO::PARAM_INT);
        $q->execute();
        
        return $q->fetch();
        
    }


    //update post



    //get all post
    public function getAllPosts($type, $limit_q='', $axtar=false, $parent=false){

        $search='';
        if(isset($axtar) && !empty($axtar)){
            $search="  WHERE  tr.title LIKE CONCAT('%', :axtar, '%')
                    OR author LIKE CONCAT('%', :axtar, '%')
            ";
        }

        $p=null;

        if($parent && is_numeric($parent) && $parent>0){
            $p=" AND p.parent=:parent_ ";
        }

        
        $q=$this->db->prepare("            
             SELECT 
             SQL_CALC_FOUND_ROWS
             p.id,  p.status, p.created_at,  tr.title, CONCAT(a.name, ' ', a.surname) AS `author`, p.parent, p.parent2,  p.parent3,
            GROUP_CONCAT(DISTINCT (c_tr.title)) AS `cats`
            FROM `".POSTS."` AS `p`
            INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON p.type='".$type."' ".$p." AND p.status!='2'  AND
            tr.lang='".$this->def_lang_id."' AND tr.post_id=p.id
            LEFT JOIN `".CATEGORY_RELATIONSHIP."` AS `c_rel` ON c_rel.type=p.type AND c_rel.post_id=p.id
             AND c_rel.status!='2'
            LEFT JOIN `".CATEGORY."` AS `c` ON c.id=c_rel.cat_id AND c.rel=p.type AND c.status!='2'
            LEFT JOIN `".CATEGORY_TRANSLATE."` AS `c_tr` ON c_tr.lang='".$this->def_lang_id."' AND c_tr.cat=c.id
            AND c_tr.status!='2'
            INNER JOIN `".ADMINS."` AS `a` ON a.id=p.author
             ".$search."
            GROUP BY p.id
            ORDER BY p.id DESC ".$limit_q." ;  
            SELECT FOUND_ROWS() AS `total`
            ");

        if(!is_null($p)){
            $q->bindParam(':parent_', $parent, PDO::PARAM_INT);
        }

        if(isset($axtar) && !empty($axtar)){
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

    //get author
    public function getAuthors(){
        $q=$this->db->prepare("SELECT `id`, `name`, `surname` FROM `".ADMINS."` WHERE `status`=1");
        $q->execute();
        
        return $q->fetchAll();
    }


    // get cats
    public function getCats($sub=0, $type=TYPE){
        $lang_id=$this->def_lang_id;
        
        $q=$this->db->prepare("SELECT cat.id, cat.sub, tr.title FROM `".CATEGORY."` AS `cat`  INNER JOIN
            `".CATEGORY_TRANSLATE."` AS `tr` ON
             tr.lang=:lang_id AND tr.cat=cat.id
             AND cat.sub=:sub_
             AND cat.rel=:type_ AND cat.status!='2'
             ORDER BY cat.order ASC
        ");
        $q->bindParam(':sub_', $sub, PDO::PARAM_INT);
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();

    }

    //add fields
    //add gallery fields
    public function addGallery($type, $key, $rel, $files=array()){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $status=(isset($custom_status)) ? $custom_status : ((isset($status)) ? 1 : 0);
        $val=json_encode($files);

        $q=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->bindParam(':rel', $rel, PDO::PARAM_INT);
        $q->bindParam(':key_', $key, PDO::PARAM_INT);
        $q->bindParam(':value_', $val, PDO::PARAM_STR);
        $q->bindParam(':status_', $status, PDO::PARAM_INT);
        $q->execute();

    }

    //update gallery
    public function updateGallery($type, $key, $rel, $files=array()){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $status=(isset($custom_status)) ? $custom_status : ((isset($status)) ? 1 : 0);
        $val=json_encode($files);

        $q=$this->db->prepare("UPDATE `".METAS."` SET `status`=:status_, `value`=:value_ WHERE `rel`=:rel AND `type`=:type_ AND `key`=:key_");

        $this->db->beginTransaction();

        $q->bindParam(':type_', $type, PDO::PARAM_INT);
        $q->bindParam(':rel', $rel, PDO::PARAM_INT);
        $q->bindParam(':key_', $key, PDO::PARAM_INT);
        $q->bindParam(':value_', $val, PDO::PARAM_STR);
        $q->bindParam(':status_', $status, PDO::PARAM_INT);
        $q->execute();

        $this->db->commit();
    }

    //add text metas
    public function addText($id, $status){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));
        $type=TYPE;

        $q=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");

        foreach($text as $k => $v){

            $q->bindParam(':type_', $type, PDO::PARAM_INT);
            $q->bindParam(':rel', $id, PDO::PARAM_INT);
            $q->bindParam(':key_', $k, PDO::PARAM_INT);
            $q->bindParam(':value_', $v, PDO::PARAM_STR);
            $q->bindParam(':status_', $status, PDO::PARAM_INT);
            $q->execute();
        }
    }

    // add select
    public function addSelect($id, $status){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $type=TYPE;

        $q=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");

        foreach($select as $k => $v){
            $q->bindParam(':type_', $type, PDO::PARAM_INT);
            $q->bindParam(':rel', $id, PDO::PARAM_INT);
            $q->bindParam(':key_', $k, PDO::PARAM_INT);
            $q->bindParam(':value_', $v, PDO::PARAM_STR);
            $q->bindParam(':status_', $status, PDO::PARAM_INT);
            $q->execute();
        }
    }

    //add textarea
    public function addTextArea($id, $status){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $type=TYPE;

        $q=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");

        foreach($textarea as $k => $v){
            $q->bindParam(':type_', $type, PDO::PARAM_INT);
            $q->bindParam(':rel', $id, PDO::PARAM_INT);
            $q->bindParam(':key_', $k, PDO::PARAM_INT);
            $q->bindParam(':value_', $v, PDO::PARAM_STR);
            $q->bindParam(':status_', $status, PDO::PARAM_INT);
            $q->execute();
        }
    }

    //add textarea
    public function addMap($id, $status){
        @filter_var(INPUT_POST, extract($_POST, EXTR_SKIP));

        $type=TYPE;

        $q=$this->db->prepare("INSERT INTO `".METAS."` SET `type`=:type_,  `rel`=:rel, `key`=:key_, `value`=:value_, `status`=:status_");
        
        foreach($lat as $k => $v){
            $json=array(
                'status' => $map_status[$k],
                'lat' => $lat[$k],
                'lon' => $lon[$k],
                'zoom' => $zoom[$k],
            );
            
            $val=$this->json_generate($json);

            $q->bindParam(':type_', $type, PDO::PARAM_INT);
            $q->bindParam(':rel', $id, PDO::PARAM_INT);
            $q->bindParam(':key_', $k, PDO::PARAM_INT);
            $q->bindParam(':value_', $val, PDO::PARAM_STR);
            $q->bindParam(':status_', $status, PDO::PARAM_INT);
            $q->execute();
        }
    }


    //get category options
    public function getCategories($sub=0, $margin=0){
        $cats="";

        foreach($this->getCats($sub) as $k => $v){

            $checked=(ACT=='edit' && $this->getCatsRel($v->id)) ? "checked" : "";

            $cats.="
                <div class='checksquared checksquared_cat' style='margin-left:".$margin."px;'>
                    <span>
                        <input type='checkbox'  class='post_check' name='categories[".$v->id."]' value='".$v->id."' $checked />
                        <label></label>
                        ".$v->title."
                    </span>
                </div>
            ";

            if(!empty($this->getCats($v->id))){
                $cats.=$this->getCategories($v->id, $margin+15);
            }
        }

        return $cats;
    }

    public function getParents(){
        $a=$this->getSettings();
        $lang_id=$this->def_lang_id;
        $parents=$a->parent;

        if($a->parent!=0 ){
            $q=$this->db->prepare("SELECT p.id, tr.title FROM `".POSTS."` AS `p` INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
                p.`status`!='2' AND tr.`status`!='2' AND FIND_IN_SET(p.type, :parents)  AND tr.lang=:lang_id AND tr.post_id=p.id
            ");
            $q->bindParam(':parents', $parents, PDO::PARAM_STR);
            $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetchAll();

        }

        return null;
    }

    public function getParents2(){
        $a=$this->getSettings();
        $lang_id=$this->def_lang_id;
        $parents=$a->parent2;

        if($a->parent2!=0 ){

            $q=$this->db->prepare("
            SELECT 
                p.id, tr.title AS `title` 
            FROM `settings` AS `s` INNER JOIN `".POSTS."` AS `p`  ON
            FIND_IN_SET(`s`.id, :parents) AND p.`status`!='2' AND  p.type=s.id
            INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
            tr.`status`!='2'  AND tr.lang=:lang_id AND tr.post_id=p.id
            GROUP BY p.id
        ");
        $q->bindParam(':parents', $parents, PDO::PARAM_STR);
        $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();


        }

        return null;
    }

    public function getParents3(){
        $a=$this->getSettings();
        $lang_id=$this->def_lang_id;
        $parents=$a->parent3;

        if($a->parent3!=0 ){

            $q=$this->db->prepare("
            SELECT 
                p.id, tr.title AS `title` 
            FROM `settings` AS `s` INNER JOIN `".POSTS."` AS `p`  ON
            FIND_IN_SET(`s`.id, :parents) AND p.`status`!='2' AND  p.type=s.id
            INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
            tr.`status`!='2'  AND tr.lang=:lang_id AND tr.post_id=p.id
            GROUP BY p.id
        ");
            $q->bindParam(':parents', $parents, PDO::PARAM_STR);
            $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetchAll();


        }

        return null;
    }

    public function getParentName($main_parent=true, $post_parent=false){
        $a=$this->getSettings();
        $lang_id=$this->def_lang_id;

        if($a->parent!=0 && $main_parent){
            $id=$a->parent;

            $q=$this->db->prepare("SELECT id, title FROM `".SETTINGS."` WHERE
            `status`!='2' AND `id`=:id");
            $q->bindParam(':id', $id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetch();
        }

        if (!$main_parent && $post_parent){
            $q=$this->db->prepare("SELECT p.id, tr.title FROM `".POSTS."` AS `p` INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
                p.`status`!='2' AND tr.`status`!='2' AND p.id=:parents  AND tr.lang=:lang_id AND tr.post_id=p.id
            ");
            $q->bindParam(':parents', $post_parent, PDO::PARAM_STR);
            $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetch();
        }

        return null;
    }

    public function getParentName2($main_parent=true, $post_parent=false){
        $a=$this->getSettings();

        $lang_id=$this->def_lang_id;
        $parents=$a->parent2;


        if($a->parent2!=0 && $main_parent){
            $q= $this->db->prepare("SELECT id, GROUP_CONCAT(`title`) AS `title` FROM `".SETTINGS."` WHERE
            `status`!='2' AND FIND_IN_SET(`id`, :parents) ");
            $q->bindParam(':parents', $parents, PDO::PARAM_STR);
            $q->execute();

            return $q->fetch();
        }

        if (!$main_parent && $post_parent){


            $q=$this->db->prepare("SELECT p.id, tr.title FROM `".POSTS."` AS `p` INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
                p.`status`!='2' AND tr.`status`!='2' AND FIND_IN_SET(p.id, :parents)  AND tr.lang=:lang_id AND tr.post_id=p.id
            ");
            $q->bindParam(':parents', $post_parent, PDO::PARAM_STR);
            $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetch();
        }

        return null;
    }

    public function getParentName3($main_parent=true, $post_parent=false){
        $a=$this->getSettings();

        $lang_id=$this->def_lang_id;
        $parents=$a->parent3;


        if($a->parent3!=0 && $main_parent){
            $q= $this->db->prepare("SELECT id, GROUP_CONCAT(`title`) AS `title` FROM `".SETTINGS."` WHERE
            `status`!='2' AND FIND_IN_SET(`id`, :parents) ");
            $q->bindParam(':parents', $parents, PDO::PARAM_STR);
            $q->execute();

            return $q->fetch();
        }

        if (!$main_parent && $post_parent){


            $q=$this->db->prepare("SELECT p.id, tr.title FROM `".POSTS."` AS `p` INNER JOIN `".POSTS_TRANSLATE."` AS `tr` ON
                p.`status`!='2' AND tr.`status`!='2' AND FIND_IN_SET(p.id, :parents)  AND tr.lang=:lang_id AND tr.post_id=p.id
            ");
            $q->bindParam(':parents', $post_parent, PDO::PARAM_STR);
            $q->bindParam(':lang_id', $lang_id, PDO::PARAM_INT);
            $q->execute();

            return $q->fetch();
        }

        return null;
    }

    public function getChilds()
    {
        $id = $this->getSettings()->id;



        $q=$this->db->prepare("SELECT id, title FROM `" . SETTINGS . "` WHERE
                 `status`!='2' AND `parent`=:id ");
        $q->bindParam(':id', $id, PDO::PARAM_INT);
        $q->execute();

        return $q->fetchAll();
    }


    public function getSettings($get_type=false){
        $type=($get_type) ? $get_type : TYPE;

        $q=$this->db->prepare("SELECT * FROM `".SETTINGS."` WHERE `id`=:id AND `status`='1'");
        $q->bindParam(':id', $type, PDO::PARAM_INT);
        $q->execute();

        return $q->fetch();
    }

    
}
