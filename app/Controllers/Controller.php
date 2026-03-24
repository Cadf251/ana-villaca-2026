<?php

namespace App\Controllers;

use App\Repositories\TextRepository;
use Cadud\Helpers\Html\LoadLayout;

abstract class Controller
{
  protected static function view(string $layout, array $view)
  {
    LoadLayout::loadLayout(LAYOUTS."/$layout.php", $view);
  }

  public static function error(int $code = 404)
  {
    http_response_code($code);
    exit;
  }

  public static function home()
  {
    $repo = new TextRepository();
   
    // $repo->update();

    $texts = $repo->getForView();

    $GLOBALS["texts"] = $texts;

    $view = [
      "name" => "home",
      "head" => [
        "title" => $_ENV["PROJECT_NAME"] ?? "Projeto Base",
        "description" => ""
      ]
    ];

    self::view("main", $view);
  }
}