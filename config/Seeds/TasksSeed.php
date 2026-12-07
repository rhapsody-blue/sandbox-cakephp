<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Sample tasks for development: `bin/cake migrations seed`.
 * Idempotent: tasks whose title already exists are skipped.
 */
class TasksSeed extends BaseSeed
{
    /**
     * @return void
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Set up CI pipeline',
                'description' => null,
                'status' => 'DONE',
            ],
            [
                'title' => 'Review pull requests',
                'description' => 'Check the open PRs before the weekly sync.',
                'status' => 'TODO',
            ],
            [
                'title' => 'Prepare project proposal',
                'description' => 'Outline goals, scope, and timeline.',
                'status' => 'IN_PROGRESS',
            ],
        ];

        $existing = array_column($this->fetchAll('SELECT title FROM tasks'), 'title');
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $rows = [];
        foreach ($tasks as $index => $task) {
            if (in_array($task['title'], $existing, true)) {
                continue;
            }
            // One second apart, so "newest first" lists them in reverse order of this array.
            $timestamp = $now->modify("+{$index} seconds")->format('Y-m-d H:i:s');
            $rows[] = $task + ['created' => $timestamp, 'modified' => $timestamp];
        }

        if ($rows) {
            $this->table('tasks')->insert($rows)->save();
        }
    }
}
