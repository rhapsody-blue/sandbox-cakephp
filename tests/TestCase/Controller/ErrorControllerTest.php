<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Core\Configure;
use Cake\Event\EventManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use RuntimeException;

/**
 * The app's own error pages, shown when debug is off.
 */
class ErrorControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * @var list<string>
     */
    protected array $fixtures = ['app.Tasks'];

    protected function setUp(): void
    {
        parent::setUp();
        Configure::write('debug', false);
    }

    public function testUnknownRouteRendersGlobal404WithoutSidebar(): void
    {
        $this->get('/no-such-page');

        $this->assertResponseCode(404);
        $this->assertResponseContains('<title>Page not found | Task Manager</title>');
        $this->assertResponseContains('Return to tasks');
        $this->assertResponseNotContains('<aside');
    }

    public function testUnexpectedErrorRendersRetryLinkForGetRequests(): void
    {
        // Application::bootstrap() installs a fresh table locator for every
        // request, so a mocked table would be dropped; fail through an event instead.
        EventManager::instance()->on('Model.beforeFind', function (): void {
            throw new RuntimeException('Database is down');
        });

        $this->get('/?page=2');

        $this->assertResponseCode(500);
        $this->assertResponseContains('An unexpected error occurred. Please try again.');
        $this->assertResponseRegExp('#<a href="/\?page=2" [^>]*>Retry</a>#');
        $this->assertResponseNotContains('Database is down');
    }

    public function testErrorForNonGetRequestLinksBackToTasks(): void
    {
        // No CSRF token, so the request fails with 403.
        $this->post('/tasks', ['title' => 'New task']);

        $this->assertResponseCode(403);
        $this->assertResponseContains('An unexpected error occurred. Please try again.');
        $this->assertResponseContains('Return to tasks');
        $this->assertResponseNotContains('Retry');
    }
}
