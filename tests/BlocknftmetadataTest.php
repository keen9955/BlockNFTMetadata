<?php
/**
 * Tests for BlockNFTMetadata
 */

use PHPUnit\Framework\TestCase;
use Blocknftmetadata\Blocknftmetadata;

class BlocknftmetadataTest extends TestCase {
    private Blocknftmetadata $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftmetadata(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftmetadata::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
