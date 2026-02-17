<?php

namespace App\Contracts;

interface RateCalculatorInterface
{
    /**
     * Calculate available shipping rates for given package dimensions.
     *
     * @param  float  $weight  Weight in kg
     * @param  float  $length  Length in cm
     * @param  float  $width  Width in cm
     * @param  float  $height  Height in cm
     * @return array Available services sorted by price (cheapest first)
     */
    public function calculate(float $weight, float $length, float $width, float $height): array;
}
