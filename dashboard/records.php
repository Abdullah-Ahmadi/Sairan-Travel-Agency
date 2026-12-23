<?php
if (!defined('SAIRAN_DASHBOARD')) {
    http_response_code(404);
    exit;
}
$categories = ['وضعیت','پرداخت','نوع','اولویت','نوع خدمت','نوع مشتری','خدمت','روش پرداخت','فعالیت','بخش','شهر','ایرلاین','دسته'];
?>
<section id="records" class="panel">
  <?php if (isset($section['tabs'])): ?>
    <div class="actions tabs">
    <?php foreach ($section['tabs'] as $index => $label): ?>
      <a href="<?= escape(linkTo($page, $index)) ?>#records" class="btn <?= $tab === $index ? '' : 'outline' ?>"><?= escape($label) ?></a>
    <?php endforeach ?>
    </div>
  <?php endif ?>
  <div class="filters">
    <label class="finder"><?= icon('search') ?><input type="search" id="search" placeholder="جستجو در فهرست" aria-label="جستجو در فهرست"></label>
    <?php foreach ($table['labels'] as $i => $label):
        if (!in_array($label, $categories, true)) continue;
        $choices = array_unique(array_filter(array_column($rows, $i), 'strlen'));
        if (!$choices) continue; ?>
        <select data-col="<?= $i ?>" aria-label="<?= escape($label) ?>">
          <option value=""><?= escape($label) ?> · همه</option>
          <?php foreach ($choices as $choice): ?><option value="<?= escape($choice) ?>"><?= escape($choice) ?></option><?php endforeach ?>
        </select>
    <?php endforeach ?>
  </div>
  <div class="scroll">
    <table>
      <thead><tr>
        <?php foreach ($table['labels'] as $label): ?><th><?= escape($label) ?></th><?php endforeach ?>
        <th class="ops">عملیات</th>
      </tr></thead>
      <tbody>
        <?php foreach ($rows as $id => $row): ?>
          <tr data-id="<?= escape($id) ?>" data-values="<?= escape(json_encode($row, JSON_UNESCAPED_UNICODE)) ?>">
            <?php foreach ($table['labels'] as $i => $label): ?>
              <td data-label="<?= escape($label) ?>"><span dir="auto" class="<?= in_array($label, ['وضعیت','پرداخت','اولویت']) ? 'badge' : '' ?>"><?= escape($row[$i] ?? '') ?></span></td>
            <?php endforeach ?>
            <td class="ops">
              <button class="plain" data-op="view" title="جزئیات" aria-label="جزئیات"><?= icon('visibility') ?></button>
              <?php if ($editable): ?>
                <button class="plain" data-op="edit" title="ویرایش" aria-label="ویرایش"><?= icon('edit') ?></button>
                <button class="plain danger" data-op="delete" title="حذف" aria-label="حذف"><?= icon('delete_outline') ?></button>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <p id="empty" hidden>موردی پیدا نشد.</p>
  <div class="pager">
    <span aria-live="polite" id="count"></span>
    <button class="plain" id="prev" aria-label="قبلی"><?= icon('chevron_right') ?></button>
    <button class="plain" id="next" aria-label="بعدی"><?= icon('chevron_left') ?></button>
  </div>
</section>
<dialog id="editor" aria-labelledby="dialog-title">
  <div class="heading">
    <h2 id="dialog-title"></h2>
    <button type="button" class="plain" data-close aria-label="بستن"><?= icon('close') ?></button>
  </div>
  <form method="post" action="<?= escape(linkTo($page, $tab)) ?>">
    <?php csrf(); ?>
    <input type="hidden" name="id">
    <input type="hidden" name="action">
    <p id="confirm"></p>
    <div class="fields">
      <?php foreach ($fields as $i => $field):
          $options = $extras[$field] ?? [];
          if (in_array($field, $categories, true)) $options = array_unique(array_merge($options, array_column($rows, $i))); ?>
        <label>
          <span><?= escape($field) ?></span>
          <input name="values[<?= $i ?>]" maxlength="240" dir="auto" data-default="<?= escape($defaults[$field] ?? '') ?>" <?= $i === 0 || ($page === 'reservations' && $i === 1) ? 'required' : '' ?> <?= $options ? 'list="options-'.$i.'"' : '' ?>>
          <?php if ($options): ?>
            <datalist id="options-<?= $i ?>">
              <?php foreach ($options as $option): ?><option value="<?= escape($option) ?>"></option><?php endforeach ?>
            </datalist>
          <?php endif ?>
        </label>
      <?php endforeach ?>
    </div>
    <div class="actions">
      <button class="btn" id="save"></button>
      <button class="btn outline" type="button" data-close>بستن</button>
    </div>
  </form>
</dialog>
