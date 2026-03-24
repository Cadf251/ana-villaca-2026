<?php

define("APP_ROOT", str_replace('\\', '/', realpath(__DIR__ . "/../../")));
define("VIEWS", str_replace('\\', '/', realpath(__DIR__ . "../../../app/Views")));
define("LAYOUTS", VIEWS."/layouts");
define("COMPONENTS", VIEWS."/components");
define("DATA", APP_ROOT."/app/data");
define("ROUTES", APP_ROOT."/app/core/routes/");

require APP_ROOT."/vendor/autoload.php";

// Instancia as variáveis de ambiente
$dotenv = Dotenv\Dotenv::createUnsafeImmutable(APP_ROOT);
$dotenv->load();

session_start();
ob_start();
ini_set("display_errors", 1);

require APP_ROOT . "/app/core/config/config.php";

define("IS_LOCAL", ($_SERVER["HTTP_HOST"] === $_ENV["LOCALHOST_NAME"]));
define("ASSET_VERSION", IS_LOCAL ? mt_rand() : $_ENV["PROJECT_VERSION"] ?? "1.0.0");

if (IS_LOCAL) require APP_ROOT . "/app/core/config/local.php";
else require APP_ROOT . "/app/core/config/web.php";

// require helpers
$helpers = glob(APP_ROOT."/app/core/helpers/*.php");

if (!empty($helpers) && $helpers) {
  foreach ($helpers as $helper) {
    require_once $helper;
  }
}
