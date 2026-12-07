<?php
/**
 * Delete form with a confirmation dialog (see webroot/js/confirm-dialog.js).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 * @var string $content Button content (safe markup).
 * @var string $buttonClass Button classes.
 * @var string|null $formClass Form classes.
 */
?>
<?= $this->Form->postButton($content, ['_name' => 'tasks:delete', 'id' => $task->id], [
    'method' => 'delete',
    'escapeTitle' => false,
    'class' => $buttonClass,
    'aria-label' => 'Delete ' . $task->title,
    'form' => array_filter([
        'class' => $formClass ?? null,
        'data-confirm' => $this->Task->deleteConfirmation($task),
    ]),
]) ?>
