<?php
declare(strict_types=1);

namespace App\View\Helper;

use App\Model\Entity\Task;
use App\Model\Enum\TaskStatus;
use Cake\Datasource\EntityInterface;
use Cake\View\Helper;

/**
 * Task-specific view helpers: status badges, status options, and field errors.
 *
 * @extends \Cake\View\Helper<\App\View\AppView>
 */
class TaskHelper extends Helper
{
    private const STATUS_BADGE_COLORS = [
        'TODO' => 'bg-secondary text-secondary-foreground',
        'IN_PROGRESS' => 'bg-orange-50 text-orange-700',
        'DONE' => 'bg-emerald-50 text-emerald-700',
    ];

    /**
     * @param \App\Model\Enum\TaskStatus $status Task status.
     * @return string
     */
    public function statusBadge(TaskStatus $status): string
    {
        return sprintf(
            '<span class="%s">%s</span>',
            UiHelper::classNames(
                'inline-flex h-5 w-fit shrink-0 items-center justify-center rounded-4xl px-2 py-1 '
                . 'text-[10px] font-medium whitespace-nowrap',
                self::STATUS_BADGE_COLORS[$status->value],
            ),
            h($status->label()),
        );
    }

    /**
     * Options for the status select, e.g. ['TODO' => 'To do', ...].
     *
     * @return array<string, string>
     */
    public function statusOptions(): array
    {
        $options = [];
        foreach (TaskStatus::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }

    /**
     * @param \App\Model\Entity\Task $task The task to delete.
     * @return string
     */
    public function deleteConfirmation(Task $task): string
    {
        return sprintf('Delete “%s”? This action cannot be undone.', $task->title);
    }

    /**
     * Field-level validation messages, e.g. "Title is required".
     *
     * @param \Cake\Datasource\EntityInterface $entity The entity.
     * @param string $field Field name.
     * @return string
     */
    public function fieldErrors(EntityInterface $entity, string $field): string
    {
        $messages = array_values(array_filter($entity->getError($field), 'is_string'));
        if ($messages === []) {
            return '';
        }

        return sprintf(
            '<p id="%s" class="text-xs font-normal text-destructive">%s</p>',
            h($this->fieldErrorId($field)),
            h(implode(', ', $messages)),
        );
    }

    /**
     * aria attributes linking an invalid field to its messages.
     *
     * @param \Cake\Datasource\EntityInterface $entity The entity.
     * @param string $field Field name.
     * @return array<string, string>
     */
    public function fieldAria(EntityInterface $entity, string $field): array
    {
        if (!$entity->hasErrors() || $entity->getError($field) === []) {
            return [];
        }

        return ['aria-invalid' => 'true', 'aria-describedby' => $this->fieldErrorId($field)];
    }

    /**
     * @param string $field Field name.
     * @return string
     */
    private function fieldErrorId(string $field): string
    {
        return "task_{$field}_error";
    }
}
