<?php
require_once __DIR__ . '/config.php';

// Create a database connection
$con = new mysqli(config('DB_HOST'), config('DB_USER'), config('DB_PASS'), config('DB_NAME'));
$con->query("SET SESSION sql_mode=''"); // older code here leaves number fields empty
clean_request();
define('SERVER_PATH','');
define('SITE_PATH','');
$http = "http://";
define("PATH", $http.($_SERVER["HTTP_HOST"] ?? "localhost")."/");
define('PRODUCT_IMAGE_SERVER_PATH','media/product/');
define('PRODUCT_IMAGE_SITE_PATH','media/product/');
define('PROFILE_IMAGE_SITE_PATH','media/profile/');
define('MERCHANT_LOGO_SITE_PATH','media/logo/');
define('PRODUCT_MULTIPLE_IMAGE_SERVER_PATH','media/product_images/');
define('PRODUCT_MULTIPLE_IMAGE_SITE_PATH','media/product_images/');
define('LOGO_IMAGE_SITE_PATH','media/logo/');

define('BANNER_SERVER_PATH','media/banner/');
define('BANNER_SITE_PATH','media/banner/');

// define('INSTAMOJO_KEY','key');
// define('INSTAMOJO_TOKEN','token');


 define('SMTP_EMAIL', config('SMTP_EMAIL'));
 define('SMTP_PASSWORD', config('SMTP_PASSWORD'));


// define('SMS_KEY','sms_key');
?>