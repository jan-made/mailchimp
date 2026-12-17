<?php
declare(strict_types=1);

namespace Trejjam\MailChimp\Tests\Cases;

use GuzzleHttp;
use Tester;
use Tester\Assert;
use Trejjam\MailChimp;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

Tester\Environment::setup();

final class RequestMethodTest extends Tester\TestCase
{
    public function testSendsUpperCaseMethods() : void
    {
        $mockHandler = new GuzzleHttp\Handler\MockHandler();
        $request = new MailChimp\Request(new GuzzleHttp\Client([
            'handler' => GuzzleHttp\HandlerStack::create($mockHandler),
        ]), 'https://us1.api.mailchimp.com/3.0/', 'key-us1');

        $calls = [
            'GET' => static fn () => $request->get('lists'),
            'POST' => static fn () => $request->post('lists', []),
            'PUT' => static fn () => $request->putTyped('lists/a1', [], MailChimp\Entity\Root::class),
            'PATCH' => static fn () => $request->patchTyped('lists/a1', [], MailChimp\Entity\Root::class),
            'DELETE' => static fn () => $request->delete('lists/a1'),
        ];

        foreach ($calls as $expectedMethod => $call) {
            $mockHandler->append(new GuzzleHttp\Psr7\Response(200, [], '{}'));
            $call();

            Assert::same($expectedMethod, $mockHandler->getLastRequest()?->getMethod());
        }
    }
}

(new RequestMethodTest())->run();
