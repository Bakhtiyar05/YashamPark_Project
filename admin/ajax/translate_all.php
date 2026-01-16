<?php

require_once "../app/config/check.php";
require_once "../app/config/config.php";
require_once "../app/libs/controller.php";
require_once "../app/libs/db.php";
require_once "../app/models/main.php";

if(isset($_GET['cont']) && isset($_GET['type'])) {
    
    $cont = $_GET['cont'];
    $type = $_GET['type'];

    $data = array();
    $total = '';

    $lang_total = $_GET['lang_total'];

    /*if (!$val->checkToken($_POST['token']) || !$val->checkToken($_POST['validate'], BASE_URL)) {
        header("location: ../index.php");
        exit;
    }*/


    $sLimit = "";
    if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
        $sLimit = " LIMIT " . intval($_GET['iDisplayStart']) . ", " . intval($_GET['iDisplayLength']);
    }

    require_once "../app/models/translate.php";
    $tr_model = new TranslateModel();

    $sSearch = '';
    if (isset($_GET['sSearch']) && !empty($_GET['sSearch'])) {
        $sSearch = $_GET['sSearch'];
    }

    $cavab = $tr_model->getTranslates($sLimit, $sSearch);
    $a=$cavab->data;
    $row=$cavab->row;
    $total=$cavab->total;


    if(!empty($a)){
        foreach ($a as $k => $v) {
            $tr = array();

            $title = rtrim($v->titles, '||');
            $titles = explode('||', $title);


            //status area
            $fa_class = "eye";
            $span_class = "success";
            $span_txt = 'Active';

            if (!$v->status) {
                $fa_class = "eye-slash";
                $span_class = "danger";
                $span_txt = 'Passive';
            }

            $tr[] = $v->id;
            $tr[] = "<div class='checksquared'>
                    <input type='checkbox' name='post_ids' value='" . $v->id . "' class='post_check post_ids' /><label></label>
                </div>
                ";
            $tr[] = $v->key;

            for ($i = 0; $i < $lang_total; $i++) {
                $tr[] = (array_key_exists($i, $titles)) ? strip_tags($titles[$i]) : '';
            }

            $tr[] = "<span class='label label-" . $span_class . "' ><i class='fa fa-" . $fa_class . "'></i> $span_txt</span>";
            $tr[] = ($_GET['edit_status']) ? "<div class='btn-group pull-right'>
                <a title='" . $v->id . "' class='btn btn-success add_post' href='" . BASE_URL . "/?cont=translate&act=edit&type=4&id=" . $v->id . "'><i class='fa fa-edit'></i> Edit</a>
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