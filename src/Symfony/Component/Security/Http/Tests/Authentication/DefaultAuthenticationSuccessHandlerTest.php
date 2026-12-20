<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Security\Http\Tests\Authentication;


use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Authentication\DefaultAuthenticationSuccessHandler;
use Symfony\Component\Security\Http\HttpUtils;

class DefaultAuthenticationSuccessHandlerTest extends TestCase
{
    /**
     * Creates a test double outside a test method (in a static data provider),
     * with PHPUnit 10+'s Generator\Generator::testDouble() arguments, or with
     * PHPUnit 9's Generator::getMock().
     */
    private static function generateTestDouble($type, $mockObject, $markAsMockObject, ?array $methods = array(), array $arguments = array(), $mockClassName = '', $callOriginalConstructor = true)
    {
        if (class_exists('PHPUnit\Framework\MockObject\Generator\Generator')) {
            $generator = new \PHPUnit\Framework\MockObject\Generator\Generator();

            return $generator->testDouble($type, $mockObject, $markAsMockObject, $methods, $arguments, $mockClassName, $callOriginalConstructor);
        }

        $generator = new \PHPUnit\Framework\MockObject\Generator();

        return $generator->getMock($type, $methods, $arguments, $mockClassName, $callOriginalConstructor);
    }

    /**
     * @dataProvider getRequestRedirections
     */
    #[DataProvider('getRequestRedirections')]
    public function testRequestRedirections(Request $request, $options, $redirectedUrl)
    {
        $urlGenerator = $this->getMockBuilder('Symfony\Component\Routing\Generator\UrlGeneratorInterface')->getMock();
        $urlGenerator->expects($this->any())->method('generate')->willReturn('http://localhost/login');
        $httpUtils = new HttpUtils($urlGenerator);
        $token = $this->getMockBuilder('Symfony\Component\Security\Core\Authentication\Token\TokenInterface')->getMock();
        $handler = new DefaultAuthenticationSuccessHandler($httpUtils, $options);
        if ($request->hasSession()) {
            $handler->setProviderKey('admin');
        }
        $this->assertSame('http://localhost'.$redirectedUrl, $handler->onAuthenticationSuccess($request, $token)->getTargetUrl());
    }

    public static function getRequestRedirections()
    {
        $session = self::generateTestDouble('Symfony\Component\HttpFoundation\Session\SessionInterface', true, false);
        $session->method('get')->willReturnMap(array(
            array('_security.admin.target_path', null, '/admin/dashboard'),
        ));
        $requestWithSession = Request::create('/');
        $requestWithSession->setSession($session);

        return array(
            'default' => array(
                Request::create('/'),
                array(),
                '/',
            ),
            'forced target path' => array(
                Request::create('/'),
                array('always_use_default_target_path' => true, 'default_target_path' => '/dashboard'),
                '/dashboard',
            ),
            'target path as query string' => array(
                Request::create('/?_target_path=/dashboard'),
                array(),
                '/dashboard',
            ),
            'target path name as query string is customized' => array(
                Request::create('/?_my_target_path=/dashboard'),
                array('target_path_parameter' => '_my_target_path'),
                '/dashboard',
            ),
            'target path name as query string is customized and nested' => array(
                Request::create('/?_target_path[value]=/dashboard'),
                array('target_path_parameter' => '_target_path[value]'),
                '/dashboard',
            ),
            'target path in session' => array(
                $requestWithSession,
                array(),
                '/admin/dashboard',
            ),
            'target path as referer' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => 'http://localhost/dashboard')),
                array('use_referer' => true),
                '/dashboard',
            ),
            'target path as referer is ignored if not configured' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => 'http://localhost/dashboard')),
                array(),
                '/',
            ),
            'target path as referer when referer not set' => array(
                Request::create('/'),
                array('use_referer' => true),
                '/',
            ),
            'target path as referer when referer is ?' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => '?')),
                array('use_referer' => true),
                '/',
            ),
            'target path should be different than login URL' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => 'http://localhost/login')),
                array('use_referer' => true, 'login_path' => '/login'),
                '/',
            ),
            'target path should be different than login URL (query string does not matter)' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => 'http://localhost/login?t=1&p=2')),
                array('use_referer' => true, 'login_path' => '/login'),
                '/',
            ),
            'target path should be different than login URL (login_path as a route)' => array(
                Request::create('/', 'GET', array(), array(), array(), array('HTTP_REFERER' => 'http://localhost/login?t=1&p=2')),
                array('use_referer' => true, 'login_path' => 'login_route'),
                '/',
            ),
        );
    }
}
