<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dat_san', function (Blueprint $t) {
            $t->dateTime('khieu_nai_luc')->nullable();
            $t->text('khieu_nai_ly_do')->nullable();
            $t->string('anh_khieu_nai', 255)->nullable();
            $t->dateTime('khieu_nai_xu_ly_luc')->nullable();
            $t->boolean('khieu_nai_dong_y')->nullable();
        });

        Schema::table('lich_su_uy_tin', function (Blueprint $t) {
            $t->enum('ly_do', ['vang_mat', 'di_du', 'khong_xac_nhan_ket_qua', 'chu_san_dieu_chinh', 'bung_keo', 'khong_tra_du', 'bao_chuyen_sai', 'khieu_nai_dung'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('dat_san', fn (Blueprint $t) => $t->dropColumn(['khieu_nai_luc', 'khieu_nai_ly_do', 'anh_khieu_nai', 'khieu_nai_xu_ly_luc', 'khieu_nai_dong_y']));
        Schema::table('lich_su_uy_tin', function (Blueprint $t) {
            $t->enum('ly_do', ['vang_mat', 'di_du', 'khong_xac_nhan_ket_qua', 'chu_san_dieu_chinh', 'bung_keo', 'khong_tra_du', 'bao_chuyen_sai'])->change();
        });
    }
};
