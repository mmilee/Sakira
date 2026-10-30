<?php

namespace Tests\Unit;

use App\Http\Controllers\TargetKinerjaController;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use RuntimeException;

class PeriodicChartDiagnosticTest extends TestCase
{
    public function test_certificate_failure_is_identified_without_exposing_request_details(): void
    {
        $method = new ReflectionMethod(TargetKinerjaController::class, 'periodicFailureDiagnostic');
        $result = $method->invoke(new TargetKinerjaController(), new RuntimeException('cURL error 60: certificate failure for https://secret.invalid/token'), 'CONNECTION');

        $this->assertSame('TLS_CERTIFICATE', $result['code']);
        $this->assertStringNotContainsString('secret.invalid', $result['message']);
        $this->assertStringNotContainsString('token', $result['message']);
    }

    public function test_redirect_does_not_claim_data_was_read_successfully(): void
    {
        $method = new ReflectionMethod(TargetKinerjaController::class, 'periodicFailureDiagnostic');
        $result = $method->invoke(new TargetKinerjaController(), new RuntimeException('raw response'), 'HTTP_302');

        $this->assertSame('HTTP_302', $result['code']);
        $this->assertStringContainsString('mengalihkan', $result['message']);
        $this->assertStringNotContainsString('raw response', $result['message']);
    }

    public function test_bad_table_is_distinguished_from_network_failure(): void
    {
        $method = new ReflectionMethod(TargetKinerjaController::class, 'periodicFailureDiagnostic');
        $result = $method->invoke(new TargetKinerjaController(), new RuntimeException('private data'), 'STRUCTURE');

        $this->assertSame('STRUCTURE', $result['code']);
        $this->assertStringContainsString('J2:L9', $result['message']);
        $this->assertStringNotContainsString('private data', $result['message']);
    }
}
