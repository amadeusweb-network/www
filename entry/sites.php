<?php
$all = [];
foreach (['root'] as $subDomain) {
	$sites = include_once(__DIR__ . '/../../../' . $subDomain . '/www/sites.php');
	foreach ($sites as $fol => $items)
		foreach ($items as $item)
			$all[$item] = $subDomain . '/' . $fol;
}
DEFINE('ALLSITES', $all);
