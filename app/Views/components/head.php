<head>
  <link rel="stylesheet" href="<?= css() ?>">
  
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="<?= image("favicon", "ico") ?>" type="image/x-icon">

  <title><?= $title ?? $_ENV['PROJECT_NAME'] ?></title>
  <meta content="<?= $description ?? "" ?>" name="description">

  <!-- <script src="<?= href("public/js/jquery-3.7.1.min.js") ?>" type="text/javascript" defer></script> -->
  <!-- <script src="<?= href("public/js/jquery-mask.min.js") ?>" type="text/javascript" defer></script> -->
</head>