<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Task;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Response;
use Cake\Validation\Validation;

/**
 * Task CRUD. Unknown, malformed, or already deleted task IDs all render
 * "Task not found." with 404.
 *
 * @property \App\Model\Table\TasksTable $Tasks
 */
class TasksController extends AppController
{
    /**
     * Fields the forms may change.
     *
     * @var list<string>
     */
    private const PERMITTED_FIELDS = ['title', 'description', 'status'];

    /**
     * GET /
     *
     * @return void
     */
    public function index(): void
    {
        $this->set('tasks', $this->Tasks->find('newestFirst')->all());
    }

    /**
     * GET /tasks/{id}
     *
     * @param string $id Task ID.
     * @return \Cake\Http\Response|null
     */
    public function view(string $id): ?Response
    {
        $task = $this->findTask($id);
        if ($task === null) {
            return $this->renderNotFound();
        }

        $this->set(compact('task'));

        return null;
    }

    /**
     * GET /tasks/new and POST /tasks
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $task = $this->Tasks->newEmptyEntity();

        if ($this->request->is('post')) {
            $task = $this->Tasks->patchEntity($task, $this->request->getData(), [
                'fields' => self::PERMITTED_FIELDS,
            ]);
            if ($this->Tasks->save($task)) {
                return $this->redirect(['_name' => 'tasks:view', 'id' => $task->id]);
            }
            $this->response = $this->response->withStatus(422);
        }

        $this->set(compact('task'));

        return null;
    }

    /**
     * GET /tasks/{id}/edit and PATCH /tasks/{id}
     *
     * @param string $id Task ID.
     * @return \Cake\Http\Response|null
     */
    public function edit(string $id): ?Response
    {
        $task = $this->findTask($id);
        if ($task === null) {
            return $this->renderNotFound();
        }

        if ($this->request->is(['patch', 'put'])) {
            $task = $this->Tasks->patchEntity($task, $this->request->getData(), [
                'fields' => self::PERMITTED_FIELDS,
            ]);
            if ($this->Tasks->save($task)) {
                return $this->redirect(['_name' => 'tasks:view', 'id' => $task->id]);
            }
            $this->response = $this->response->withStatus(422);
        }

        $this->set(compact('task'));

        return null;
    }

    /**
     * DELETE /tasks/{id}
     *
     * @param string $id Task ID.
     * @return \Cake\Http\Response
     */
    public function delete(string $id): Response
    {
        $task = $this->findTask($id);
        if ($task === null) {
            return $this->renderNotFound();
        }

        $this->Tasks->deleteOrFail($task);

        return $this->redirect(['_name' => 'tasks:index'], 303);
    }

    /**
     * Malformed IDs are rejected before querying: PostgreSQL raises an error
     * for a non-UUID value in a uuid column.
     *
     * @param string $id Task ID.
     * @return \App\Model\Entity\Task|null
     */
    private function findTask(string $id): ?Task
    {
        if (!Validation::uuid($id)) {
            return null;
        }

        try {
            return $this->Tasks->get($id);
        } catch (RecordNotFoundException) {
            return null;
        }
    }

    /**
     * @return \Cake\Http\Response
     */
    private function renderNotFound(): Response
    {
        $this->response = $this->response->withStatus(404);

        return $this->render('not_found');
    }
}
