<?php
/**
 * Task form shared by the new and edit pages. The status select appears only when editing.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 * @var string $submitLabel
 * @var array<string, mixed> $cancelUrl
 */
use App\Model\Table\TasksTable;

$url = $task->isNew()
    ? ['_name' => 'tasks:create']
    : ['_name' => 'tasks:update', 'id' => $task->id];
$labelClasses = 'grid gap-2 text-xs font-semibold text-foreground/80';
?>
<?= $this->Form->create($task, [
    'url' => $url,
    'type' => $task->isNew() ? 'post' : 'patch',
    'class' => 'grid gap-5',
]) ?>
    <div class="<?= $labelClasses ?>">
        <?= $this->Form->label('title', 'Task name <span class="text-rose-600">*</span>', ['escape' => false]) ?>
        <?= $this->Form->text('title', [
            'required' => true,
            'maxlength' => TasksTable::TITLE_MAX_LENGTH,
            'placeholder' => 'e.g. Prepare project proposal',
            'class' => $this->Ui->fieldClasses('h-9 py-1'),
        ] + $this->Task->fieldAria($task, 'title')) ?>
        <?= $this->Task->fieldErrors($task, 'title') ?>
    </div>

    <div class="<?= $labelClasses ?>">
        <?= $this->Form->label(
            'description',
            'Description <span class="ml-1 text-[11px] font-normal text-muted-foreground">Optional</span>',
            ['escape' => false],
        ) ?>
        <?= $this->Form->textarea('description', [
            'rows' => 5,
            'placeholder' => 'Add a few details to help you get started...',
            'class' => $this->Ui->fieldClasses('min-h-28 resize-y py-2'),
        ] + $this->Task->fieldAria($task, 'description')) ?>
        <?= $this->Task->fieldErrors($task, 'description') ?>
    </div>

    <?php if (!$task->isNew()) : ?>
        <div class="<?= $labelClasses ?>">
            <?= $this->Form->label('status', 'Status') ?>
            <div class="relative">
                <?= $this->Form->select('status', $this->Task->statusOptions(), [
                    'class' => $this->Ui->fieldClasses('h-9 appearance-none pr-8'),
                ] + $this->Task->fieldAria($task, 'status')) ?>
                <?= $this->Ui->icon(
                    'chevron_down',
                    class: 'pointer-events-none absolute top-1/2 right-2.5 -translate-y-1/2 text-muted-foreground',
                ) ?>
            </div>
            <?= $this->Task->fieldErrors($task, 'status') ?>
        </div>
    <?php endif; ?>

    <div class="flex items-center justify-between gap-4 border-t pt-4 text-[10px] text-muted-foreground max-sm:flex-col max-sm:items-start">
        <span><span class="text-rose-600">*</span> Required field</span>
        <div class="flex items-center gap-2 self-end">
            <a href="<?= $this->Url->build($cancelUrl) ?>" class="<?= $this->Ui->buttonClasses('outline', 'form') ?>">Cancel</a>
            <?= $this->Form->button(
                $this->Ui->icon('check', size: 17) . ' ' . h($submitLabel),
                ['type' => 'submit', 'escapeTitle' => false, 'class' => $this->Ui->buttonClasses(size: 'form')],
            ) ?>
        </div>
    </div>
<?= $this->Form->end() ?>
