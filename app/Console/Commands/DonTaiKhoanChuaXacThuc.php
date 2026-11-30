<?php

namespace App\Console\Commands;

use App\Models\DatSan;
use App\Models\User;
use Illuminate\Console\Command;

class DonTaiKhoanChuaXacThuc extends Command
{
    protected $signature = 'tai-khoan:don-chua-xac-thuc {--gio=48 : Số giờ kể từ khi đăng ký}';

    protected $description = 'Xoá tài khoản khách chưa xác thực email quá hạn và chưa từng đặt sân';

    public function handle(): int
    {
        $dongKhach = DatSan::whereNotNull('khach_id')->select('khach_id');

        $so = User::where('vai_tro', User::KHACH)
            ->whereNull('email_verified_at')
            ->where('created_at', '<', now()->subHours((int) $this->option('gio')))
            ->whereNotIn('id', $dongKhach)
            ->delete();

        $this->info("Đã xoá {$so} tài khoản chưa xác thực.");

        return self::SUCCESS;
    }
}
