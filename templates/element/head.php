<?php
/**
 * Shared <head> content for the default and minimal layouts.
 *
 * @var \App\View\AppView $this
 */
// Not the `title` block: CakePHP fills that with the controller name when it is empty.
$pageTitle = $this->fetch('pageTitle');
?>
<meta charset="utf-8">
<title><?= $pageTitle === '' ? 'Task Manager' : h($pageTitle) . ' | Task Manager' ?></title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Create and manage tasks with status, descriptions, and editing tools.">
<meta name="theme-color" content="#f8f8fc">
<link rel="icon" href="<?= $this->Url->webroot('icon.svg') ?>" type="image/svg+xml">
<?= $this->Html->css('app') ?>
<?= $this->Html->script('confirm-dialog', ['defer' => true]) ?>
