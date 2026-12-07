<?php
declare(strict_types=1);

namespace App\Test\Factory;

use App\Model\Entity\Task;
use App\Model\Enum\TaskStatus;
use App\Model\Table\TasksTable;
use Cake\ORM\TableRegistry;

/**
 * Creates tasks for tests. Attributes are set without mass-assignment
 * protection, so tests may also set `created` or `priority`.
 */
class TaskFactory
{
    private static int $sequence = 0;

    /**
     * @param array<string, mixed> $attributes Attributes overriding the defaults.
     * @return \App\Model\Entity\Task
     */
    public static function create(array $attributes = []): Task
    {
        $table = self::table();
        $task = $table->newEmptyEntity();
        $task->patch($attributes + [
            'title' => sprintf('Task %d', ++self::$sequence),
            'status' => TaskStatus::Todo,
        ], ['guard' => false]);

        return $table->saveOrFail($task);
    }

    /**
     * @return \App\Model\Table\TasksTable
     */
    public static function table(): TasksTable
    {
        /** @var \App\Model\Table\TasksTable */
        return TableRegistry::getTableLocator()->get('Tasks');
    }
}
