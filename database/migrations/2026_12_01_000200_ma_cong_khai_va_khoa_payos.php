<?php

use App\Models\HoSoChuSan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('ma_cong_khai', 16)->nullable()->unique();
        });
        foreach (DB::table('users')->whereNull('ma_cong_khai')->pluck('id') as $id) {
            DB::table('users')->where('id', $id)->update(['ma_cong_khai' => Str::random(16)]);
        }

        $bang = (new HoSoChuSan)->getTable();
        foreach (['payos_client_id', 'payos_api_key', 'payos_checksum_key'] as $cot) {
            foreach (DB::table($bang)->whereNotNull($cot)->get(['id', $cot]) as $dong) {
                try {
                    Crypt::decryptString($dong->$cot);
                } catch (\Throwable) {
                    DB::table($bang)->where('id', $dong->id)->update([$cot => Crypt::encryptString($dong->$cot)]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('ma_cong_khai'));
    }
};
