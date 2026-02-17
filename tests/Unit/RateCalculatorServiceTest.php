<?php

namespace Tests\Unit;

use App\Services\RateCalculatorService;
use Tests\TestCase;

class RateCalculatorServiceTest extends TestCase
{
    private RateCalculatorService $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new RateCalculatorService;
    }

    public function test_small_package_fits_all_services(): void
    {
        $services = $this->calculator->calculate(0.5, 20, 15, 5);

        $this->assertCount(6, $services);
        $this->assertEquals('paeckchen_s', $services[0]['id']);
        $this->assertEquals(4.19, $services[0]['price']);
    }

    public function test_package_too_large_for_paeckchen_s(): void
    {
        $services = $this->calculator->calculate(1, 40, 25, 12);

        $serviceIds = array_column($services, 'id');
        $this->assertNotContains('paeckchen_s', $serviceIds);
        $this->assertContains('paeckchen_m', $serviceIds);
    }

    public function test_heavy_package_excludes_light_services(): void
    {
        $services = $this->calculator->calculate(8, 50, 30, 20);

        $serviceIds = array_column($services, 'id');
        $this->assertNotContains('paeckchen_s', $serviceIds);
        $this->assertNotContains('paeckchen_m', $serviceIds);
        $this->assertNotContains('paket_2kg', $serviceIds);
        $this->assertNotContains('paket_5kg', $serviceIds);
        $this->assertContains('paket_10kg', $serviceIds);
        $this->assertContains('paket_31kg', $serviceIds);
    }

    public function test_max_weight_package(): void
    {
        $services = $this->calculator->calculate(31.5, 60, 40, 30);

        $this->assertCount(1, $services);
        $this->assertEquals('paket_31kg', $services[0]['id']);
    }

    public function test_overweight_package_returns_empty(): void
    {
        $services = $this->calculator->calculate(35, 60, 40, 30);

        $this->assertEmpty($services);
    }

    public function test_oversized_package_returns_empty(): void
    {
        $services = $this->calculator->calculate(5, 150, 60, 60);

        $this->assertEmpty($services);
    }

    public function test_dimensions_are_normalized(): void
    {
        $result1 = $this->calculator->calculate(1, 40, 25, 15);
        $result2 = $this->calculator->calculate(1, 15, 40, 25);
        $result3 = $this->calculator->calculate(1, 25, 15, 40);

        $this->assertEquals($result1, $result2);
        $this->assertEquals($result2, $result3);
    }

    public function test_services_sorted_by_price(): void
    {
        $services = $this->calculator->calculate(1, 30, 20, 10);

        $prices = array_column($services, 'price');
        $sortedPrices = $prices;
        sort($sortedPrices);

        $this->assertEquals($sortedPrices, $prices);
    }

    public function test_girth_limit_exceeded(): void
    {
        $servicesAtLimit = $this->calculator->calculate(5, 100, 50, 50);
        $this->assertNotEmpty($servicesAtLimit);

        $servicesOverLimit = $this->calculator->calculate(5, 100, 60, 50);
        $this->assertEmpty($servicesOverLimit);
    }

    public function test_response_structure(): void
    {
        $services = $this->calculator->calculate(1, 30, 20, 10);

        $this->assertNotEmpty($services);
        $service = $services[0];

        $this->assertArrayHasKey('id', $service);
        $this->assertArrayHasKey('name', $service);
        $this->assertArrayHasKey('price', $service);
        $this->assertArrayHasKey('max_weight', $service);
        $this->assertArrayHasKey('max_dimensions', $service);
        $this->assertArrayHasKey('insured_value', $service);
        $this->assertArrayHasKey('tracking', $service);

        $this->assertArrayHasKey('length', $service['max_dimensions']);
        $this->assertArrayHasKey('width', $service['max_dimensions']);
        $this->assertArrayHasKey('height', $service['max_dimensions']);
    }
}
