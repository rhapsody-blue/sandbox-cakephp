<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Db\Literal;

class CreateTasks extends BaseMigration
{
    /**
     * Creates the tasks table. Status and priority are stored as upper-case
     * strings and title length is checked, matching the other sandboxes. Keep
     * the CHECK constraints in sync with TasksTable::validationDefault().
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('tasks', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'uuid', [
                'default' => Literal::from('gen_random_uuid()'),
                'null' => false,
            ])
            ->addColumn('title', 'string', ['limit' => 200, 'null' => false])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('status', 'string', ['default' => 'TODO', 'null' => false])
            // priority and due_date are not shown in the UI; kept for parity.
            ->addColumn('priority', 'string', ['default' => 'MEDIUM', 'null' => false])
            ->addColumn('due_date', 'timestamp', ['null' => true])
            ->addColumn('created', 'timestamp', ['null' => false])
            ->addColumn('modified', 'timestamp', ['null' => false])
            ->addIndex(['created'])
            ->addCheckConstraint(
                "status IN ('TODO', 'IN_PROGRESS', 'DONE')",
                ['name' => 'tasks_status_check'],
            )
            ->addCheckConstraint(
                "priority IN ('LOW', 'MEDIUM', 'HIGH')",
                ['name' => 'tasks_priority_check'],
            )
            ->addCheckConstraint(
                'char_length(title) BETWEEN 1 AND 200',
                ['name' => 'tasks_title_length_check'],
            )
            ->create();
    }
}
