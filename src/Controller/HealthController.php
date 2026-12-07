<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

/**
 * Health check for load balancers and uptime monitors: returns 200 when the
 * application boots. It does not touch the database.
 */
class HealthController extends AppController
{
    /**
     * GET /up
     *
     * @return \Cake\Http\Response
     */
    public function show(): Response
    {
        return $this->response
            ->withType('text/plain')
            ->withStringBody('OK');
    }
}
