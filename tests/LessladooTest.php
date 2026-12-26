<?php
/**
 * Tests for LessLadoo
 */

use PHPUnit\Framework\TestCase;
use Lessladoo\Lessladoo;

class LessladooTest extends TestCase {
    private Lessladoo $instance;

    protected function setUp(): void {
        $this->instance = new Lessladoo(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Lessladoo::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
