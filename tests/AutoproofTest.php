<?php
/**
 * Tests for AutoProof
 */

use PHPUnit\Framework\TestCase;
use Autoproof\Autoproof;

class AutoproofTest extends TestCase {
    private Autoproof $instance;

    protected function setUp(): void {
        $this->instance = new Autoproof(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Autoproof::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
