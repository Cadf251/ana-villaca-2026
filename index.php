<?php

use App\Controllers\Controller;
use Cadud\Helpers\Core\Router;

require "app/core/bootstrap.php";

require APP_ROOT."/app/core/routes/routes.php";

$url = filter_input(INPUT_GET, "url") ?? "/";

$result = Router::run($url);

if (isset($result["error"])) {
  Controller::error($result["error"]);
}