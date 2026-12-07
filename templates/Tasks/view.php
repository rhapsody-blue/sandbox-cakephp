<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 */
$this->assign('pageTitle', $task->title);
?>
<section class="<?= $this->Ui->pageClasses(narrow: true) ?>">
    <?= $this->element('back_link', ['url' => ['_name' => 'tasks:index'], 'label' => 'Back to tasks']) ?>

    <div class="<?= $this->Ui->cardClasses('rounded-xl p-7 max-md:p-5') ?>">
        <div class="mb-5 flex items-center gap-3"><?= $this->Task->statusBadge($task->status) ?></div>
        <h1 class="mb-3 text-[28px] font-bold tracking-tight break-words text-foreground max-md:text-2xl"><?= h($task->title) ?></h1>
        <p class="mb-6 min-h-10 text-sm leading-relaxed whitespace-pre-wrap text-muted-foreground"><?= h($task->description ?? 'No description has been added.') ?></p>
        <div class="flex justify-end gap-2 border-t pt-5">
            <?= $this->element('delete_task_button', [
                'task' => $task,
                'content' => $this->Ui->icon('trash') . ' Delete',
                'buttonClass' => $this->Ui->buttonClasses('destructive_outline'),
            ]) ?>
            <a href="<?= $this->Url->build(['_name' => 'tasks:edit', 'id' => $task->id]) ?>" class="<?= $this->Ui->buttonClasses() ?>">Edit task</a>
        </div>
    </div>
</section>
