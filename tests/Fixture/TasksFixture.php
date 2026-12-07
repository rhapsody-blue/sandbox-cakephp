<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * Empties the tasks table between tests. Tests create their own rows with
 * App\Test\Factory\TaskFactory.
 */
class TasksFixture extends TestFixture
{
    /**
     * @var array<array<string, mixed>>
     */
    public array $records = [];
}
