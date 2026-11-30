<?php
include_once 'sites.php';
$name = isset($_GET['name']) ? $_GET['name'] : explode('.', $_SERVER['HTTP_HOST'])[0];
if (!isset(ALLSITES[$name])) die('Unknown Site: ' . $name);

$path = ALLSITES[$name];
$bits = explode('/', $path);
DEFINE('SITEINFO', [
	'name' => $name,
	'domain' => $bits[0],
	'folder' => 'dawn/' . $path . '/',
]);

include_once '../../../../spring/wildcard.php';
