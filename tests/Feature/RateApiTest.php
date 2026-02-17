<?php

namespace Tests\Feature;

use Tests\TestCase;

class RateApiTest extends TestCase
{
    public function test_calculate_rates_returns_services(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 1.5,
            'length' => 40,
            'width' => 25,
            'height' => 15,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'input' => ['weight', 'length', 'width', 'height'],
                'services' => [
                    '*' => [
                        'id',
                        'name',
                        'price',
                        'max_weight',
                        'max_dimensions' => ['length', 'width', 'height'],
                        'insured_value',
                        'tracking',
                    ],
                ],
            ]);
    }

    public function test_validation_requires_all_fields(): void
    {
        $response = $this->postJson('/api/rates', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['weight', 'length', 'width', 'height']);
    }

    public function test_validation_rejects_negative_weight(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => -1,
            'length' => 30,
            'width' => 20,
            'height' => 10,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['weight']);
    }

    public function test_validation_rejects_weight_over_max(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 50,
            'length' => 30,
            'width' => 20,
            'height' => 10,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['weight']);
    }

    public function test_validation_rejects_non_numeric_values(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 'heavy',
            'length' => 30,
            'width' => 20,
            'height' => 10,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['weight']);
    }

    public function test_returns_empty_services_for_oversized_package(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 5,
            'length' => 150,
            'width' => 60,
            'height' => 60,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['length']);
    }

    public function test_input_is_echoed_in_response(): void
    {
        $input = [
            'weight' => 2.5,
            'length' => 50,
            'width' => 30,
            'height' => 20,
        ];

        $response = $this->postJson('/api/rates', $input);

        $response->assertStatus(200)
            ->assertJsonFragment(['input' => $input]);
    }

    public function test_services_sorted_by_price_cheapest_first(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 1,
            'length' => 30,
            'width' => 20,
            'height' => 8,
        ]);

        $response->assertStatus(200);

        $services = $response->json('services');
        $prices = array_column($services, 'price');
        $sortedPrices = $prices;
        sort($sortedPrices);

        $this->assertEquals($sortedPrices, $prices);
    }

    public function test_small_package_includes_paeckchen_s(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 0.5,
            'length' => 30,
            'width' => 20,
            'height' => 8,
        ]);

        $response->assertStatus(200);

        $serviceIds = array_column($response->json('services'), 'id');
        $this->assertContains('paeckchen_s', $serviceIds);
    }

    public function test_large_package_excludes_paeckchen(): void
    {
        $response = $this->postJson('/api/rates', [
            'weight' => 5,
            'length' => 80,
            'width' => 40,
            'height' => 30,
        ]);

        $response->assertStatus(200);

        $serviceIds = array_column($response->json('services'), 'id');
        $this->assertNotContains('paeckchen_s', $serviceIds);
        $this->assertNotContains('paeckchen_m', $serviceIds);
    }
}
