<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LoggerService
{
    protected string $logDir;

    protected array $channels = [
        'app'      => 'app.log',
        'security' => 'security.log',
        'database' => 'database.log',
        'api'      => 'api.log',
    ];

    public function __construct()
    {
        $this->logDir = storage_path('logs');
        if (!is_dir($this->logDir)) {
            mkdir($this->logDir, 0755, true);
        }
    }

    public function emergency(string $message, array $context = []): void { $this->log('EMERGENCY', $message, $context); }
    public function alert(string $message, array $context = []): void     { $this->log('ALERT', $message, $context); }
    public function critical(string $message, array $context = []): void  { $this->log('CRITICAL', $message, $context); }
    public function error(string $message, array $context = []): void     { $this->log('ERROR', $message, $context); }
    public function warning(string $message, array $context = []): void   { $this->log('WARNING', $message, $context); }
    public function notice(string $message, array $context = []): void    { $this->log('NOTICE', $message, $context); }
    public function info(string $message, array $context = []): void      { $this->log('INFO', $message, $context); }
    public function debug(string $message, array $context = []): void     { $this->log('DEBUG', $message, $context); }

    public function security(string $message, array $context = []): void
    {
        $this->write('security', 'SECURITY', $message, $context);
    }

    public function database(string $message, array $context = []): void
    {
        $this->write('database', 'DB', $message, $context);
    }

    protected function log(string $level, string $message, array $context = []): void
    {
        $channel = $context['channel'] ?? 'app';
        unset($context['channel']);
        $this->write($channel, $level, $message, $context);
    }

    protected function write(string $channel, string $level, string $message, array $context = []): void
    {
        $filename = $this->channels[$channel] ?? 'app.log';
        $filepath = $this->logDir . DIRECTORY_SEPARATOR . $filename;

        $entry = [
            'timestamp' => now()->format('Y-m-d H:i:s.v'),
            'level'     => $level,
            'message'   => $message,
            'url'       => Request::fullUrl(),
            'method'    => Request::method(),
            'user_id'   => Auth::id(),
            'ip'        => Request::ip(),
            'user_agent'=> Request::userAgent(),
        ];

        if ($context) {
            $entry['context'] = $this->sanitize($context);
        }

        $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";

        @file_put_contents($filepath, $line, FILE_APPEND | LOCK_EX);
    }

    protected function sanitize(array $data): array
    {
        $hidden = ['password', 'password_confirmation', 'token', 'secret', 'credit_card', 'api_key'];
        foreach ($data as $key => &$value) {
            if (in_array($key, $hidden, true)) {
                $value = '***';
            } elseif (is_array($value)) {
                $value = $this->sanitize($value);
            }
        }
        return $data;
    }

    public function getLogPath(string $channel = 'app'): string
    {
        return $this->logDir . DIRECTORY_SEPARATOR . ($this->channels[$channel] ?? 'app.log');
    }

    public function clean(int $maxAgeDays = 30): void
    {
        $cutoff = now()->subDays($maxAgeDays)->timestamp;
        foreach ($this->channels as $file) {
            $path = $this->logDir . DIRECTORY_SEPARATOR . $file;
            if (is_file($path) && filemtime($path) < $cutoff) {
                $rotated = $path . '.' . now()->format('Ymd') . '.gz';
                $gz = gzopen($rotated, 'w9');
                if ($gz) {
                    gzwrite($gz, file_get_contents($path));
                    gzclose($gz);
                    file_put_contents($path, '');
                }
            }
        }
    }
}
