<div class="form-field">
  <label class="label" for="input--<?= $name ?>"><?= $label ?></label>
  <input
    id="input--<?= $name ?>"
    class="input"
    type="<?= $type ?? "text" ?>"
    name="<?= $name ?>"
    value="<?= $fill ?? "" ?>"
    placeholder="<?= $placeholder ?? '' ?>"
    <?= ($validation ?? false) ? 'data-validation='.$validation : '' ?>
    <?= ($required ?? false) ? 'required' : '' ?>
  >
</div>