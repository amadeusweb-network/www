<?php
$all = [];
foreach (['root', 'missions', 'people', 'places'] as $subDomain) {
	$file = __DIR__ . '/../../../' . $subDomain . '/www/sites.php';
	if (!file_exists($file)) continue;
	$all[$subDomain] = 'www';
	$sites = include_once($file);
	foreach ($sites as $fol => $items)
		foreach ($items as $item)
			$all[$item] = $subDomain . '/' . $fol;
}
DEFINE('ALLSITES', $all);
