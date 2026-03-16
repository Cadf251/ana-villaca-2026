<div class="form-field">
  <label class="label"><?= $label ?></label>
  <?php foreach($items as $index => $item): ?>
    <div class="checkbox-item">
      <input
        id="<?= $name ?>--<?= $index ?>"
        name="<?= $name ?>[]"
        <?php $value = $item["value"] ?? $item["label"] ?>
        value="<?= $value ?>"
        <?= ($required ?? false) ? 'required' : '' ?>
        <?= in_array($value, $checked ?? []) ? "checked" : "" ?>
        type="checkbox">
      <label for="<?= $name ?>--<?= $index ?>"><?= $item["label"] ?></label>
    </div>
  <?php endforeach; ?>
</div>