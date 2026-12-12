<?php

namespace App\Console\Commands;

use App\Services\SpesoClient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

/** Run on the live server to see whether it can use Speso, and which IP Speso sees. */
class CheckSpeso extends Command
{
    protected $signature = 'speso:check';

    protected $description = 'Check the Speso API key and show this server\'s public IP for whitelisting';

    public function handle(): int
    {
        $key = (string) config('services.speso.api_key');
        $this->line('API key:   ' . ($key ? substr($key, 0, 4) . '… (' . strlen($key) . ' chars)' : 'NOT SET'));
        $this->line('Base URL:  ' . config('services.speso.base_url'));

        try {
            $ip = trim(Http::timeout(6)->get('https://api.ipify.org')->body());
        } catch (Throwable) {
            $ip = 'unknown (could not reach api.ipify.org)';
        }
        $this->line('Public IP: ' . $ip);

        try {
            SpesoClient::make()->wallet();
            $this->info('Speso OK: this server can send payment prompts.');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Speso failed: ' . $e->getMessage());
            if (str_contains($e->getMessage(), 'not whitelisted')) {
                $this->warn("Add {$ip} to the API key's IP whitelist in the Speso dashboard, or use a key without IP restriction.");
            }

            return self::FAILURE;
        }
    }
}
