<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property string $id
 * @property string $title
 * @property string|null $description
 * @property \App\Model\Enum\TaskStatus $status
 * @property \App\Model\Enum\TaskPriority $priority
 * @property \Cake\I18n\DateTime|null $due_date
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class Task extends Entity
{
    /**
     * Only the fields editable in the UI can be mass assigned.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'title' => true,
        'description' => true,
        'status' => true,
    ];
}
