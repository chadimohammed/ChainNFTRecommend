<?php
/**
 * Tests for ChainNFTRecommend
 */

use PHPUnit\Framework\TestCase;
use Chainnftrecommend\Chainnftrecommend;

class ChainnftrecommendTest extends TestCase {
    private Chainnftrecommend $instance;

    protected function setUp(): void {
        $this->instance = new Chainnftrecommend(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnftrecommend::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
