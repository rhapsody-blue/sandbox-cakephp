<?php
/**
 * Error alert. Pass `message` (escaped here) or `html` (already safe markup).
 *
 * @var \App\View\AppView $this
 * @var string|null $message
 * @var string|null $html
 */
?>
<div role="alert" class="grid w-full grid-cols-[auto_1fr] items-start gap-x-2 rounded-lg border bg-card px-2.5 py-2 text-left text-sm text-destructive">
    <?= $this->Ui->icon('circle_alert', class: 'translate-y-0.5') ?>
    <div class="text-destructive/90"><?= $html ?? h($message ?? '') ?></div>
</div>
