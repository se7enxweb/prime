<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\HttpKernel\Tests\Fragment;


use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Fragment\FragmentHandler;

/**
 * @group time-sensitive
 */
#[Group('time-sensitive')]
class FragmentHandlerTest extends TestCase
{
    private $requestStack;

    protected function setUp(): void
    {
        $this->requestStack = $this->getMockBuilder('Symfony\\Component\\HttpFoundation\\RequestStack')
            ->disableOriginalConstructor()
            ->getMock()
        ;
        $this->requestStack
            ->expects($this->any())
            ->method('getCurrentRequest')
            ->willReturn(Request::create('/'))
        ;
    }

    /**
     */
    public function testRenderWhenRendererDoesNotExist()
    {
        $this->expectException(\InvalidArgumentException::class);

        $handler = new FragmentHandler($this->requestStack);
        $handler->render('/', 'foo');
    }

    /**
     */
    public function testRenderWithUnknownRenderer()
    {
        $this->expectException(\InvalidArgumentException::class);

        $handler = $this->getHandler(new Response('foo'));

        $handler->render('/', 'bar');
    }

    /**
     */
    public function testDeliverWithUnsuccessfulResponse()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Error when rendering "http://localhost/" (Status code is 404).');

        $handler = $this->getHandler(new Response('foo', 404));

        $handler->render('/', 'foo');
    }

    public function testRender()
    {
$handler = $this->getHandler(new Response('foo'), array('/', Request::create('/'), array('foo' => 'foo', 'ignore_errors' => true)));

$this->assertEquals('foo', $handler->render('/', 'foo', array('foo' => 'foo')));
    }

    protected function getHandler($returnValue, $arguments = array())
    {
        $renderer = $this->getMockBuilder('Symfony\Component\HttpKernel\Fragment\FragmentRendererInterface')->getMock();
        $renderer
            ->expects($this->any())
            ->method('getName')
            ->willReturn('foo')
        ;
        $e = $renderer
            ->expects($this->any())
            ->method('render')
            ->willReturn($returnValue)
        ;

        if ($arguments) {
            \call_user_func_array(array($e, 'with'), $arguments);
        }

        $handler = new FragmentHandler($this->requestStack);
        $handler->addRenderer($renderer);

        return $handler;
    }
}
