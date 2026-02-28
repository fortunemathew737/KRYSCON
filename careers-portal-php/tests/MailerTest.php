<?php
use PHPUnit\Framework\TestCase;

final class MailerTest extends TestCase
{
    public function testMailerFallback()
    {
        require_once __DIR__ . '/../src/Services/Mailer.php';
        $res = \App\Services\Mailer::send(['test@example.com'], 'Test subject', '<p>Test body</p>');
        $this->assertTrue($res);
    }
}
