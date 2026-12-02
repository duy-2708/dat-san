<?php

namespace Tests\Feature\GiaiDoan9;

use App\Models\DatSan;
use App\Models\User;
use App\Notifications\KhachBaoDaChuyen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\GiaiDoan3\CoSanDeDat;
use Tests\TestCase;

class ChongBungTest extends TestCase
{
    use CoSanDeDat;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dungSan();
    }

    public function test_bao_da_chuyen_mot_lan_giu_them_va_bao_email(): void
    {
        Notification::fake();
        Storage::fake('local');
        $nv = User::factory()->nhanVienCua($this->chu)->create();
        $khach = User::factory()->create();
        $this->datOnline($khach, $this->a, '17:00');
        $don = DatSan::firstOrFail();

        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen", ["bill" => UploadedFile::fake()->image("bill.jpg")])->assertSessionHasNoErrors();
        $don->refresh();
        $this->assertNotNull($don->bao_da_chuyen_luc);
        $this->assertTrue($don->giu_cho_den->between(now()->addMinutes(14), now()->addMinutes(16)));
        Storage::disk('local')->assertExists($don->anh_bill_chuyen);
        Notification::assertSentTo([$this->chu, $nv], KhachBaoDaChuyen::class);

        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen", ["bill" => UploadedFile::fake()->image("bill.jpg")])->assertSessionHasErrors('dat_san');
        $this->actingAs($this->chu)->get('/quan-ly/dat-san')->assertSee('Khách báo đã chuyển');
    }

    public function test_khong_co_bill_thi_khong_bao_chuyen(): void
    {
        Storage::fake('local');
        $khach = User::factory()->create();
        $this->datOnline($khach, $this->a, '17:00');
        $don = DatSan::firstOrFail();
        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen")->assertSessionHasErrors('bill');
        $this->assertNull($don->fresh()->bao_da_chuyen_luc);
    }

    public function test_khong_thay_tien_huy_don_tru_uy_tin_hai_lan_thi_cam(): void
    {
        Storage::fake('local');
        $khach = User::factory()->create();
        foreach (['17:00', '19:00'] as $i => $gio) {
            $this->datOnline($khach, $this->a, $gio);
            $don = DatSan::latest('id')->firstOrFail();
            $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen", ["bill" => UploadedFile::fake()->image("bill.jpg")]);
            $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$don->ma_don}/khong-thay-tien")->assertSessionHasNoErrors();
            $this->assertSame('da_huy', $don->fresh()->trang_thai);
        }
        $khach->refresh();
        $this->assertSame(90, $khach->diem_uy_tin);
        $this->assertTrue($khach->cam_dat_den->isFuture());
        $this->datOnline($khach, $this->a, '20:00')->assertSessionHasErrors('dat_san');
    }

    public function test_khong_thanh_toan_du_lan_1_cam_30_ngay_lan_2_khoa(): void
    {
        $khach = User::factory()->create();
        $nv = User::factory()->nhanVienCua($this->chu)->create();
        foreach (['09:00', '10:00'] as $gio) {
            $this->datOnline($khach, $this->a, $gio);
            $d = DatSan::latest('id')->firstOrFail();
            $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$d->ma_don}/xac-nhan-coc");
        }
        [$d1, $d2] = DatSan::orderBy('id')->get()->all();
        $this->travelTo(now()->setTime(11, 30));

        $this->actingAs($nv)->patch("/quan-ly/dat-san/{$d1->ma_don}/khong-tra-du")->assertForbidden();
        $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$d1->ma_don}/khong-tra-du")->assertSessionHasNoErrors();
        $khach->refresh();
        $this->assertSame(80, $khach->diem_uy_tin);
        $this->assertTrue($khach->cam_dat_den->between(now()->addDays(29), now()->addDays(31)));
        $this->assertSame('hoat_dong', $khach->trang_thai);

        $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$d2->ma_don}/khong-tra-du")->assertSessionHasNoErrors();
        $this->assertSame('bi_khoa', $khach->fresh()->trang_thai);

        // Email / SĐT cũ không đăng ký lại được
        \Illuminate\Support\Facades\Auth::logout();
        $this->post('/register', ['name' => 'X', 'email' => $khach->email, 'so_dien_thoai' => '0988777666',
            'password' => 'matkhau123', 'password_confirmation' => 'matkhau123'])->assertSessionHasErrors('email');
    }

    public function test_san_payos_khong_cho_bao_chuyen_thu_cong(): void
    {
        Storage::fake('local');
        $khach = User::factory()->create();
        $this->datOnline($khach, $this->a, '17:00');
        $don = DatSan::firstOrFail();
        $this->chu->hoSoChuSan->forceFill(['phuong_thuc_tt' => 'payos', 'payos_client_id' => 'cid', 'payos_api_key' => 'k', 'payos_checksum_key' => 'c'])->save();

        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen", ["bill" => UploadedFile::fake()->image("bill.jpg")])->assertSessionHasErrors('dat_san');
        $this->assertNull($don->fresh()->bao_da_chuyen_luc);
    }

    public function test_khieu_nai_hoan_uy_tin_khi_chu_san_chap_nhan(): void
    {
        Storage::fake('local');
        $khach = User::factory()->create();
        $this->datOnline($khach, $this->a, '17:00');
        $don = DatSan::firstOrFail();
        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/da-chuyen", ["bill" => UploadedFile::fake()->image("bill.jpg")])->assertSessionHasNoErrors();
        $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$don->ma_don}/khong-thay-tien")->assertSessionHasNoErrors();
        $diem = $khach->fresh()->diem_uy_tin;

        $this->actingAs($khach)->post("/dat-san/{$don->ma_don}/khieu-nai", ['ly_do' => 'Đã chuyển, có sao kê', 'bill' => UploadedFile::fake()->image('kn.jpg')])->assertSessionHasNoErrors()->assertSessionHas('thanh_cong');
        $this->actingAs($this->chu)->patch("/quan-ly/dat-san/{$don->ma_don}/khieu-nai", ['dong_y' => 1])->assertSessionHasNoErrors()->assertSessionHas('thanh_cong');

        $this->assertSame($diem + \App\Services\DatSanService::PHAT_BAO_SAI, $khach->fresh()->diem_uy_tin);
        Storage::disk('local')->assertExists($don->fresh()->anh_khieu_nai);
    }

    public function test_nguoi_khac_khong_xem_duoc_form_khieu_nai(): void
    {
        $khach = User::factory()->create();
        $this->datOnline($khach, $this->a, '17:00');
        $don = DatSan::firstOrFail();
        $this->actingAs(User::factory()->create())->get("/dat-san/{$don->ma_don}/khieu-nai")->assertNotFound();
    }
}
