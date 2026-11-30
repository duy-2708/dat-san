<?php

namespace Tests\Feature\GiaiDoan14;

use App\Models\User;
use App\Support\EmailTamThoi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaiKhoanRacTest extends TestCase
{
    use RefreshDatabase;

    public function test_nhan_dien_email_tam_thoi(): void
    {
        $this->assertTrue(EmailTamThoi::coTheTam('abc@mailinator.com'));
        $this->assertFalse(EmailTamThoi::coTheTam('duy@gmail.com'));
    }

    public function test_don_tai_khoan_chua_xac_thuc_qua_han_giu_lai_nguoi_hop_le(): void
    {
        $quaHan = User::factory()->create(['vai_tro' => User::KHACH, 'email_verified_at' => null]);
        $moi = User::factory()->create(['vai_tro' => User::KHACH, 'email_verified_at' => null]);
        $daXacThuc = User::factory()->create(['vai_tro' => User::KHACH, 'email_verified_at' => now()]);
        DB::table('users')->whereIn('id', [$quaHan->id, $daXacThuc->id])->update(['created_at' => now()->subDays(3)]);

        $this->artisan('tai-khoan:don-chua-xac-thuc')->assertSuccessful();

        $this->assertNull(User::find($quaHan->id));
        $this->assertNotNull(User::find($moi->id));
        $this->assertNotNull(User::find($daXacThuc->id));
    }
}
