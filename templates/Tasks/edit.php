<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 */
$this->assign('pageTitle', 'Edit task');
$taskUrl = ['_name' => 'tasks:view', 'id' => $task->id];
?>
<section class="<?= $this->Ui->pageClasses(narrow: true) ?>">
    <?= $this->element('back_link', ['url' => $taskUrl, 'label' => 'Back to task']) ?>
    <?= $this->element('page_header', ['title' => 'Edit task', 'subtitle' => 'Make changes to keep things up to date.']) ?>

    <div class="<?= $this->Ui->cardClasses('rounded-xl p-6 max-md:p-4') ?>">
        <?= $this->element('task_form', [
            'task' => $task,
            'submitLabel' => 'Save changes',
            'cancelUrl' => $taskUrl,
        ]) ?>
    </div>
</section>
