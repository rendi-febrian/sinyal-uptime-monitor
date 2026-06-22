<?php

namespace App\Console\Commands;

use App\Models\Monitor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Benchmark;

class MonitorCheck extends Command
{
    protected $signature = 'monitor:check';
    protected $description = 'Check all monitors uptime';

    public function handle()
    {
        $monitors = Monitor::all();

        if ($monitors->isEmpty()) {
            $this->info('No monitors found.');
            return;
        }

        foreach ($monitors as $monitor) {
            $this->info("Checking: {$monitor->name} ({$monitor->url})");

            $startTime = microtime(true);
            
            try {
                $response = Http::timeout(10)->get($monitor->url);
                $duration = (int) ((microtime(true) - $startTime) * 1000);

                $status = $response->successful() ? 'up' : 'down';
                $statusCode = $response->status();
                $errorMessage = $response->successful() ? null : "HTTP Status: {$statusCode}";

            } catch (\Exception $e) {
                $duration = (int) ((microtime(true) - $startTime) * 1000);
                $status = 'down';
                $statusCode = null;
                $errorMessage = $e->getMessage();
            }

            // Update Monitor
            $monitor->update([
                'status' => $status,
                'last_checked_at' => now(),
                'response_time_ms' => $duration,
            ]);

            // Create Log
            $monitor->checkLogs()->create([
                'status' => $status,
                'response_time_ms' => $duration,
                'status_code' => $statusCode,
                'error_message' => $errorMessage,
            ]);

            $this->line($status === 'up' ? "  <info>UP</info> ({$duration}ms)" : "  <error>DOWN</error> ({$errorMessage})");
        }

        $this->info('Monitor check completed!');
    }
}
