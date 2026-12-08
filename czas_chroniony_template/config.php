<?php
define("_ROOT_PATH", dirname(__FILE__));

$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$appPath = str_replace('\\', '/', _ROOT_PATH);

define('_SERVER_NAME', $_SERVER['HTTP_HOST']);
define('_SERVER_URL', 'http://'._SERVER_NAME);
define('_APP_ROOT', substr($appPath, strlen($docRoot)));
define('_APP_URL', _SERVER_URL._APP_ROOT);

function out(&$param){
	if (isset($param)){
		echo $param;
	}
}
?>
