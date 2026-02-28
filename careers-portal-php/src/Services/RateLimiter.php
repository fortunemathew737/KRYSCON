<?php
namespace App\Services;

class RateLimiter
{
    private string $dir;

    public function __construct()
    {
        $this->dir = __DIR__ . '/../../storage/rate';
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0750, true);
        }
    }

    public function allow(string $key, int $limit = 6, int $windowSeconds = 3600): bool
    {
        $file = $this->dir . '/' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $key) . '.log';
        $now = time();
        $entries = [];
        if (file_exists($file)) {
            $contents = file_get_contents($file);
            $entries = array_filter(explode("\n", $contents));
            $entries = array_map('intval', $entries);
            $entries = array_filter($entries, function ($t) use ($now, $windowSeconds) {
                return ($now - $t) <= $windowSeconds;
            });
        }

        if (count($entries) >= $limit) {
            return false;
        }

        $entries[] = $now;
        file_put_contents($file, implode("\n", $entries) . "\n", LOCK_EX);
        return true;
    }
}
