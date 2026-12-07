<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Entity\Task;
use App\Model\Enum\TaskPriority;
use App\Model\Enum\TaskStatus;
use App\Model\Table\TasksTable;
use App\Test\Factory\TaskFactory;
use Cake\Database\Exception\QueryException;
use Cake\I18n\DateTime;
use Cake\TestSuite\TestCase;

class TasksTableTest extends TestCase
{
    /**
     * @var list<string>
     */
    protected array $fixtures = ['app.Tasks'];

    protected TasksTable $Tasks;

    protected function setUp(): void
    {
        parent::setUp();
        $this->Tasks = TaskFactory::table();
    }

    public function testNewTaskStartsAsMediumPriorityTodo(): void
    {
        $task = $this->Tasks->saveOrFail($this->Tasks->newEntity(['title' => 'Write tests']));

        $saved = $this->Tasks->get($task->id);
        $this->assertSame(TaskStatus::Todo, $saved->status);
        $this->assertSame(TaskPriority::Medium, $saved->priority);
    }

    public function testStoresUpperCaseValues(): void
    {
        $task = TaskFactory::create(['status' => TaskStatus::InProgress]);

        $row = $this->Tasks->getConnection()
            ->execute('SELECT status, priority FROM tasks WHERE id = ?', [$task->id])
            ->fetch('assoc');
        $this->assertSame(['status' => 'IN_PROGRESS', 'priority' => 'MEDIUM'], $row);
    }

    public function testRequiresTitle(): void
    {
        $task = $this->Tasks->newEntity(['title' => '   ']);

        $this->assertSame(['Title is required'], $this->errorMessages($task, 'title'));
    }

    public function testRequiresTitleWhenMissing(): void
    {
        $task = $this->Tasks->newEntity([]);

        $this->assertSame(['Title is required'], $this->errorMessages($task, 'title'));
    }

    public function testLimitsTitleTo200Characters(): void
    {
        $this->assertFalse($this->Tasks->newEntity(['title' => str_repeat('あ', 200)])->hasErrors());

        $task = $this->Tasks->newEntity(['title' => str_repeat('a', 201)]);
        $this->assertSame(['Title must be 200 characters or less'], $this->errorMessages($task, 'title'));
    }

    public function testLimitsDescriptionTo2000Characters(): void
    {
        $valid = $this->Tasks->newEntity(['title' => 'Task', 'description' => str_repeat('a', 2000)]);
        $this->assertFalse($valid->hasErrors());

        $task = $this->Tasks->newEntity(['title' => 'Task', 'description' => str_repeat('a', 2001)]);
        $this->assertSame(
            ['Description must be 2000 characters or less'],
            $this->errorMessages($task, 'description'),
        );
    }

    public function testRejectsUnknownStatusWithoutThrowing(): void
    {
        $task = $this->Tasks->newEntity(['title' => 'Task', 'status' => 'ARCHIVED']);

        $this->assertSame(['Status is not a valid status'], $this->errorMessages($task, 'status'));
    }

    public function testRejectsBlankStatus(): void
    {
        $task = $this->Tasks->newEntity(['title' => 'Task', 'status' => '']);

        $this->assertSame(['Status is not a valid status'], $this->errorMessages($task, 'status'));
    }

    public function testStripsTitleAndStoresBlankDescriptionAsNull(): void
    {
        $task = $this->Tasks->newEntity(['title' => '  Trim me  ', 'description' => "  \n "]);

        $this->assertSame('Trim me', $task->title);
        $this->assertNull($task->description);
    }

    public function testKeepsNonBlankDescriptionAsIs(): void
    {
        $task = $this->Tasks->newEntity(['title' => 'Task', 'description' => "  Indented\n"]);

        $this->assertSame("  Indented\n", $task->description);
    }

    public function testOnlyPermitsUiFieldsForMassAssignment(): void
    {
        $task = $this->Tasks->newEntity(['title' => 'Task', 'priority' => 'HIGH', 'id' => 'chosen']);

        $this->assertFalse($task->has('priority'));
        $this->assertFalse($task->has('id'));
    }

    public function testDatabaseRejectsInvalidStatus(): void
    {
        $task = TaskFactory::create();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessageMatches('/tasks_status_check/');

        $this->Tasks->updateQuery()
            ->set(['status' => 'ARCHIVED'], ['status' => 'string'])
            ->where(['id' => $task->id])
            ->execute();
    }

    public function testDatabaseRejectsEmptyTitle(): void
    {
        $task = TaskFactory::create();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessageMatches('/tasks_title_length_check/');

        $this->Tasks->updateQuery()->set(['title' => ''])->where(['id' => $task->id])->execute();
    }

    public function testFindNewestFirst(): void
    {
        $older = TaskFactory::create(['created' => new DateTime('-2 days')]);
        $newer = TaskFactory::create(['created' => new DateTime('-1 day')]);

        $ids = $this->Tasks->find('newestFirst')->all()->extract('id')->toList();

        $this->assertSame([$newer->id, $older->id], $ids);
    }

    /**
     * @param \App\Model\Entity\Task $task Task.
     * @param string $field Field name.
     * @return list<string>
     */
    private function errorMessages(Task $task, string $field): array
    {
        return array_values($task->getError($field));
    }
}
