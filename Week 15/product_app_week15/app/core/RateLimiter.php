<?php
namespace App\Core;

/**
 * File-based login limiter: 5 failed attempts per IP within 15 minutes.
 * Data: storage/ratelimit/{sha256(ip)}.json
 *       {"attempts": [timestamps], "locked_until": timestamp}
 * The IP is hashed because IPv6 addresses contain ":" which Windows file names forbid.
 */
class RateLimiter
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW = 900;   // seconds

    private string $dir;
    private string $file;

    public function __construct(string $ip)
    {
        $this->dir = dirname(__DIR__, 2) . '/storage/ratelimit';
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0755, true);
        }
        $this->file = $this->dir . '/' . hash('sha256', $ip) . '.json';
    }

    /**
     * Counts an attempt BEFORE the password is checked, under an exclusive lock,
     * so parallel requests cannot slip past the limit.
     * A successful login then calls clear().
     *
     * @return bool false if this IP is locked out
     */
    public function attempt(): bool
    {
        $this->purgeOldFiles();

        $handle = fopen($this->file, 'c+');
        if ($handle === false || !flock($handle, LOCK_EX)) {
            throw new \RuntimeException('Rate limit storage is not writable.');   // fail closed
        }

        $now  = time();
        $data = $this->decode((string) stream_get_contents($handle));
        $allowed = $data['locked_until'] <= $now;

        if ($allowed) {
            // Keep only attempts inside the window
            $data['attempts'] = array_values(array_filter(
                $data['attempts'],
                fn ($time) => $time > $now - self::WINDOW
            ));
            $data['attempts'][] = $now;
            $data['locked_until'] = count($data['attempts']) >= self::MAX_ATTEMPTS ? $now + self::WINDOW : 0;

            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, json_encode($data));
            fflush($handle);
        }

        flock($handle, LOCK_UN);
        fclose($handle);
        return $allowed;
    }

    public function isLocked(): bool
    {
        return $this->secondsRemaining() > 0;
    }

    public function secondsRemaining(): int
    {
        if (!is_file($this->file)) {
            return 0;
        }
        $data = $this->decode((string) file_get_contents($this->file));
        return max(0, $data['locked_until'] - time());
    }

    public function lockoutMessage(): string
    {
        $minutes = max(1, (int) ceil($this->secondsRemaining() / 60));
        return "Too many login attempts. Please try again in {$minutes} " . ($minutes === 1 ? 'minute.' : 'minutes.');
    }

    public function clear(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    private function decode(string $json): array
    {
        $data = json_decode($json, true);
        return [
            'attempts'     => is_array($data['attempts'] ?? null) ? $data['attempts'] : [],
            'locked_until' => (int) ($data['locked_until'] ?? 0),
        ];
    }

    /** Deletes expired files so the folder does not grow forever. */
    private function purgeOldFiles(): void
    {
        foreach (glob($this->dir . '/*.json') ?: [] as $file) {
            if ($file !== $this->file && filemtime($file) < time() - self::WINDOW) {
                @unlink($file);
            }
        }
    }
}
