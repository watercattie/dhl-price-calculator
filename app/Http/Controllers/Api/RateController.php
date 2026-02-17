<?php

namespace App\Http\Controllers\Api;

use App\Contracts\RateCalculatorInterface;
use App\Data\RateRequestData;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'DHL Rate Calculator API',
    description: 'Calculate shipping rates for DHL domestic services in Germany'
)]
#[OA\Server(url: '/api', description: 'API Server')]
class RateController extends Controller
{
    public function __construct(
        private RateCalculatorInterface $rateCalculator
    ) {}

    #[OA\Post(
        path: '/v1/rates',
        summary: 'Calculate available shipping rates',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['weight', 'length', 'width', 'height'],
                properties: [
                    new OA\Property(property: 'weight', type: 'number', example: 2.5, description: 'Weight in kg (0.01-31.5)'),
                    new OA\Property(property: 'length', type: 'number', example: 40, description: 'Length in cm (1-120)'),
                    new OA\Property(property: 'width', type: 'number', example: 30, description: 'Width in cm (1-60)'),
                    new OA\Property(property: 'height', type: 'number', example: 20, description: 'Height in cm (1-60)'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful rate calculation',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'input', type: 'object'),
                        new OA\Property(property: 'services', type: 'array', items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'name', type: 'string', example: 'DHL Paket 5 kg'),
                                new OA\Property(property: 'price', type: 'number', example: 6.99),
                                new OA\Property(property: 'max_weight', type: 'number', example: 5),
                                new OA\Property(property: 'max_dimensions', type: 'object'),
                                new OA\Property(property: 'tracking', type: 'boolean', example: true),
                                new OA\Property(property: 'insured_value', type: 'integer', example: 500),
                            ]
                        )),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function calculate(RateRequestData $request): JsonResponse
    {
        $services = $this->rateCalculator->calculate(
            $request->weight,
            $request->length,
            $request->width,
            $request->height
        );

        return response()->json([
            'input' => $request->toArray(),
            'services' => $services,
        ]);
    }
}
