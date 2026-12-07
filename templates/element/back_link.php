<?php
/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|string $url
 * @var string $label
 */
?>
<a href="<?= $this->Url->build($url) ?>" class="mb-6 inline-flex items-center gap-2 text-xs text-muted-foreground hover:text-primary">
    <?= $this->Ui->icon('arrow_left') ?> <?= h($label) ?>
</a>
