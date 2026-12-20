<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Bridge\PhpUnit;

use PHPUnit\Framework\Attributes\After;

/**
 * Expects an E_USER_DEPRECATED message on PHPUnit 9 as well as PHPUnit 10+.
 *
 * PHPUnit 10+ has TestCase::expectUserDeprecationMessage(); PHPUnit 9 only
 * checks deprecations it converts to exceptions. On PHPUnit 9 the message is
 * recorded by an error handler and asserted after the test.
 */
trait ExpectUserDeprecationMessageTrait
{
    private $expectedUserDeprecationMessages;
    private $seenUserDeprecationMessages = array();

    protected function expectUserDeprecationMessageCompat($message)
    {
        if (method_exists($this, 'expectUserDeprecationMessage')) {
            $this->expectUserDeprecationMessage($message);

            return;
        }

        if (null === $this->expectedUserDeprecationMessages) {
            $this->expectedUserDeprecationMessages = array();
            $seen = &$this->seenUserDeprecationMessages;
            $previous = set_error_handler(function ($type, $msg) use (&$seen, &$previous) {
                if (E_USER_DEPRECATED === $type) {
                    $seen[] = $msg;

                    return true;
                }

                return $previous ? \call_user_func_array($previous, \func_get_args()) : false;
            });
        }

        $this->expectedUserDeprecationMessages[] = $message;
    }

    /**
     * @after
     */
    #[After]
    public function assertExpectedUserDeprecationMessages()
    {
        if (null === $this->expectedUserDeprecationMessages) {
            return;
        }

        restore_error_handler();
        $expected = $this->expectedUserDeprecationMessages;
        $seen = $this->seenUserDeprecationMessages;
        $this->expectedUserDeprecationMessages = null;
        $this->seenUserDeprecationMessages = array();

        foreach ($expected as $message) {
            $this->assertContains($message, $seen, sprintf('Expected user deprecation "%s" was not triggered.', $message));
        }
    }
}
