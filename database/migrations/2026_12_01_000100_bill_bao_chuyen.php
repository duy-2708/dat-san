<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dat_san', function (Blueprint $t) {
            $t->string('anh_bill_chuyen', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dat_san', fn (Blueprint $t) => $t->dropColumn('anh_bill_chuyen'));
    }
};
