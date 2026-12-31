<?php if (!empty($flashes)): ?>
<div class="toast-region" aria-live="polite">
  <?php foreach ($flashes as $type => $messages): ?>
    <?php foreach ((array)$messages as $message): ?><div class="toast toast-<?= e($type) ?>"><?= e($message) ?></div><?php endforeach; ?>
  <?php endforeach; ?>
</div>
<?php endif; ?>
