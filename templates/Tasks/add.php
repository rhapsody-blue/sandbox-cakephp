<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 */
$this->assign('pageTitle', 'New task');
?>
<section class="<?= $this->Ui->pageClasses(narrow: true) ?>">
    <?= $this->element('back_link', ['url' => ['_name' => 'tasks:index'], 'label' => 'Back to tasks']) ?>
    <?= $this->element('page_header', ['title' => 'Create a task', 'subtitle' => 'Write it down, then make it happen.']) ?>

    <div class="<?= $this->Ui->cardClasses('rounded-xl p-6 max-md:p-4') ?>">
        <?= $this->element('task_form', [
            'task' => $task,
            'submitLabel' => 'Create task',
            'cancelUrl' => ['_name' => 'tasks:index'],
        ]) ?>
    </div>
</section>
