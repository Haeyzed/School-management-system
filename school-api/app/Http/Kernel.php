<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
	protected $middleware = [
		// Keep global middleware minimal for this skeleton
	];

	protected $middlewareGroups = [
		'web' => [
			\Illuminate\Routing\Middleware\SubstituteBindings::class,
		],
		'api' => [
			\Illuminate\Routing\Middleware\SubstituteBindings::class,
		],
	];
}