<?php
if (!defined('SAIRAN_DASHBOARD')) {
    http_response_code(404);
    exit;
}
?>
<?php if ($page === 'notifications'): ?>
<section class="panel">
  <form method="post">
    <?php csrf(); ?>
    <input type="hidden" name="action" value="read">
    <button class="btn outline" name="id" value="all"><?= icon('done_all') ?>علامت‌گذاری همه به عنوان خوانده‌شده</button>
    <?php foreach ($messages as $id => [$heading, $body, $time, $symbol, $fresh]):
        $pending = $fresh && empty($office['read'][$id]); ?>
      <button id="msg-<?= $id ?>" class="event <?= $pending ? 'fresh' : '' ?>" name="id" value="<?= $id ?>">
        <?= icon($symbol) ?><span><b><?= escape($heading) ?></b><small><?= escape($body) ?></small></span>
        <small><?= escape($time) ?></small>
      </button>
    <?php endforeach ?>
  </form>
</section>
<?php elseif ($page === 'settings'): ?>
<form method="post">
  <?php csrf(); ?>
  <input type="hidden" name="action" value="preferences">
  <?php foreach ($preferences as $heading => $group): ?>
    <section class="panel">
      <h2><?= escape($heading) ?></h2>
      <div class="fields">
      <?php foreach ($group as $key => [$type, $default, $options]):
          $value = $office['settings'][$key] ?? ($key === 'نام آژانس' ? 'سیران' : $default); ?>
        <label><?= escape($key) ?>
          <?php if ($options): ?>
            <select name="settings[<?= escape($key) ?>]">
            <?php foreach ($options as $option): ?>
              <option <?= $value === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
            <?php endforeach ?>
            </select>
          <?php elseif ($type === 'checkbox'): ?>
            <input type="checkbox" name="settings[<?= escape($key) ?>]" <?= $value ? 'checked' : '' ?>>
          <?php else: ?>
            <input name="settings[<?= escape($key) ?>]" type="<?= $type ?>" maxlength="100" value="<?= escape($value) ?>" <?= $key === 'نام آژانس' ? 'required' : '' ?>>
          <?php endif ?>
        </label>
      <?php endforeach ?>
      </div>
    </section>
  <?php endforeach ?>
  <button class="btn"><?= icon('save') ?>ذخیره تنظیمات</button>
</form>
<?php elseif ($page === 'roles'): ?>
<details class="panel">
  <summary>جدول نمونهٔ دسترسی نقش‌ها</summary>
  <form method="post">
    <?php csrf(); ?>
    <input type="hidden" name="action" value="permissions">
    <div class="scroll"><table>
      <thead><tr><?php foreach ($section['matrix'] as $label): ?><th><?= escape($label) ?></th><?php endforeach ?></tr></thead>
      <tbody>
      <?php foreach ($section['permissions'] as $i => $line): ?>
        <tr><th><?= escape($line[0]) ?></th>
        <?php foreach (array_slice($line, 1, null, true) as $j => $enabled): ?>
          <td><input type="checkbox" aria-label="<?= escape($line[0].' '.$section['matrix'][$j]) ?>"
            name="matrix[<?= $i ?>][<?= $j ?>]" <?= ($office['matrix'][$i][$j] ?? $enabled) ? 'checked' : '' ?>></td>
        <?php endforeach ?>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table></div>
    <button class="btn">ذخیره جدول نمونه</button>
  </form>
</details>
<?php elseif ($page === 'reports'): ?>
<div class="report-links">
  <?php foreach ($section['reports'] as [$label, $symbol, $destination]): ?>
    <a class="panel" href="<?= linkTo($destination) ?>#records"><?= icon($symbol).escape($label).icon('chevron_left') ?></a>
  <?php endforeach ?>
</div>
<?php elseif ($page === 'analytics'): ?>
<section class="panel">
  <h2>سهم خدمات از فروش</h2>
  <div class="actions">
  <?php foreach ($section['shares'] as [$service, $share]): ?>
    <span class="badge"><?= escape($service.' · '.$share) ?></span>
  <?php endforeach ?>
  </div>
</section>
<?php elseif ($page === 'history'):
    $rows = array_merge($office['history'] ?? [], $rows); ?>
<details class="panel">
  <summary>رویدادهای اخیر آژانس</summary>
  <?php foreach ($section['timeline'] as [$time,$event]): ?>
    <p><?= escape($time.' · '.$event) ?></p>
  <?php endforeach ?>
</details>
<?php endif ?>
