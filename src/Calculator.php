<?php

declare(strict_types=1);

namespace App;

/**
 * Kleines Beispiel-Subjekt, damit die Code-Coverage etwas zu messen hat.
 */
final class Calculator
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b === 0.0) {
            throw new \InvalidArgumentException('Division durch Null ist nicht erlaubt.');
        }

        return $a / $b;
    }
}
