<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\PaymentService;

class PaymentServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function test_payment_service_returns_status()
    {
        $service = new PaymentService();

        $result = $service->process();

        $this->assertContains(
            $result,
            ['success','failed']
        );
    }
}
