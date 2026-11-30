<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DonWebhookLog extends Command
{
    protected $signature = 'webhook:don-log {--ngay=90 : Xoá log cũ hơn số ngày này}';

    protected $description = 'Dọn bảng webhook_log cũ';

    public function handle(): int
    {
        $so = DB::table('webhook_log')->where('created_at', '<', now()->subDays((int) $this->option('ngay')))->delete();
        $this->info("Đã xoá {$so} dòng webhook_log cũ.");

        return self::SUCCESS;
    }
}
