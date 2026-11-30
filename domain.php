<?php
domain::add('root', __DIR__, false, new domain([
		'folder' => 'dawn/root/',
		'heading' => 'AmadeusWeb.in',
		'local' => 'http://localhost/dawn/root/%subfol%/%site%/',
		'live' => 'https://%site%.amadeusweb.in/',
		'local-base' => 'http://localhost/dawn/root/%subfol%/',
		'live-base' => 'https://sites.amadeusweb.in/root/%subfol%/',
	],
	['%folder%www', 'spring', '%folder%people/imran'],
	[
		'businesses',
		'shasa',
		'team',
		'initiatives',
	],
));
