<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_perusahaan', function (Blueprint $table) {
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->text('bidang_usaha')->nullable();
            $table->text('keunggulan')->nullable();
            $table->text('komitmen')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profil_perusahaan', function (Blueprint $table) {
            $table->dropColumn([
                'visi',
                'misi',
                'bidang_usaha',
                'keunggulan',
                'komitmen',
            ]);
        });
    }
};
