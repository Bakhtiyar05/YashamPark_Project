<?php

if(!defined('check')){exit;}
ob_start();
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


ini_set('always_populate_raw_post_data', '-1');

//exit(ini_get('max_file_uploads'));

/*ini_set('memory_limit', '320M');
ini_set('max_execution_time', 600);*/

//develop mode
define('DEVELOPER_MODE', true);

//configs
define('SERVER_TYPE', 'http://');
define('SITE_URL', 'http://localhost/yasampark');
define('BASE_URL', SITE_URL.'/admin');
define('UPLOAD_URL', SITE_URL);
define('PUBLIC_URL', BASE_URL.'/public');
define('LONG_COOKIE', '1week');
define('SMALL_COOKIE', '1hour');
define('MODELS','./app/models/');
define('VIEWS','./app/views/');
define('CONTROLLERS','./app/controllers/');

define('SITE_LOGO', PUBLIC_URL.'/images/logo.png?v=2.1');
define('SITE_FAVICON', PUBLIC_URL.'/images/favicon.png?v=2.1');
define('SITE_TITLE', 'YashamPark.az');

//get defines from URL
define('CONT', (isset($_GET['cont']) && !empty($_GET['cont'])) ? $_GET['cont'] : null);
define('ACT', (isset($_GET['act']) && !empty($_GET['act'])) ? $_GET['act'] : null);
define('TYPE', (isset($_GET['type']) && !empty($_GET['type'])) ? (int)$_GET['type'] : null);
define('ID', (isset($_GET['id']) && !empty($_GET['id']) && is_numeric($_GET['id']) && $_GET['id']>0) ? (int)$_GET['id'] : null);
define('PARENT', (isset($_GET['parent']) && !empty($_GET['parent']) && is_numeric($_GET['parent']) && $_GET['parent']>0) ? (int)$_GET['parent'] : null);

//date_time
define('DATE', date('Y-m-d'));
define('TIME', date('H:i:s'));
define('DATE_TIME', DATE.' '.TIME);

//IP
define('IP', $_SERVER['REMOTE_ADDR']);
define('LOADING', FALSE);
define('DEFAULT_LANG_ID', 1);


//database
define('HOST_NAME', 'localhost');
define('USER_NAME', 'root');
define('PASSWORD', '');
define('DB_NAME', 'yasampark');

//table names
define('CATEGORY', 'category');
define('CATEGORY_TRANSLATE', 'category_translate');
define('CATEGORY_RELATIONSHIP', 'category_relationship');
define('LANGUAGES', 'languages');
define('SLUGS', 'slugs');
define('MENUS', 'menus');
define('MENUS_TRANSLATE', 'menus_translate');
define('METAS', 'metas');
define('POSTS', 'posts');
define('POSTS_TRANSLATE', 'posts_translate');
define('SETTINGS', 'settings');
define('ADMINS', 'admins');
define('TRANSLATE', 'translate');
define('TRANSLATE_LIST', 'translate_list');

//order status list




?>
