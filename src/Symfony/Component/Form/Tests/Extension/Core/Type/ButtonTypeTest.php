<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Form\Tests\Extension\Core\Type;


use PHPUnit\Framework\Attributes\Group;
/**
 * @author Bernhard Schussek <bschussek@gmail.com>
 */
class ButtonTypeTest extends BaseTypeTest
{
    const TESTED_TYPE = 'Symfony\Component\Form\Extension\Core\Type\ButtonType';

    /**
     * @group legacy
     */
    #[Group('legacy')]
    public function testLegacyName()
    {
        $form = $this->factory->create('button');

        $this->assertSame('button', $form->getConfig()->getType()->getName());
    }

    public function testCreateButtonInstances()
    {
        $this->assertInstanceOf('Symfony\Component\Form\Button', $this->factory->create(static::TESTED_TYPE));
    }

    /**
     *
     * @param string $emptyData
     * @param null   $expectedData
     */
    public function testSubmitNullUsesDefaultEmptyData($emptyData = 'empty', $expectedData = null)
    {
        $this->expectException(\Symfony\Component\Form\Exception\BadMethodCallException::class);
        $this->expectExceptionMessage('Buttons do not support empty data.');

        parent::testSubmitNullUsesDefaultEmptyData($emptyData, $expectedData);
    }
}
