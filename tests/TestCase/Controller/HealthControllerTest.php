<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class HealthControllerTest extends TestCase
{
    use IntegrationTestTrait;

    public function testShowReturnsOk(): void
    {
        $this->get('/up');

        $this->assertResponseOk();
        $this->assertContentType('text/plain');
        $this->assertResponseEquals('OK');
    }
}
