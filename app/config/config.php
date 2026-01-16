<?php

if(!defined('check')){exit;}
session_start();

//timezone
date_default_timezone_set('Asia/Baku');

//utf8
mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=utf-8');

//error
define('DEBUG', true);
error_reporting((DEBUG) ? E_ALL ^ E_NOTICE : 0);
ini_set('display_errors', (DEBUG) ? 'On' : 'Off');
ini_set('log_errors', (DEBUG) ? 'On' : 'Off');

//ini set
ini_set('memory_limit', '320M');
ini_set('max_execution_time', 600);

ini_set('always_populate_raw_post_data', '-1');

//configs
define('APP_PRE', '/yasampark');
define('SERVER_TYPE',  'http://'); /*(isset($_SERVER['HTTPS'])) ? 'https://' : 'http://'*/
define('BASE_URL', SERVER_TYPE.$_SERVER['HTTP_HOST'].APP_PRE);
define('ASSETS', BASE_URL.'/assets/');
define('CSS_URL', ASSETS.'css/');
define('JS_URL', ASSETS.'js/');

define('MODELS',FILE_PATH.'app/models/');
define('VIEWS',FILE_PATH.'app/views/');
define('CONTROLLERS',FILE_PATH.'app/controllers/');

//Limitler
define('LIMIT', 1000);


//cookie time
define('LONG_COOKIE', '1week');
define('SMALL_COOKIE', '1hour');

//captcha keys
define('SITE_KEY', '6LfLHcYnAAAAABnAeznXS4b4sMdt97V5vbBofs4P');
define('SECRET_KEY', '6LfLHcYnAAAAAAemA6_GRsHupf7EY7I-o9mULPW4');


//Email settings
define('SMTP_STATUS', true);
define('SMTP_HOST', '');
define('SMTP_PORT', 465);
define('SMTP_SECURE', 'ssl');
define('SMTP_USERNAME', '');
define('SMTP_PASS', '');
define('SMTP_TITLE', '');

define('FB_APP_ID', '');



//IP
define('IP', $_SERVER['REMOTE_ADDR']);

define('REQUEST_URI', $_SERVER['REQUEST_URI']);

//date_time
define('DATE', date('Y-m-d'));
define('TIME', date('H:i:s'));
define('DATE_TIME', DATE.' '.TIME);

//DB Table names
define('SLUG_TABLE', 'slugs');
define('TRANSLATE_TABLE', 'translate');
define('TRANSLATE_LIST_TABLE', 'translate_list');
define('LANGUAGES_TABLE', 'languages');
define('USERS_TABLE', 'users');

//Lang list
$GLOBALS['LANG_LIST']=array(
    'az' => 1,
    'en' => 2,
);

define('DEF_LANG', 'az');
define('DEF_LANG_ID', 1);


//database
define('HOST_NAME', 'localhost');
define('USER_NAME', 'root');
define('PASSWORD', '');
define('DB_NAME', 'yasampark');;





?>
