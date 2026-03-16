<?php

use App\Controllers\Controller;
use Cadud\Helpers\Core\Router;

Router::configUseSlash();

Router::get("/", fn() => Controller::home());