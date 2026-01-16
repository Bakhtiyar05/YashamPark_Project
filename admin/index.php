<?php

function sanitize_output($buffer) {

    $search = array(
        '/\>[^\S ]+/s',  // strip whitespaces after tags, except space
        '/[^\S ]+\</s',  // strip whitespaces before tags, except space
        '/(\s)+/s'       // shorten multiple whitespace sequences
    );

    $replace = array(
        '>',
        '<',
        '\\1'
    );

    $buffer = preg_replace($search, $replace, $buffer);

    return $buffer;
}

//ob_start("sanitize_output");
ob_start();

require_once "./app/config/check.php";
require_once "./app/config/config.php";
require_once "./app/libs/validate.php";
require_once "./app/libs/controller.php";
require_once "./app/libs/db.php";
require_once "./app/models/main.php";
require_once "./app/libs/bootstrap.php";

//app start here
new Bootstrap();

?>
