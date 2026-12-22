<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('chat:ping', function () {
    try {
        $result = Illuminate\Support\Facades\DB::connection('mysql_chat')->select('SELECT 1 as ping');
        $this->info('Chat DB ping successful: ' . now()->toDateTimeString());
        return 0;
    } catch (\Throwable $e) {
        $this->error('Chat DB ping failed: ' . $e->getMessage());
        return 1;
    }
})->purpose('Ping the Aiven Chat Database to keep it active and prevent power off');


Artisan::command('chat:prune-old', function () {
    if (!\App\Models\ChatSetting::autoDeleteEnabled()) {
        $this->info('Auto-delete is off; nothing pruned.');
        return 0;
    }
    $count = \App\Models\ChatMessage::pruneOlderThan24Hours();
    $this->info("Pruned {$count} message(s) older than 24 hours.");
    return 0;
})->purpose('Delete Work Notes messages older than 24 hours');

Schedule::command('chat:prune-old')->hourly();
