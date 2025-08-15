<?php

return [
	'name' => env('APP_NAME', 'School API'),
	'env' => env('APP_ENV', 'local'),
	'debug' => (bool) env('APP_DEBUG', true),
	'url' => env('APP_URL', 'http://localhost'),
	'timezone' => 'UTC',
	'locale' => 'en',

	'providers' => [
		App\Providers\AppServiceProvider::class,
		App\Providers\AuthServiceProvider::class,
		App\Providers\EventServiceProvider::class,
		App\Providers\RouteServiceProvider::class,
	],
];