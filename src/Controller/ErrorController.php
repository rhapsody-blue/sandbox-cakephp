<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * Renders error pages (templates/Error/). The exception has already been
 * handled, so this controller must not touch the database.
 */
class ErrorController extends AppController
{
    /**
     * Skips AppController::initialize(): components could fail while rendering an error.
     *
     * @return void
     */
    public function initialize(): void
    {
    }

    /**
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event.
     * @return void
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $this->viewBuilder()->setTemplatePath('Error');
    }
}
