<div class="form-field">
  <label class="label"><?= $label ?></label>
  <?php foreach($items as $index => $item): ?>
    <div class="radio-item">
      <input
        id="<?= $name ?>--<?= $index ?>"
        name="<?= $name ?>"
        <?php $value = $item["value"] ?? $item["label"] ?>
        value="<?= $value ?>"
        <?= $checked === $value ? "checked" : "" ?>
        <?= ($required ?? false) ? 'required' : '' ?>
        type="radio">
      <label for="<?= $name ?>--<?= $index ?>"><?= $item["label"] ?></label>
    </div>
  <?php endforeach; ?>
</div>