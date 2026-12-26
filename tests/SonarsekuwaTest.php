<?php
/**
 * Tests for SonarSekuwa
 */

use PHPUnit\Framework\TestCase;
use Sonarsekuwa\Sonarsekuwa;

class SonarsekuwaTest extends TestCase {
    private Sonarsekuwa $instance;

    protected function setUp(): void {
        $this->instance = new Sonarsekuwa(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Sonarsekuwa::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
