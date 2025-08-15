<?php

return [
	'default' => env('DB_CONNECTION', 'sqlite'),

	'connections' => [
		'sqlite' => [
			'driver' => 'sqlite',
			'url' => env('DATABASE_URL'),
			'database' => base_path(env('DB_DATABASE', 'database/database.sqlite')),
			'prefix' => '',
			'foreign_key_constraints' => true,
		],
	],
];