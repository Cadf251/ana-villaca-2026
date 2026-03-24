<div class="card card--service">
  <?= renderSvg($icon) ?>
  <strong><?= t("service_card_".$pos."__title") ?></strong>

  <ul>
    <?php for ($i = 1; $i <=3;  $i++): ?>
      <li>
        <?= renderSvg("check-circle-terracota.svg") ?>
        <p>
          <?= t("service_card_".$pos."__p_$i") ?>
        </p>
      </li>
    <?php endfor; ?>
  </ul>
</div>