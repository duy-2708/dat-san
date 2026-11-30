<?php

namespace Tests\Feature\GiaiDoan10;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BaoMatMoiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ho_so_cau_thu_khong_mo_bang_id_so(): void
    {
        $khach = User::factory()->create();
        $this->get('/cau-thu/'.$khach->id)->assertNotFound();
        $this->get('/cau-thu/'.$khach->ma_cong_khai)->assertOk();
    }

    public function test_don_log_webhook_cu(): void
    {
        DB::table('webhook_log')->insert([
            ['cong' => 'payos', 'khoa_su_kien' => 'cu', 'chu_ky_hop_le' => true, 'ket_qua' => 'ok', 'payload' => '{}', 'created_at' => now()->subDays(100)],
            ['cong' => 'payos', 'khoa_su_kien' => 'moi', 'chu_ky_hop_le' => true, 'ket_qua' => 'ok', 'payload' => '{}', 'created_at' => now()->subDays(5)],
        ]);
        $this->artisan('webhook:don-log')->assertSuccessful();
        $this->assertSame(1, DB::table('webhook_log')->count());
    }
}
