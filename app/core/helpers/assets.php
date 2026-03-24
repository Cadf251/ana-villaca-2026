<?php

function image(string $image, string $type = "webp"): string {
  return $_ENV["HOST_BASE"] . "public/img/$image.$type";
}

function js($file = "main.min.js") {
  return $_ENV["HOST_BASE"] . "public/js/$file?v=" . ASSET_VERSION;
}

function css($file = "main.min.css") {
  return $_ENV["HOST_BASE"] . "public/css/$file?v=" . ASSET_VERSION;
}

function renderSvg(string $id) {
  $link = $_ENV["HOST_BASE"] . "public/img/icons.svg#{$id}";

  return <<<HTML
  <svg>
    <use xlink:href="$link"></use>
  </svg>
  HTML;
}

function imagesFromPath(string $path): array {
  $objs = scandir($path);

  $clean = [];
  foreach ($objs as $value) {
    if ($value === "." || $value === "..") continue;
    $clean[] = $value;
  }

  return $clean;
}