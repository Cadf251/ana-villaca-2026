<main class="main js--main">
  <div class="content main__content">
    <div class="text-container">
      <h1 class="titulo titulo--1"><?= t('hero__h1') ?></h1>
      <div class="separator"></div>
      <p><?= t("hero__p") ?></p>
    </div>
    <div class="btn-wrapper">
      <?php renderUi("contact-btn", ['text' => 'hero__main_btn']) ?>
      <button class="btn btn--secondary"><?= t("hero__second_btn") ?></button>
    </div>
  </div>
  <img class="main__bg"
    src="<?= image('background-800') ?>"
    srcset="<?= image('background-400') ?> 400w, 
        <?= image('background-800') ?> 800w, 
        <?= image('background-1600') ?> 1600w"
    sizes="(max-width: 1600px) 100vw, 1600px"
    alt="Foto abstrata de uma construção moderna em tom bege">
</main>

<section class="section section--bit-darker section--row">
  <div class="content about__content gap--sm">
    <h2 class="titulo titulo--2"><?= t("about__title") ?></h2>
    <div class="separator"></div>
    <p><?= t('about__p_1') ?></p>
    <p><?= t('about__p_2') ?></p>
  </div>
  <img class="about__img"
    src="<?= image("table-500") ?>"
    srcset="<?= image("table-250") ?> 250w, 
          <?= image("table-500") ?> 500w"
    sizes="(max-width: 500px) 100vw, 500px"
    alt="Uma mesa de trabalho com um notebook ligado, mostrando fotos de plantas de cosntrução.">
</section>

<section class="section section--center">
  <div class="text-container">
    <h3 class="titulo titulo--2"><?= t('services__title') ?></h3>
    <div class="separator"></div>
    <p><?= t('services__p') ?></p>
  </div>

  <div class="card-container">
    <?php
    renderUi('service-card', ['icon' => "shield.svg", "pos" => "1"]);
    renderUi('service-card', ['icon' => "check-circle.svg", "pos" => "2"]);
    renderUi('service-card', ['icon' => "trending-up.svg", "pos" => "3"]);
    ?>
  </div>
</section>

<section class="section section--why section--center">
  <h3 class="titulo titulo--3"><?= t('why__title') ?></h3>

  <div class="card-container">
    <?php
    renderUi('why-me-card', ['icon' => "shield-terracota.svg", "pos" => "1"]);
    renderUi('why-me-card', ['icon' => "trending-down.svg", "pos" => "2"]);
    renderUi('why-me-card', ['icon' => "clock.svg", "pos" => "3"]);
    ?>
  </div>

  <img class="why__bg"
    src="<?= image('inspection-800') ?>"
    srcset="<?= image('inspection-400') ?> 400w, 
        <?= image('inspection-800') ?> 800w, 
        <?= image('inspection-1600') ?> 1600w"
    sizes="(max-width: 1600px) 100vw, 1600px"
    alt="Mulher trabalhando em um projeto de inspeção de imóvel">
</section>

<section class="section section--center">
  <div class="text-container">
    <h3 class="titulo titulo--2"><?= t('partners__title') ?></h3>
    <div class="separator"></div>
    <p><?= t('partners__p') ?></p>
  </div>

  <div class="certificados">
    <?php $certificados = imagesFromPath(APP_ROOT . "/public/img/certificados") ?>
    <?php foreach ($certificados as $certificado): ?>
      <img class="certificado-img" src="<?= href("public/img/certificados/$certificado") ?>">
    <?php endforeach; ?>
  </div>
</section>

<section class="section section--bordo section--center">
  <h2 class="titulo titulo--2"><?= t('contact__title') ?></h2>

  <div class="content gap--tn">
      <?php renderUi("contact-btn", ['text' => 'contact__main_btn']) ?>
    <div class="contact-link">
      <?= renderSvg("mail.svg") ?>
      <a href="<?= emailLink() ?>"><?= emailPlaceholder() ?></a>
    </div>
    <div class="contact-link">
      <?= renderSvg("whatsapp.svg") ?>
      <a href="<?= whatsappLink() ?>"><?= whatsappPlaceholder() ?></a>
    </div>
    <div class="contact-link">
      <?= renderSvg("tel.svg") ?>
      <a href="<?= telLink() ?>"><?= telPlaceholder() ?></a>
    </div>
  </div>
</section>