<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Enum\TaskPriority;
use App\Model\Enum\TaskStatus;
use App\Model\Table\TasksTable;
use App\Test\Factory\TaskFactory;
use Cake\I18n\DateTime;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class TasksControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const MISSING_ID = '00000000-0000-4000-8000-000000000000';

    /**
     * @var list<string>
     */
    protected array $fixtures = ['app.Tasks'];

    protected TasksTable $Tasks;

    protected function setUp(): void
    {
        parent::setUp();
        $this->Tasks = TaskFactory::table();
        $this->enableCsrfToken();
    }

    public function testIndexListsTasksNewestFirst(): void
    {
        TaskFactory::create(['title' => 'Older', 'created' => new DateTime('-2 days')]);
        TaskFactory::create([
            'title' => 'Newer',
            'description' => 'Newer details',
            'status' => TaskStatus::InProgress,
            'created' => new DateTime('-1 day'),
        ]);

        $this->get('/');

        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertLessThan(strpos($body, 'Older'), strpos($body, 'Newer'));
        $this->assertResponseContains('Newer details');
        $this->assertResponseContains('In progress');
        $this->assertResponseContains('aria-label="Delete Newer"');
        $this->assertResponseNotContains('No tasks yet');
    }

    public function testIndexShowsEmptyState(): void
    {
        $this->get('/');

        $this->assertResponseOk();
        $this->assertResponseContains('No tasks yet');
        $this->assertResponseContains('Create task');
    }

    public function testViewShowsTask(): void
    {
        $task = TaskFactory::create([
            'title' => 'Visible task',
            'description' => 'Some details',
            'status' => TaskStatus::Done,
        ]);

        $this->get("/tasks/{$task->id}");

        $this->assertResponseOk();
        $this->assertResponseContains('<title>Visible task | Task Manager</title>');
        $this->assertResponseContains('Some details');
        $this->assertResponseContains('Done');
        $this->assertResponseContains("/tasks/{$task->id}/edit");
        $this->assertResponseContains('data-confirm="Delete “Visible task”? This action cannot be undone."');
    }

    public function testViewShowsPlaceholderWithoutDescription(): void
    {
        $task = TaskFactory::create();

        $this->get("/tasks/{$task->id}");

        $this->assertResponseContains('No description has been added.');
    }

    public function testViewRendersTaskNotFoundForMissingTask(): void
    {
        $this->get('/tasks/' . self::MISSING_ID);

        $this->assertTaskNotFound();
    }

    public function testViewRendersTaskNotFoundForMalformedId(): void
    {
        $this->get('/tasks/not-a-uuid');

        $this->assertTaskNotFound();
    }

    public function testNewRendersFormWithoutStatus(): void
    {
        $this->get('/tasks/new');

        $this->assertResponseOk();
        $this->assertResponseContains('Create a task');
        $this->assertResponseContains('name="title"');
        $this->assertResponseNotContains('name="status"');
    }

    public function testCreateCreatesTodoTaskAndRedirectsToIt(): void
    {
        $this->post('/tasks', ['title' => '  New task  ', 'description' => 'Details']);

        $task = $this->Tasks->find()->firstOrFail();
        $this->assertRedirect("/tasks/{$task->id}");
        $saved = $this->Tasks->get($task->id);
        $this->assertSame('New task', $saved->title);
        $this->assertSame('Details', $saved->description);
        $this->assertSame(TaskStatus::Todo, $saved->status);
    }

    public function testCreateIgnoresFieldsThatAreNotPermitted(): void
    {
        $this->post('/tasks', ['title' => 'New task', 'priority' => 'HIGH']);

        $task = $this->Tasks->find()->firstOrFail();
        $this->assertSame(TaskPriority::Medium, $this->Tasks->get($task->id)->priority);
    }

    public function testCreateRerendersFormWith422WhenInvalid(): void
    {
        $this->post('/tasks', ['title' => ' ', 'description' => 'Keep me']);

        $this->assertResponseCode(422);
        $this->assertResponseContains('Title is required');
        $this->assertResponseContains('aria-invalid="true"');
        $this->assertResponseContains('Keep me');
        $this->assertSame(0, $this->Tasks->find()->count());
    }

    public function testCreateRerendersFormWith422WithoutParams(): void
    {
        $this->post('/tasks', []);

        $this->assertResponseCode(422);
        $this->assertResponseContains('Title is required');
        $this->assertSame(0, $this->Tasks->find()->count());
    }

    public function testCreateRequiresCsrfToken(): void
    {
        $this->_csrfToken = false;

        $this->post('/tasks', ['title' => 'New task']);

        $this->assertResponseCode(403);
        $this->assertSame(0, $this->Tasks->find()->count());
    }

    public function testEditRendersFormWithStatus(): void
    {
        $task = TaskFactory::create(['title' => 'Before', 'status' => TaskStatus::InProgress]);

        $this->get("/tasks/{$task->id}/edit");

        $this->assertResponseOk();
        $this->assertResponseContains('value="Before"');
        $this->assertResponseContains('<option value="IN_PROGRESS" selected="selected">In progress</option>');
    }

    public function testEditRendersTaskNotFoundForMissingTask(): void
    {
        $this->get('/tasks/' . self::MISSING_ID . '/edit');

        $this->assertTaskNotFound();
    }

    public function testUpdateChangesTitleAndStatus(): void
    {
        $task = TaskFactory::create(['title' => 'Before']);

        $this->patch("/tasks/{$task->id}", ['title' => 'After', 'status' => 'IN_PROGRESS']);

        $this->assertRedirect("/tasks/{$task->id}");
        $saved = $this->Tasks->get($task->id);
        $this->assertSame('After', $saved->title);
        $this->assertSame(TaskStatus::InProgress, $saved->status);
    }

    public function testUpdateAcceptsMethodOverrideFromHtmlForms(): void
    {
        $task = TaskFactory::create(['title' => 'Before']);

        $this->post("/tasks/{$task->id}", ['_method' => 'PATCH', 'title' => 'After', 'status' => 'DONE']);

        $this->assertRedirect("/tasks/{$task->id}");
        $this->assertSame(TaskStatus::Done, $this->Tasks->get($task->id)->status);
    }

    public function testUpdateIgnoresFieldsThatAreNotPermitted(): void
    {
        $task = TaskFactory::create();

        $this->patch("/tasks/{$task->id}", ['title' => 'After', 'priority' => 'HIGH']);

        $this->assertSame(TaskPriority::Medium, $this->Tasks->get($task->id)->priority);
    }

    public function testUpdateRerendersFormWith422ForInvalidStatus(): void
    {
        $task = TaskFactory::create(['title' => 'Before']);

        $this->patch("/tasks/{$task->id}", ['title' => 'After', 'status' => 'ARCHIVED']);

        $this->assertResponseCode(422);
        $this->assertResponseContains('Status is not a valid status');
        $this->assertSame('Before', $this->Tasks->get($task->id)->title);
    }

    public function testUpdateRendersTaskNotFoundWhenTaskWasDeleted(): void
    {
        $task = TaskFactory::create();
        $this->Tasks->deleteOrFail($task);

        $this->patch("/tasks/{$task->id}", ['title' => 'Too late']);

        $this->assertTaskNotFound();
    }

    public function testDeleteDeletesTaskAndRedirectsWith303(): void
    {
        $task = TaskFactory::create();

        $this->delete("/tasks/{$task->id}");

        $this->assertResponseCode(303);
        $this->assertRedirect('/');
        $this->assertFalse($this->Tasks->exists(['id' => $task->id]));
    }

    public function testDeleteRendersTaskNotFoundWhenTaskWasAlreadyDeleted(): void
    {
        $this->delete('/tasks/' . self::MISSING_ID);

        $this->assertTaskNotFound();
    }

    private function assertTaskNotFound(): void
    {
        $this->assertResponseCode(404);
        $this->assertResponseContains('Task not found.');
        $this->assertResponseContains('Back to tasks');
        // Rendered in the normal layout, with the sidebar.
        $this->assertResponseContains('<aside');
    }
}
