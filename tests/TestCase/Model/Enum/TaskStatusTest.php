<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Enum;

use App\Model\Enum\TaskStatus;
use Cake\TestSuite\TestCase;

class TaskStatusTest extends TestCase
{
    public function testLabels(): void
    {
        $labels = array_map(fn(TaskStatus $status): string => $status->label(), TaskStatus::cases());

        $this->assertSame(['To do', 'In progress', 'Done'], $labels);
    }
}
