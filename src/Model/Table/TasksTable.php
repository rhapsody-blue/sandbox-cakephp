<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Enum\TaskPriority;
use App\Model\Enum\TaskStatus;
use ArrayObject;
use Cake\Database\Type\EnumType;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * @method \App\Model\Entity\Task newEmptyEntity()
 * @method \App\Model\Entity\Task newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Task get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Task patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TasksTable extends Table
{
    public const TITLE_MAX_LENGTH = 200;
    public const DESCRIPTION_MAX_LENGTH = 2000;

    /**
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('tasks');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->getSchema()
            ->setColumnType('status', EnumType::from(TaskStatus::class))
            ->setColumnType('priority', EnumType::from(TaskPriority::class));
    }

    /**
     * Validation rules. Keep them in sync with the CHECK constraints of the
     * tasks table; the messages match the other sandboxes.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->requirePresence('title', 'create', 'Title is required')
            ->notEmptyString('title', 'Title is required')
            ->maxLength(
                'title',
                self::TITLE_MAX_LENGTH,
                sprintf('Title must be %d characters or less', self::TITLE_MAX_LENGTH),
            )
            ->allowEmptyString('description')
            ->maxLength(
                'description',
                self::DESCRIPTION_MAX_LENGTH,
                sprintf('Description must be %d characters or less', self::DESCRIPTION_MAX_LENGTH),
            )
            ->notEmptyString('status', 'Status is not a valid status')
            ->enum('status', TaskStatus::class, 'Status is not a valid status');
    }

    /**
     * Normalizes request data: strips the title and turns a blank description into null.
     *
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event The beforeMarshal event.
     * @param \ArrayObject<string, mixed> $data Request data.
     * @param \ArrayObject<string, mixed> $options Marshaller options.
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        if (isset($data['title']) && is_string($data['title'])) {
            $data['title'] = trim($data['title']);
        }
        if (isset($data['description']) && is_string($data['description']) && trim($data['description']) === '') {
            $data['description'] = null;
        }
    }

    /**
     * Newest tasks first.
     *
     * @param \Cake\ORM\Query\SelectQuery $query The query.
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findNewestFirst(SelectQuery $query): SelectQuery
    {
        return $query->orderBy([$this->aliasField('created') => 'DESC']);
    }
}
