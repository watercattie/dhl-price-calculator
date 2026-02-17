<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RateCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function __construct(
        private RateCalculatorService $rateCalculator
    ) {}

    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'weight' => 'required|numeric|min:0.01|max:31.5',
            'length' => 'required|numeric|min:1|max:120',
            'width' => 'required|numeric|min:1|max:60',
            'height' => 'required|numeric|min:1|max:60',
        ]);

        $services = $this->rateCalculator->calculate(
            $validated['weight'],
            $validated['length'],
            $validated['width'],
            $validated['height']
        );

        return response()->json([
            'input' => $validated,
            'services' => $services,
        ]);
    }
}
