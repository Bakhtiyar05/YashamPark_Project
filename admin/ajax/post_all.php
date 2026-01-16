<?php


if(isset($_GET['cont']) && isset($_GET['type']) && isset($_GET['cat']) && isset($_GET['parent']) ) {

    $cont = $_GET['cont'];
    $type = (int)$_GET['type'];
    $cat = (int)$_GET['cat'];
    $parent = (int)$_GET['parent'];
    $parent2 = $_GET['parent2'] ?? false;
    $parent3 = $_GET['parent3'] ?? false;


    $data = array();

    $lang_total = $_GET['lang_total'];

    require_once "../app/config/check.php";
    require_once "../app/config/config.php";
    require_once "../app/libs/controller.php";
    require_once "../app/libs/db.php";
    require_once "../app/models/main.php";


    $sLimit = "";
    if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
        $sLimit = " LIMIT " . intval($_GET['iDisplayStart']) . ", " . intval($_GET['iDisplayLength']);
    }

    require_once "../app/models/post.php";
    $post_model = new PostModel();

    $sSearch = '';
    if (isset($_GET['sSearch']) && !empty($_GET['sSearch'])) {
        $sSearch = $_GET['sSearch'];
    }

    $settings=$post_model->getSettings();

    $settings_json=json_decode($settings->options, true);


    $cavab=$post_model->getAllPosts($type, $sLimit, $sSearch);
    $a=$cavab->data;
    $row=$cavab->row;
    $total=$cavab->total;

    if(!empty($a)){
        foreach ($a as $k => $v) {
            $tr = array();

            //status area
            $fa_class = "eye";
            $span_class = "success";

            if (isset($settings_json['status_list'])){

                $span_txt = $settings_json['status_list'][$v->status];

            }else{
                $span_txt = 'Active';

                if ($v->status==3) {
                    $fa_class = "eye-slash";
                    $span_class = "warning";
                    $span_txt = 'Yeni məlumat';

                }else if ($v->status==0) {
                    $fa_class = "eye-slash";
                    $span_class = "danger";
                    $span_txt = 'Passive';
                }
            }

            $tr[] = $v->id;
            $tr[] = "<div class='checksquared'>
                    <input type='checkbox' name='post_ids' value='" . $v->id . "' class='post_check post_ids' /><label></label>
                </div>
                ";
            $tr[] = $v->title;

            if($cat){
                $cat_span="<span class='label label-warning'>No category</span>";

                if(!empty($v->cats)){
                    $cat_span="";
                    $cats=explode(",", $v->cats);

                    foreach($cats as $cat){
                        $cat_span.="
                        <span class='label label-success'><i class='fa fa-tag'></i> $cat</span>
                   ";
                    }

                }

                $tr[] = $cat_span;
            }

            if($parent){
                $p_span='Seçilməyib';

                if($v->parent > 0){
                    $exp=explode(',', $v->parent);
                    $parent_list=[];

                    foreach ($exp as $parent_id){
                        $parent_=$post_model->getParentName(false, $parent_id);

                        $parent_list[]=$parent_->title;
                    }

                    if(!empty($parent_list)){
                        $p_span= "<span style='color: #b64645;'>".implode(', ', $parent_list)."</span>";
                    }
                }

                $tr[] = $p_span;
            }

            if($parent2){
                $p_span='Seçilməyib';

                if($v->parent2 > 0){
                    $exp=explode(',', $v->parent2);
                    $parent_list=[];

                    foreach ($exp as $parent_id){
                        $parent_=$post_model->getParentName2(false, $parent_id);

                        $parent_list[]=$parent_->title;
                    }

                    if(!empty($parent_list)){
                        $p_span= "<span style='color: #b64645;'>".implode(', ', $parent_list)."</span>";
                    }


                }

                $tr[] = $p_span;
            }

            if($parent3){
                $p_span='Seçilməyib';

                if($v->parent3 > 0){
                    $exp=explode(',', $v->parent3);
                    $parent_list=[];

                    foreach ($exp as $parent_id){
                        $parent_=$post_model->getParentName3(false, $parent_id);

                        $parent_list[]=$parent_->title;
                    }

                    if(!empty($parent_list)){
                        $p_span= "<span style='color: #b64645;'>".implode(', ', $parent_list)."</span>";
                    }


                }

                $tr[] = $p_span;
            }


            $tr[] = $v->author;


            $tr[] = $v->created_at;


            $tr[] = "<span class='label label-" . $span_class . "' ><i class='fa fa-" . $fa_class . "'></i> $span_txt</span>";
            $tr[] = ($_GET['edit_status']) ? "<div class='btn-group pull-right'>
                <a title='" . $v->id . "' class='btn btn-success add_post' href='" . BASE_URL . "/?cont=".$cont."&act=edit&type=".$type."&id=" . $v->id . "'><i class='fa fa-edit'></i> Edit</a>
             </div>
            " : null;

            $data[$k] = $tr;
        }
    }


    $output = array(
        "sEcho" => intval($_GET['sEcho']),
        "iTotalRecords" => $row,
        "iTotalDisplayRecords" => $total,
        "aaData" => $data
    );

    echo json_encode($output, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
}else{
    exit;
}
?>
