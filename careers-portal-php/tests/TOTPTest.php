<?php
use PHPUnit\Framework\TestCase;

final class TOTPTest extends TestCase
{
    public function testGenerateAndVerify()
    {
        require_once __DIR__ . '/../src/Security/TOTP.php';
        $secret = \App\Security\TOTP::generateSecret(16);
        $this->assertIsString($secret);
        $code = \App\Security\TOTP::getCode($secret);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);
        $this->assertTrue(\App\Security\TOTP::verifyCode($secret, $code));
    }
}
