<?php

namespace LabComposer;

class MathApp
{
    public function sum(float $a, float $b): float
    {
        return $a + $b;
    }

    public function factorial(int $n): int
    {
        if ($n < 0) {
            throw new \InvalidArgumentException("Факторіал визначений лише для невід'ємних чисел.");
        }
        return $n <= 1 ? 1 : $n * $this->factorial($n - 1);
    }
}
