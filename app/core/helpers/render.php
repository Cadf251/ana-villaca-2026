<?php

/**
 * Helper para imprimir valores de forma segura e com fallback
 */
function e(mixed $valor, string $fallback = ''): string
{
  // 1. Se for nulo ou não existir, retorna o fallback
  // 2. Se existir, sanitiza contra XSS
  return htmlspecialchars($valor ?? $fallback, ENT_QUOTES, 'UTF-8');
}

/**
 * Render Text
 */
function t(string $key): string
{
  $texts = $GLOBALS["texts"];
  // $edit_mode = $GLOBALS["edit_mode"] ?? false;

  $content = $texts[$key] ?? "";
  // echo $content;
  // if ($edit_mode) echo "<span data-edit='$key' data-text='$content'></span>";

  return e($content);
}

function renderView(string $name, array $data = []): void
{
  extract($data);

  include VIEWS . "/$name.php";
}

function renderComponent(string $component, array $data = []): void
{
  extract($data);

  include COMPONENTS . "/$component.php";
}

function renderUi(string $component, array $data = []): void
{
  renderComponent("ui/$component", $data);
}

function renderMany(string $component, array $items): void
{
  foreach ($items as $item) {
    renderComponent($component, $item);
  }
}

function renderManyUi(string $component, $items): void
{
  renderMany("ui/$component", $items);
}

function getData(string $path): array
{
  return include DATA . "/$path.php" ?? [];
}