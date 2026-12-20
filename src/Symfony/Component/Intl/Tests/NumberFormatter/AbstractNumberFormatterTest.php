<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Intl\Tests\NumberFormatter;


use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Intl\Globals\IntlGlobals;
use Symfony\Component\Intl\NumberFormatter\NumberFormatter;
use Symfony\Component\Intl\Util\IntlTestHelper;

/**
 * Note that there are some values written like -2147483647 - 1. This is the lower 32bit int max and is a known
 * behavior of PHP.
 */
abstract class AbstractNumberFormatterTest extends TestCase
{
    /**
     * @dataProvider formatCurrencyWithDecimalStyleProvider
     */
    #[DataProvider('formatCurrencyWithDecimalStyleProvider')]
    public function testFormatCurrencyWithDecimalStyle($value, $currency, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $actual = $formatter->formatCurrency($value, $currency);
        $this->assertEquals($this->normalizeIntlString($expected), $this->normalizeIntlString($actual));
    }

    public static function formatCurrencyWithDecimalStyleProvider()
    {
        return array(
            array(100, 'ALL', '100'),
            array(100, 'BRL', '100'),
            array(100, 'CRC', '100'),
            array(100, 'JPY', '100'),
            array(100, 'CHF', '100'),
            array(-100, 'ALL', '-100'),
            array(-100, 'BRL', '-100'),
            array(-100, 'CRC', '-100'),
            array(-100, 'JPY', '-100'),
            array(-100, 'CHF', '-100'),
            array(1000.12, 'ALL', '1,000.12'),
            array(1000.12, 'BRL', '1,000.12'),
            array(1000.12, 'CRC', '1,000.12'),
            array(1000.12, 'JPY', '1,000.12'),
            array(1000.12, 'CHF', '1,000.12'),
        );
    }

    /**
     * @dataProvider formatCurrencyWithCurrencyStyleProvider
     */
    #[DataProvider('formatCurrencyWithCurrencyStyleProvider')]
    public function testFormatCurrencyWithCurrencyStyle($value, $currency, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);
        $this->assertEquals($this->normalizeIntlString($expected), $this->normalizeIntlString($formatter->formatCurrency($value, $currency)));
    }

    public static function formatCurrencyWithCurrencyStyleProvider()
    {
        return array(
            array(100, 'ALL', 'ALL100'),
            array(-100, 'ALL', '-ALL100'),
            array(1000.12, 'ALL', 'ALL1,000'),

            array(100, 'JPY', '¥100'),
            array(-100, 'JPY', '-¥100'),
            array(1000.12, 'JPY', '¥1,000'),

            array(100, 'EUR', '€100.00'),
            array(-100, 'EUR', '-€100.00'),
            array(1000.12, 'EUR', '€1,000.12'),
        );
    }

    /**
     * @dataProvider formatCurrencyWithCurrencyStyleCostaRicanColonsRoundingProvider
     */
    #[DataProvider('formatCurrencyWithCurrencyStyleCostaRicanColonsRoundingProvider')]
    public function testFormatCurrencyWithCurrencyStyleCostaRicanColonsRounding($value, $currency, $symbol, $expected)
    {
        IntlTestHelper::requireIntl($this, '58.1');

        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);
        $this->assertEquals($this->normalizeIntlString(sprintf($expected, $symbol)), $this->normalizeIntlString($formatter->formatCurrency($value, $currency)));
    }

    public static function formatCurrencyWithCurrencyStyleCostaRicanColonsRoundingProvider()
    {
        return array(
            array(100, 'CRC', 'CRC', '%s100.00'),
            array(-100, 'CRC', 'CRC', '-%s100.00'),
            array(1000.12, 'CRC', 'CRC', '%s1,000.12'),
        );
    }

    /**
     * @dataProvider formatCurrencyWithCurrencyStyleBrazilianRealRoundingProvider
     */
    #[DataProvider('formatCurrencyWithCurrencyStyleBrazilianRealRoundingProvider')]
    public function testFormatCurrencyWithCurrencyStyleBrazilianRealRounding($value, $currency, $symbol, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);
        $this->assertEquals(sprintf($expected, $symbol), $formatter->formatCurrency($value, $currency));
    }

    public static function formatCurrencyWithCurrencyStyleBrazilianRealRoundingProvider()
    {
        return array(
            array(100, 'BRL', 'R', '%s$100.00'),
            array(-100, 'BRL', 'R', '-%s$100.00'),
            array(1000.12, 'BRL', 'R', '%s$1,000.12'),

            // Rounding checks
            array(1000.121, 'BRL', 'R', '%s$1,000.12'),
            array(1000.123, 'BRL', 'R', '%s$1,000.12'),
            array(1000.125, 'BRL', 'R', '%s$1,000.12'),
            array(1000.127, 'BRL', 'R', '%s$1,000.13'),
            array(1000.129, 'BRL', 'R', '%s$1,000.13'),
            array(11.50999, 'BRL', 'R', '%s$11.51'),
            array(11.9999464, 'BRL', 'R', '%s$12.00'),
        );
    }

    /**
     * @dataProvider formatCurrencyWithCurrencyStyleSwissRoundingProvider
     */
    #[DataProvider('formatCurrencyWithCurrencyStyleSwissRoundingProvider')]
    public function testFormatCurrencyWithCurrencyStyleSwissRounding($value, $currency, $symbol, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);
        $this->assertEquals($this->normalizeIntlString(sprintf($expected, $symbol)), $this->normalizeIntlString($formatter->formatCurrency($value, $currency)));
    }

    public static function formatCurrencyWithCurrencyStyleSwissRoundingProvider()
    {
        return array(
            array(100, 'CHF', 'CHF', '%s100.00'),
            array(-100, 'CHF', 'CHF', '-%s100.00'),
            array(1000.12, 'CHF', 'CHF', '%s1,000.12'),
            array('1000.12', 'CHF', 'CHF', '%s1,000.12'),

            // Rounding checks
            array(1000.121, 'CHF', 'CHF', '%s1,000.12'),
            array(1000.123, 'CHF', 'CHF', '%s1,000.12'),
            array(1000.125, 'CHF', 'CHF', '%s1,000.12'),
            array(1000.127, 'CHF', 'CHF', '%s1,000.13'),
            array(1000.129, 'CHF', 'CHF', '%s1,000.13'),

            array(1200000.00, 'CHF', 'CHF', '%s1,200,000.00'),
            array(1200000.1, 'CHF', 'CHF', '%s1,200,000.10'),
            array(1200000.10, 'CHF', 'CHF', '%s1,200,000.10'),
            array(1200000.101, 'CHF', 'CHF', '%s1,200,000.10'),
        );
    }

    public function testFormat()
    {
        $errorCode = IntlGlobals::U_ZERO_ERROR;
        $errorMessage = 'U_ZERO_ERROR';

        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $this->assertSame('9.555', $formatter->format(9.555));

        $this->assertSame($errorMessage, $this->getIntlErrorMessage());
        $this->assertSame($errorCode, $this->getIntlErrorCode());
        $this->assertFalse($this->isIntlFailure($this->getIntlErrorCode()));
        $this->assertSame($errorMessage, $formatter->getErrorMessage());
        $this->assertSame($errorCode, $formatter->getErrorCode());
        $this->assertFalse($this->isIntlFailure($formatter->getErrorCode()));
    }

    public function testFormatWithCurrencyStyle()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);
        $this->assertEquals('¤1.00', $formatter->format(1));
    }

    /**
     * @dataProvider formatTypeInt32Provider
     */
    #[DataProvider('formatTypeInt32Provider')]
    public function testFormatTypeInt32($formatter, $value, $expected, $message = '')
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_INT32);
        $this->assertEquals($expected, $formattedValue, $message);
    }

    public static function formatTypeInt32Provider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $message = '->format() TYPE_INT32 formats inconsistently an integer if out of the 32 bit range.';

        return array(
            array($formatter, 1, '1'),
            array($formatter, 1.1, '1'),
            array($formatter, 2147483648, '-2,147,483,648', $message),
            array($formatter, -2147483649, '2,147,483,647', $message),
        );
    }

    /**
     * @dataProvider formatTypeInt32WithCurrencyStyleProvider
     */
    #[DataProvider('formatTypeInt32WithCurrencyStyleProvider')]
    public function testFormatTypeInt32WithCurrencyStyle($formatter, $value, $expected, $message = '')
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_INT32);
        $this->assertEquals($expected, $formattedValue, $message);
    }

    public static function formatTypeInt32WithCurrencyStyleProvider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        $message = '->format() TYPE_INT32 formats inconsistently an integer if out of the 32 bit range.';

        return array(
            array($formatter, 1, '¤1.00'),
            array($formatter, 1.1, '¤1.00'),
            array($formatter, 2147483648, '-¤2,147,483,648.00', $message),
            array($formatter, -2147483649, '¤2,147,483,647.00', $message),
        );
    }

    /**
     * The parse() method works differently with integer out of the 32 bit range. format() works fine.
     *
     * @dataProvider formatTypeInt64Provider
     */
    #[DataProvider('formatTypeInt64Provider')]
    public function testFormatTypeInt64($formatter, $value, $expected)
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_INT64);
        $this->assertEquals($expected, $formattedValue);
    }

    public static function formatTypeInt64Provider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        return array(
            array($formatter, 1, '1'),
            array($formatter, 1.1, '1'),
            array($formatter, 2147483648, '2,147,483,648'),
            array($formatter, -2147483649, '-2,147,483,649'),
        );
    }

    /**
     * @dataProvider formatTypeInt64WithCurrencyStyleProvider
     */
    #[DataProvider('formatTypeInt64WithCurrencyStyleProvider')]
    public function testFormatTypeInt64WithCurrencyStyle($formatter, $value, $expected)
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_INT64);
        $this->assertEquals($expected, $formattedValue);
    }

    public static function formatTypeInt64WithCurrencyStyleProvider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        return array(
            array($formatter, 1, '¤1.00'),
            array($formatter, 1.1, '¤1.00'),
            array($formatter, 2147483648, '¤2,147,483,648.00'),
            array($formatter, -2147483649, '-¤2,147,483,649.00'),
        );
    }

    /**
     * @dataProvider formatTypeDoubleProvider
     */
    #[DataProvider('formatTypeDoubleProvider')]
    public function testFormatTypeDouble($formatter, $value, $expected)
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_DOUBLE);
        $this->assertEquals($expected, $formattedValue);
    }

    public static function formatTypeDoubleProvider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        return array(
            array($formatter, 1, '1'),
            array($formatter, 1.1, '1.1'),
        );
    }

    /**
     * @dataProvider formatTypeDoubleWithCurrencyStyleProvider
     */
    #[DataProvider('formatTypeDoubleWithCurrencyStyleProvider')]
    public function testFormatTypeDoubleWithCurrencyStyle($formatter, $value, $expected)
    {
        $formattedValue = $formatter->format($value, NumberFormatter::TYPE_DOUBLE);
        $this->assertEquals($expected, $formattedValue);
    }

    public static function formatTypeDoubleWithCurrencyStyleProvider()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        return array(
            array($formatter, 1, '¤1.00'),
            array($formatter, 1.1, '¤1.10'),
        );
    }

    /**
     * @dataProvider formatTypeCurrencyProvider
     */
    #[DataProvider('formatTypeCurrencyProvider')]
    public function testFormatTypeCurrency($formatter, $value)
    {
        $this->assertTypeRejected($formatter, function () use ($formatter, $value) {
            return $formatter->format($value, NumberFormatter::TYPE_CURRENCY);
        });
    }

    /**
     * @dataProvider formatTypeCurrencyProvider
     */
    #[DataProvider('formatTypeCurrencyProvider')]
    public function testFormatTypeCurrencyReturn($formatter, $value)
    {
        $this->assertTypeRejected($formatter, function () use ($formatter, $value) {
            return $formatter->format($value, NumberFormatter::TYPE_CURRENCY);
        });
    }

    public static function formatTypeCurrencyProvider()
    {
        $df = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $cf = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        return array(
            array($df, 1),
            array($cf, 1),
        );
    }

    /**
     * @dataProvider formatFractionDigitsProvider
     */
    #[DataProvider('formatFractionDigitsProvider')]
    public function testFormatFractionDigits($value, $expected, $fractionDigits = null, $expectedFractionDigits = 1)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $attributeRet = null;
        if (null !== $fractionDigits) {
            try {
                $attributeRet = $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $fractionDigits);
            } catch (\TypeError $e) {
                $attributeRet = false;
            }
        }

        $formattedValue = $formatter->format($value);
        $this->assertSame($expected, $formattedValue);
        $this->assertSame($expectedFractionDigits, $formatter->getAttribute(NumberFormatter::FRACTION_DIGITS));

        if (null !== $attributeRet && \is_int($fractionDigits) && $fractionDigits >= 0) {
            $this->assertTrue($attributeRet);
        }
    }

    public static function formatFractionDigitsProvider()
    {
        return array(
            array(1.123, '1.123', null, 0),
            array(1.123, '1', 0, 0),
            array(1.123, '1.1', 1, 1),
            array(1.123, '1.12', 2, 2),
            array(1.123, '1', -1, 0),
            array(1.123, '1', 'abc', 0),
        );
    }

    /**
     * @dataProvider formatGroupingUsedProvider
     */
    #[DataProvider('formatGroupingUsedProvider')]
    public function testFormatGroupingUsed($value, $expected, $groupingUsed = null, $expectedGroupingUsed = 1)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $attributeRet = null;
        if (null !== $groupingUsed) {
            try {
                $attributeRet = $formatter->setAttribute(NumberFormatter::GROUPING_USED, $groupingUsed);
            } catch (\TypeError $e) {
                $attributeRet = false;
            }
        }

        $formattedValue = $formatter->format($value);
        $this->assertSame($expected, $formattedValue);
        $this->assertSame($expectedGroupingUsed, $formatter->getAttribute(NumberFormatter::GROUPING_USED));

        if (null !== $attributeRet && \is_int($groupingUsed) && $groupingUsed >= 0) {
            $this->assertTrue($attributeRet);
        }
    }

    public static function formatGroupingUsedProvider()
    {
        return array(
            array(1000, '1,000', null, 1),
            array(1000, '1000', 0, 0),
            array(1000, '1,000', 1, 1),
            array(1000, '1,000', 2, 1),
            array(1000, '1000', 'abc', 0),
            array(1000, '1,000', -1, 1),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundHalfUpProvider
     */
    #[DataProvider('formatRoundingModeRoundHalfUpProvider')]
    public function testFormatRoundingModeHalfUp($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_HALFUP);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_HALFUP rounding mode.');
    }

    public static function formatRoundingModeRoundHalfUpProvider()
    {
        // The commented value is differently rounded by intl's NumberFormatter in 32 and 64 bit architectures
        return array(
            array(1.121, '1.12'),
            array(1.123, '1.12'),
            // array(1.125, '1.13'),
            array(1.127, '1.13'),
            array(1.129, '1.13'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundHalfDownProvider
     */
    #[DataProvider('formatRoundingModeRoundHalfDownProvider')]
    public function testFormatRoundingModeHalfDown($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_HALFDOWN);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_HALFDOWN rounding mode.');
    }

    public static function formatRoundingModeRoundHalfDownProvider()
    {
        return array(
            array(1.121, '1.12'),
            array(1.123, '1.12'),
            array(1.125, '1.12'),
            array(1.127, '1.13'),
            array(1.129, '1.13'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundHalfEvenProvider
     */
    #[DataProvider('formatRoundingModeRoundHalfEvenProvider')]
    public function testFormatRoundingModeHalfEven($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_HALFEVEN);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_HALFEVEN rounding mode.');
    }

    public static function formatRoundingModeRoundHalfEvenProvider()
    {
        return array(
            array(1.121, '1.12'),
            array(1.123, '1.12'),
            array(1.125, '1.12'),
            array(1.127, '1.13'),
            array(1.129, '1.13'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundCeilingProvider
     */
    #[DataProvider('formatRoundingModeRoundCeilingProvider')]
    public function testFormatRoundingModeCeiling($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_CEILING);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_CEILING rounding mode.');
    }

    public static function formatRoundingModeRoundCeilingProvider()
    {
        return array(
            array(1.123, '1.13'),
            array(1.125, '1.13'),
            array(1.127, '1.13'),
            array(-1.123, '-1.12'),
            array(-1.125, '-1.12'),
            array(-1.127, '-1.12'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundFloorProvider
     */
    #[DataProvider('formatRoundingModeRoundFloorProvider')]
    public function testFormatRoundingModeFloor($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_FLOOR);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_FLOOR rounding mode.');
    }

    public static function formatRoundingModeRoundFloorProvider()
    {
        return array(
            array(1.123, '1.12'),
            array(1.125, '1.12'),
            array(1.127, '1.12'),
            array(-1.123, '-1.13'),
            array(-1.125, '-1.13'),
            array(-1.127, '-1.13'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundDownProvider
     */
    #[DataProvider('formatRoundingModeRoundDownProvider')]
    public function testFormatRoundingModeDown($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_DOWN);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_DOWN rounding mode.');
    }

    public static function formatRoundingModeRoundDownProvider()
    {
        return array(
            array(1.123, '1.12'),
            array(1.125, '1.12'),
            array(1.127, '1.12'),
            array(-1.123, '-1.12'),
            array(-1.125, '-1.12'),
            array(-1.127, '-1.12'),
            array(1020 / 100, '10.20'),
        );
    }

    /**
     * @dataProvider formatRoundingModeRoundUpProvider
     */
    #[DataProvider('formatRoundingModeRoundUpProvider')]
    public function testFormatRoundingModeUp($value, $expected)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);

        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_UP);
        $this->assertSame($expected, $formatter->format($value), '->format() with ROUND_UP rounding mode.');
    }

    public static function formatRoundingModeRoundUpProvider()
    {
        return array(
            array(1.123, '1.13'),
            array(1.125, '1.13'),
            array(1.127, '1.13'),
            array(-1.123, '-1.13'),
            array(-1.125, '-1.13'),
            array(-1.127, '-1.13'),
            array(1020 / 100, '10.20'),
        );
    }

    public function testGetLocale()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $this->assertEquals('en', $formatter->getLocale());
    }

    public function testGetSymbol()
    {
        $decimalFormatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $currencyFormatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        $r = new \ReflectionProperty('Symfony\Component\Intl\NumberFormatter\NumberFormatter', 'enSymbols');
        if (\PHP_VERSION_ID < 80100) {
            $r->setAccessible(true);
        }
        $expected = $r->getValue(null);

        for ($i = 0; $i <= 17; ++$i) {
            $this->assertSame($expected[1][$i], $decimalFormatter->getSymbol($i));
            $this->assertSame($expected[2][$i], $currencyFormatter->getSymbol($i));
        }
    }

    public function testGetTextAttribute()
    {
        $decimalFormatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $currencyFormatter = static::getNumberFormatter('en', NumberFormatter::CURRENCY);

        $r = new \ReflectionProperty('Symfony\Component\Intl\NumberFormatter\NumberFormatter', 'enTextAttributes');
        if (\PHP_VERSION_ID < 80100) {
            $r->setAccessible(true);
        }
        $expected = $r->getValue(null);

        for ($i = 0; $i <= 5; ++$i) {
            $this->assertTrue(\is_string((string) $decimalFormatter->getTextAttribute($i)));
            $this->assertTrue(\is_string((string) $currencyFormatter->getTextAttribute($i)));
        }
    }

    /**
     * @dataProvider parseProvider
     */
    #[DataProvider('parseProvider')]
    public function testParse($value, $expected, $message, $expectedPosition, $groupingUsed = true)
    {
        $position = 0;
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setAttribute(NumberFormatter::GROUPING_USED, $groupingUsed);
        $parsedValue = $formatter->parse($value, NumberFormatter::TYPE_DOUBLE, $position);
        $this->assertSame($expected, $parsedValue, $message);
        $this->assertSame($expectedPosition, $position, $message);

        if (false === $expected) {
            $errorCode = IntlGlobals::U_PARSE_ERROR;
            $errorMessage = 'Number parsing failed: U_PARSE_ERROR';
        } else {
            $errorCode = IntlGlobals::U_ZERO_ERROR;
            $errorMessage = 'U_ZERO_ERROR';
        }

        $this->assertStringEndsWith($errorMessage, $this->getIntlErrorMessage());
        $this->assertSame($errorCode, $this->getIntlErrorCode());
        $this->assertSame(0 !== $errorCode, $this->isIntlFailure($this->getIntlErrorCode()));
        $this->assertStringEndsWith($errorMessage, $formatter->getErrorMessage());
        $this->assertSame($errorCode, $formatter->getErrorCode());
        $this->assertSame(0 !== $errorCode, $this->isIntlFailure($formatter->getErrorCode()));
    }

    public static function parseProvider()
    {
        return array(
            array('prefix1', false, '->parse() does not parse a number with a string prefix.', 0),
            array('1.4suffix', (float) 1.4, '->parse() parses a number with a string suffix.', 3),
            array('-.4suffix', (float) -0.4, '->parse() parses a negative dot float with suffix.', 3),
            array('-123,4', false, '->parse() does not parse when invalid grouping used.', 6),
            array('-123,4567', false, '->parse() does not parse when invalid grouping used.', 9),
            array('-123,,456', false, '->parse() does not parse when invalid grouping used.', 4),
            array('-123,,456', -123.0, '->parse() parses when grouping is disabled.', 4, false),
            array('239.', 239.0, '->parse() parses when string ends with decimal separator.', 4, false),
        );
    }

    private function normalizeIntlString($value)
    {
        return str_replace(array("\xC2\xA0", "\xE2\x80\xAF", ' '), '', (string) $value);
    }

    public function testParseTypeDefault()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $this->assertTypeRejected($formatter, function () use ($formatter) {
            return $formatter->parse('1', NumberFormatter::TYPE_DEFAULT);
        });
    }

    /**
     * @dataProvider parseTypeInt32Provider
     */
    #[DataProvider('parseTypeInt32Provider')]
    public function testParseTypeInt32($value, $expected, $message = '')
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $parsedValue = $formatter->parse($value, NumberFormatter::TYPE_INT32);
        $this->assertSame($expected, $parsedValue, $message);
    }

    public static function parseTypeInt32Provider()
    {
        return array(
            array('1', 1),
            array('1.1', 1),
            array('.1', 0),
            array('2,147,483,647', 2147483647),
            array('-2,147,483,648', -2147483647 - 1),
            array('2,147,483,648', false, '->parse() TYPE_INT32 returns false when the number is greater than the integer positive range.'),
            array('-2,147,483,649', false, '->parse() TYPE_INT32 returns false when the number is greater than the integer negative range.'),
        );
    }

    public function testParseTypeInt64With32BitIntegerInPhp32Bit()
    {
        IntlTestHelper::require32Bit($this);

        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $parsedValue = $formatter->parse('2,147,483,647', NumberFormatter::TYPE_INT64);
        $this->assertIsInt($parsedValue);
        $this->assertEquals(2147483647, $parsedValue);

        $parsedValue = $formatter->parse('-2,147,483,648', NumberFormatter::TYPE_INT64);

        // Bug #59597 was fixed on PHP 5.3.14 and 5.4.4
        // The negative PHP_INT_MAX was being converted to float
        if ((\PHP_VERSION_ID < 50400 && \PHP_VERSION_ID >= 50314) || \PHP_VERSION_ID >= 50404 || (\extension_loaded('intl') && method_exists('IntlDateFormatter', 'setTimeZone'))) {
            $this->assertIsInt($parsedValue);
        } else {
            $this->assertIsFloat($parsedValue);
        }

        $this->assertEquals(-2147483648, $parsedValue);
    }

    public function testParseTypeInt64With32BitIntegerInPhp64Bit()
    {
        IntlTestHelper::require64Bit($this);

        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $parsedValue = $formatter->parse('2,147,483,647', NumberFormatter::TYPE_INT64);
        $this->assertIsInt($parsedValue);
        $this->assertEquals(2147483647, $parsedValue);

        $parsedValue = $formatter->parse('-2,147,483,648', NumberFormatter::TYPE_INT64);
        $this->assertIsInt($parsedValue);
        $this->assertEquals(-2147483647 - 1, $parsedValue);
    }

    /**
     * If PHP is compiled in 32bit mode, the returned value for a 64bit integer are float numbers.
     */
    public function testParseTypeInt64With64BitIntegerInPhp32Bit()
    {
        IntlTestHelper::require32Bit($this);

        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        // int 64 using only 32 bit range strangeness
        $parsedValue = $formatter->parse('2,147,483,648', NumberFormatter::TYPE_INT64);
        $this->assertIsFloat($parsedValue);
        $this->assertEquals(2147483648, $parsedValue, '->parse() TYPE_INT64 does not use true 64 bit integers, using only the 32 bit range.');

        $parsedValue = $formatter->parse('-2,147,483,649', NumberFormatter::TYPE_INT64);
        $this->assertIsFloat($parsedValue);
        $this->assertEquals(-2147483649, $parsedValue, '->parse() TYPE_INT64 does not use true 64 bit integers, using only the 32 bit range.');
    }

    /**
     * If PHP is compiled in 64bit mode, the returned value for a 64bit integer are 32bit integer numbers.
     */
    public function testParseTypeInt64With64BitIntegerInPhp64Bit()
    {
        IntlTestHelper::require64Bit($this);

        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);

        $parsedValue = $formatter->parse('2,147,483,648', NumberFormatter::TYPE_INT64);
        $this->assertIsInt($parsedValue);

        // Bug #59597 was fixed on PHP 5.3.14 and 5.4.4
        // A 32 bit integer was being generated instead of a 64 bit integer
        if (\PHP_VERSION_ID < 50314 || (\PHP_VERSION_ID >= 50400 && \PHP_VERSION_ID < 50404)) {
            $this->assertEquals(-2147483648, $parsedValue, '->parse() TYPE_INT64 does not use true 64 bit integers, using only the 32 bit range (PHP < 5.3.14 and PHP < 5.4.4).');
        } else {
            $this->assertEquals(2147483648, $parsedValue, '->parse() TYPE_INT64 uses true 64 bit integers (PHP >= 5.3.14 and PHP >= 5.4.4).');
        }

        $parsedValue = $formatter->parse('-2,147,483,649', NumberFormatter::TYPE_INT64);
        $this->assertIsInt($parsedValue);

        // Bug #59597 was fixed on PHP 5.3.14 and 5.4.4
        // A 32 bit integer was being generated instead of a 64 bit integer
        if (\PHP_VERSION_ID < 50314 || (\PHP_VERSION_ID >= 50400 && \PHP_VERSION_ID < 50404)) {
            $this->assertEquals(2147483647, $parsedValue, '->parse() TYPE_INT64 does not use true 64 bit integers, using only the 32 bit range  (PHP < 5.3.14 and PHP < 5.4.4).');
        } else {
            $this->assertEquals(-2147483649, $parsedValue, '->parse() TYPE_INT64 uses true 64 bit integers (PHP >= 5.3.14 and PHP >= 5.4.4).');
        }
    }

    /**
     * @dataProvider parseTypeDoubleProvider
     */
    #[DataProvider('parseTypeDoubleProvider')]
    public function testParseTypeDouble($value, $expectedValue)
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $parsedValue = $formatter->parse($value, NumberFormatter::TYPE_DOUBLE);
        $this->assertEqualsWithDelta($expectedValue, $parsedValue, 0.001);
    }

    public static function parseTypeDoubleProvider()
    {
        return array(
            array('1', (float) 1),
            array('1.1', 1.1),
            array('9,223,372,036,854,775,808', 9223372036854775808),
            array('-9,223,372,036,854,775,809', -9223372036854775809),
        );
    }

    public function testParseTypeCurrency()
    {
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $this->assertTypeRejected($formatter, function () use ($formatter) {
            return $formatter->parse('1', NumberFormatter::TYPE_CURRENCY);
        });
    }

    /**
     * An invalid type is a ValueError in the Intl stub and in the intl
     * extension since PHP 8; before PHP 8 the extension warns and returns false.
     */
    private function assertTypeRejected($formatter, \Closure $call)
    {
        if (\PHP_VERSION_ID < 80000 && !$formatter instanceof \Symfony\Component\Intl\NumberFormatter\NumberFormatter) {
            $warning = null;
            set_error_handler(function ($type, $message) use (&$warning) {
                $warning = $message;

                return true;
            });
            try {
                $result = $call();
            } finally {
                restore_error_handler();
            }

            $this->assertFalse($result);
            $this->assertNotNull($warning, 'A warning is raised.');

            return;
        }

        $this->expectException(\ValueError::class);
        $call();
    }

    public function testParseWithNotNullPositionValue()
    {
        $position = 1;
        $formatter = static::getNumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->parse('123', NumberFormatter::TYPE_DOUBLE, $position);
        $this->assertEquals(3, $position);
    }

    /**
     * @param string $locale
     * @param null   $style
     * @param null   $pattern
     *
     * @return \NumberFormatter
     */
    abstract protected static function getNumberFormatter($locale = 'en', $style = null, $pattern = null);

    /**
     * @return string
     */
    abstract protected function getIntlErrorMessage();

    /**
     * @return int
     */
    abstract protected function getIntlErrorCode();

    /**
     * @param int $errorCode
     *
     * @return bool
     */
    abstract protected function isIntlFailure($errorCode);
}
