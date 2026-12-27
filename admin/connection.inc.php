<?php
session_start();


require_once __DIR__ . '/../config.php';
$con = new mysqli(config('DB_HOST'), config('DB_USER'), config('DB_PASS'), config('DB_NAME'));
$con->query("SET SESSION sql_mode=''"); // older code here leaves number fields empty
clean_request();
define('SERVER_PATH','');
define('SITE_PATH','');

define('PRODUCT_IMAGE_SERVER_PATH','../media/product/');
define('PRODUCT_IMAGE_SITE_PATH','../media/product/');
define('LOGO_SITE_PATH','../media/logo/');
define('PRODUCT_MULTIPLE_IMAGE_SERVER_PATH','../media/product_images/');
define('PRODUCT_MULTIPLE_IMAGE_SITE_PATH','../media/product_images/');

define('BANNER_SERVER_PATH','../media/banner/');
define('BANNER_SITE_PATH','../media/banner/');

// define('SHIPROCKET_TOKEN_EMAIL','gmail');
// define('SHIPROCKET_TOKEN_PASSWORD','password');

?>