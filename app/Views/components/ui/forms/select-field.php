<div class="form-field">
  <label class="label" for="<?= $id ?>"><?= $label ?></label>
  <select name="<?= $name ?>" id="<?= $id ?>" class="input"
    <?= ($required ?? false) ? 'required' : '' ?>>
    <?php foreach($options as $option): ?>
      <option
        <?php $value = $option["value"] ?? $option["label"] ?> 
        value="<?= $value ?>"
          <?= $select === $value ? "selected" : "" ?>>
          <?= $option["label"] ?>
        </option>
    <?php endforeach; ?>
  </select>
</div>