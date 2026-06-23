<?php

declare(strict_types=1);

namespace App\Tests;

use App\Calculator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Calculator::class)]
final class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testAdd(): void
    {
        $this->assertSame(5.0, $this->calculator->add(2, 3));
    }

    public function testSubtract(): void
    {
        $this->assertSame(-1.0, $this->calculator->subtract(2, 3));
    }

    public function testMultiply(): void
    {
        $this->assertSame(6.0, $this->calculator->multiply(2, 3));
    }

    #[DataProvider('divisionProvider')]
    public function testDivide(float $a, float $b, float $expected): void
    {
        $this->assertSame($expected, $this->calculator->divide($a, $b));
    }

    public static function divisionProvider(): array
    {
        return [
            'einfache Division' => [6, 3, 2.0],
            'Kommazahl'         => [5, 2, 2.5],
            'negatives Ergebnis' => [-6, 3, -2.0],
        ];
    }

    public function testDivideByZeroThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Division durch Null ist nicht erlaubt.');

        $this->calculator->divide(1, 0);
    }
}
