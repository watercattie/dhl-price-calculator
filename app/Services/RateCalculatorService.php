<?php

namespace App\Services;

class RateCalculatorService
{
    /**
     * @param  float  $weight  Weight in kg
     * @param  float  $length  Length in cm
     * @param  float  $width  Width in cm
     * @param  float  $height  Height in cm
     * @return array Available services sorted by price (cheapest first)
     */
    public function calculate(float $weight, float $length, float $width, float $height): array
    {
        $services = config('dhl_services.services');
        $maxGirth = config('dhl_services.max_girth');

        $sortedDimensions = [$length, $width, $height];
        rsort($sortedDimensions);
        [$length, $width, $height] = $sortedDimensions;

        $girth = $length + (2 * $width) + (2 * $height);

        $availableServices = [];

        foreach ($services as $service) {
            if ($this->fitsService($service, $weight, $length, $width, $height, $girth, $maxGirth)) {
                $availableServices[] = $this->formatService($service);
            }
        }

        usort($availableServices, fn ($a, $b) => $a['price'] <=> $b['price']);

        return $availableServices;
    }

    private function fitsService(
        array $service,
        float $weight,
        float $length,
        float $width,
        float $height,
        float $girth,
        float $maxGirth
    ): bool {
        return $weight <= $service['max_weight']
            && $length <= $service['max_length']
            && $width <= $service['max_width']
            && $height <= $service['max_height']
            && $girth <= $maxGirth;
    }

    private function formatService(array $service): array
    {
        return [
            'id' => $service['id'],
            'name' => $service['name'],
            'price' => $service['price'],
            'max_weight' => $service['max_weight'],
            'max_dimensions' => [
                'length' => $service['max_length'],
                'width' => $service['max_width'],
                'height' => $service['max_height'],
            ],
            'insured_value' => $service['insured_value'],
            'tracking' => $service['tracking'],
        ];
    }
}
