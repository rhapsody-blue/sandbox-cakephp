<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Task> $tasks
 */
?>
<section class="<?= $this->Ui->pageClasses() ?>">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="mb-1 text-2xl font-bold text-foreground">Tasks</h1>
            <p class="m-0 text-sm text-muted-foreground">Create and manage your tasks.</p>
        </div>
        <a href="<?= $this->Url->build(['_name' => 'tasks:new']) ?>" class="<?= $this->Ui->buttonClasses() ?>">
            <?= $this->Ui->icon('plus', size: 17) ?>
            New task
        </a>
    </div>

    <div class="<?= $this->Ui->cardClasses('rounded-lg') ?>">
        <?php if (!$tasks->isEmpty()) : ?>
            <div class="relative w-full overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b bg-muted/30">
                            <th class="h-10 py-0 pr-2 pl-5 text-left align-middle font-medium whitespace-nowrap text-foreground">Task</th>
                            <th class="h-10 px-2 text-left align-middle font-medium whitespace-nowrap text-foreground">Status</th>
                            <th class="h-10 py-0 pr-4 pl-2 text-right align-middle"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody id="tasks" class="[&_tr:last-child]:border-0">
                        <?php foreach ($tasks as $task) : ?>
                            <tr id="task_<?= h($task->id) ?>" class="border-b transition-colors hover:bg-muted/50">
                                <td class="max-w-0 py-2 pr-2 pl-5 align-middle">
                                    <a href="<?= $this->Url->build(['_name' => 'tasks:view', 'id' => $task->id]) ?>" class="grid gap-1">
                                        <strong class="truncate font-medium text-foreground hover:text-primary"><?= h($task->title) ?></strong>
                                        <?php if ($task->description !== null) : ?>
                                            <span class="truncate text-xs text-muted-foreground"><?= h($task->description) ?></span>
                                        <?php endif; ?>
                                    </a>
                                </td>
                                <td class="p-2 align-middle whitespace-nowrap"><?= $this->Task->statusBadge($task->status) ?></td>
                                <td class="py-2 pr-4 pl-2 text-right align-middle whitespace-nowrap">
                                    <?= $this->element('delete_task_button', [
                                        'task' => $task,
                                        'content' => $this->Ui->icon('trash'),
                                        'buttonClass' => $this->Ui->buttonClasses('ghost', 'icon'),
                                        'formClass' => 'inline-flex',
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="flex min-h-56 flex-col items-center justify-center p-8 text-center">
                <?= $this->Ui->icon('list_todo', size: 32, class: 'mb-3 text-muted-foreground') ?>
                <h2 class="mb-1 text-base font-semibold">No tasks yet</h2>
                <p class="mb-4 text-sm text-muted-foreground">Create a task to get started.</p>
                <a href="<?= $this->Url->build(['_name' => 'tasks:new']) ?>" class="<?= $this->Ui->buttonClasses('outline') ?>">Create task</a>
            </div>
        <?php endif; ?>
    </div>
</section>
