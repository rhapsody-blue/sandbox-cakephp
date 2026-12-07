<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * Application View
 *
 * @property \App\View\Helper\UiHelper $Ui
 * @property \App\View\Helper\TaskHelper $Task
 */
class AppView extends View
{
    /**
     * @return void
     */
    public function initialize(): void
    {
        // autoSetCustomValidity adds inline oninvalid/oninput handlers, which the CSP forbids.
        $this->addHelper('Form', ['autoSetCustomValidity' => false]);
        $this->addHelper('Ui');
        $this->addHelper('Task');
    }
}
