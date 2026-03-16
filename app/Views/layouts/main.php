<!DOCTYPE html>
<html lang="pt-br">
<?php renderComponent("head", $view["head"] ?? []) ?>
<body>
  <?php renderComponent("nav") ?>
  <?php renderView($view['name']) ?>
  <?php renderComponent("footer") ?>
  <script src="<?= js() ?>" defer></script>
</body>
</html>