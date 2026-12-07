<?php
declare(strict_types=1);

namespace App\Model\Enum;

use Cake\Database\Type\EnumLabelInterface;

/**
 * Task priority. Not shown in the UI yet; kept for parity with the other sandboxes.
 */
enum TaskPriority: string implements EnumLabelInterface
{
    case Low = 'LOW';
    case Medium = 'MEDIUM';
    case High = 'HIGH';

    /**
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::Low => 'Low',
            self::Medium => 'Medium',
            self::High => 'High',
        };
    }
}
