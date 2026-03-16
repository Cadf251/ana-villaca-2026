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