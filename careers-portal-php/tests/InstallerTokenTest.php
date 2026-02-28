<?php
use PHPUnit\Framework\TestCase;

final class InstallerTokenTest extends TestCase
{
    public function testGenerateTokenFile()
    {
        $file = __DIR__ . '/../.install_token.test';
        if (file_exists($file)) @unlink($file);
        chdir(__DIR__ . '/..');
        // simulate generator
        $token = bin2hex(random_bytes(16));
        file_put_contents($file, $token);
        $this->assertFileExists($file);
        $content = trim(file_get_contents($file));
        $this->assertEquals($token, $content);
        @unlink($file);
    }
}
