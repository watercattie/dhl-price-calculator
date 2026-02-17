<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Between;
use Spatie\LaravelData\Data;

class RateRequestData extends Data
{
    public function __construct(
        #[Between(0.01, 31.5)]
        public float $weight,

        #[Between(1, 120)]
        public float $length,

        #[Between(1, 60)]
        public float $width,

        #[Between(1, 60)]
        public float $height,
    ) {}
}
