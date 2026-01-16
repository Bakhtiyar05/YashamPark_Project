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



//RFI
define('check', true);


define('FILE_PATH', str_replace(array('index.php', '\\'), array('', '/'), __FILE__));


header('X-Frame-Options: DENY');




require_once FILE_PATH.'app/libs/Mobile_Detect.php';
$detect = new Mobile_Detect;

$mobile_status=false;

if(
    $detect->isMobile() || $detect->isTablet() || $detect->isiOS()
    || $detect->isAndroidOS() || $detect->isWindowsPhoneOS()
    || (isset($_GET['version']) && $_GET['version']=='mobile')
){
    $mobile_status=true;
}

$is_mobile_device=false;

if(
    $detect->isMobile() || $detect->isTablet() ||
    $detect->isiOS() || $detect->isAndroidOS() ||
    $detect->isWindowsPhoneOS()
){
    $is_mobile_device=true;
}

define('IS_MOBILE', $mobile_status);
define('IS_MOBILE_DEVICE', $is_mobile_device);

require_once  FILE_PATH.'app/config/config.php';
require_once  FILE_PATH.'app/libs/Cache/Cache.php';
require_once  FILE_PATH.'app/libs/validate.php';
require_once  FILE_PATH.'app/libs/mailer.php';
require_once  FILE_PATH.'app/libs/db.php';
require_once  FILE_PATH.'app/libs/controller.php';
require_once  FILE_PATH.'app/models/model.php';
require_once  FILE_PATH.'app/libs/bootstrap.php';



new Bootstrap();

?>

