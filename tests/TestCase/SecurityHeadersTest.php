<?php
declare(strict_types=1);

namespace App\Test\TestCase;

use Cake\Core\Configure;
use Cake\Event\EventManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use RuntimeException;

/**
 * Content Security Policy and other security headers (Application::middleware()).
 */
class SecurityHeadersTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * @var list<string>
     */
    protected array $fixtures = ['app.Tasks'];

    public function testSendsNonceBasedContentSecurityPolicy(): void
    {
        $this->get('/');

        $this->assertResponseOk();
        $csp = $this->_response->getHeaderLine('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);
        $this->assertDoesNotMatchRegularExpression("/'unsafe-(inline|eval)'/", $csp);

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([^']+)'/", $csp);
        preg_match("/script-src 'self' 'nonce-([^']+)'/", $csp, $script);
        preg_match("/style-src 'self' 'nonce-([^']+)'/", $csp, $style);
        $this->assertResponseContains(sprintf('src="/js/confirm-dialog.js" defer="defer" nonce="%s"', $script[1]));
        $this->assertResponseContains(sprintf('href="/css/app.css" nonce="%s"', $style[1]));
    }

    public function testUsesNewNoncesForEveryRequest(): void
    {
        $this->get('/');
        $first = $this->_response->getHeaderLine('Content-Security-Policy');
        $this->get('/');
        $second = $this->_response->getHeaderLine('Content-Security-Policy');

        $this->assertNotSame($first, $second);
    }

    public function testRendersNoInlineScriptsOrEventHandlers(): void
    {
        $this->get('/tasks/new');

        $this->assertResponseNotRegExp('/<script(?![^>]*\bsrc=)[^>]*>/');
        $this->assertResponseNotRegExp('/\son[a-z]+="/');
        $this->assertResponseNotContains('style="');
    }

    public function testForbidsFramingWhenDebugIsOff(): void
    {
        Configure::write('debug', false);

        $this->get('/');

        $this->assertStringContainsString(
            "frame-ancestors 'none'",
            $this->_response->getHeaderLine('Content-Security-Policy'),
        );
        $this->assertHeader('X-Frame-Options', 'deny');
    }

    public function testAllowsSameOriginFramingForDebugKitInDebugMode(): void
    {
        Configure::write('debug', true);

        $this->get('/up');

        $this->assertStringContainsString(
            "frame-ancestors 'self'",
            $this->_response->getHeaderLine('Content-Security-Policy'),
        );
        $this->assertHeader('X-Frame-Options', 'sameorigin');
    }

    public function testSendsOtherSecurityHeaders(): void
    {
        $this->get('/up');

        $this->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
    }

    public function testErrorPagesGetHeadersAndNonces(): void
    {
        Configure::write('debug', false);
        EventManager::instance()->on('Model.beforeFind', function (): void {
            throw new RuntimeException('Database is down');
        });

        $this->get('/');

        $this->assertResponseCode(500);
        $csp = $this->_response->getHeaderLine('Content-Security-Policy');
        preg_match("/script-src 'self' 'nonce-([^']+)'/", $csp, $script);
        $this->assertNotEmpty($script);
        $this->assertResponseContains(sprintf('nonce="%s"', $script[1]));
        $this->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
