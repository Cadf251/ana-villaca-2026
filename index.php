<?php

use Cadud\Helpers\Core\Router;

require "app/core/bootstrap.php";

require APP_ROOT."/app/core/routes/routes.php";

$url = filter_input(INPUT_GET, "url") ?? "/";

Router::run($url);