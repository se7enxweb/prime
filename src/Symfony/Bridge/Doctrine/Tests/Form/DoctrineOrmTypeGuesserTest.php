<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Bridge\Doctrine\Tests\Form;


use PHPUnit\Framework\Attributes\DataProvider;
use Doctrine\Common\Persistence\Mapping\ClassMetadata;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Doctrine\Form\DoctrineOrmTypeGuesser;
use Symfony\Component\Form\Guess\Guess;
use Symfony\Component\Form\Guess\ValueGuess;

class DoctrineOrmTypeGuesserTest extends TestCase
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
     * @dataProvider requiredProvider
     */
    #[DataProvider('requiredProvider')]
    public function testRequiredGuesser($classMetadata, $expected)
    {
        $this->assertEquals($expected, $this->getGuesser($classMetadata)->guessRequired('TestEntity', 'field'));
    }

    public static function requiredProvider()
    {
        $allMethods = array('isNullable', 'isAssociationWithSingleJoinColumn', 'getAssociationMapping', 'getTypeOfField', 'getIdentifierFieldNames', 'hasField', 'hasAssociation', 'isSingleValuedAssociation', 'isCollectionValuedAssociation', 'getFieldNames', 'getIdentifier', 'getReflectionClass', 'isIdentifier', 'getAssociationNames', 'getAssociationTargetClass', 'isAssociationInverseSide', 'getAssociationMappedByTargetField');
        $return = array();

        // Simple field, not nullable
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->fieldMappings['field'] = true;
        $classMetadata->method('isNullable')->willReturn(false);

$return[] = array($classMetadata, new ValueGuess(true, Guess::HIGH_CONFIDENCE));

        // Simple field, nullable
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->fieldMappings['field'] = true;
        $classMetadata->method('isNullable')->willReturn(true);

$return[] = array($classMetadata, new ValueGuess(false, Guess::MEDIUM_CONFIDENCE));

        // One-to-one, nullable (by default)
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->method('isAssociationWithSingleJoinColumn')->willReturn(true);

$mapping = array('joinColumns' => array(array()));
        $classMetadata->method('getAssociationMapping')->willReturn($mapping);

$return[] = array($classMetadata, new ValueGuess(false, Guess::HIGH_CONFIDENCE));

        // One-to-one, nullable (explicit)
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->method('isAssociationWithSingleJoinColumn')->willReturn(true);

$mapping = array('joinColumns' => array(array('nullable' => true)));
        $classMetadata->method('getAssociationMapping')->willReturn($mapping);

$return[] = array($classMetadata, new ValueGuess(false, Guess::HIGH_CONFIDENCE));

        // One-to-one, not nullable
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->method('isAssociationWithSingleJoinColumn')->willReturn(true);

$mapping = array('joinColumns' => array(array('nullable' => false)));
        $classMetadata->method('getAssociationMapping')->willReturn($mapping);

$return[] = array($classMetadata, new ValueGuess(true, Guess::HIGH_CONFIDENCE));

        // One-to-many, no clue
        $classMetadata = self::generateTestDouble('Doctrine\ORM\Mapping\ClassMetadata', true, false, $allMethods, array(), '', false);
        $classMetadata->method('isAssociationWithSingleJoinColumn')->willReturn(false);

        $return[] = array($classMetadata, null);

        return $return;
    }

    private function getGuesser(ClassMetadata $classMetadata)
    {
        $em = $this->getMockBuilder('Doctrine\Common\Persistence\ObjectManager')->getMock();
        $em->expects($this->once())->method('getClassMetaData')->with('TestEntity')->willReturn($classMetadata);

        $registry = $this->getMockBuilder('Doctrine\Common\Persistence\ManagerRegistry')->getMock();
$registry->expects($this->once())->method('getManagers')->willReturn(array($em));

        return new DoctrineOrmTypeGuesser($registry);
    }
}
