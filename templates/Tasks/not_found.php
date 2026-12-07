<?php
/**
 * Rendered with 404 for unknown, malformed, or deleted task IDs.
 *
 * @var \App\View\AppView $this
 */
$this->assign('pageTitle', 'Task not found');
?>
<section class="<?= $this->Ui->pageClasses(narrow: true) ?>">
    <?= $this->element('back_link', ['url' => ['_name' => 'tasks:index'], 'label' => 'Back to tasks']) ?>
    <?= $this->element('alert', ['message' => 'Task not found.']) ?>
</section>
