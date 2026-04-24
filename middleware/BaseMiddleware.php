<?php

namespace Piksi\Middleware;

use DI\Container;
use Piksi\Services\ApplicationService;

class BaseMiddleware
{
	public function __construct(Container $container)
	{
		$this->AppContainer = $container;
		$this->ApplicationService = ApplicationService::getInstance();
	}

	protected $AppContainer;
	protected $ApplicationService;
}
