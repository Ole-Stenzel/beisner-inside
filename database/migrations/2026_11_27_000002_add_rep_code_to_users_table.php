<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Vertreterkennung wie in LECTOR – Vertrieb sieht nur Kunden mit eigenem Kürzel (Spec 04)
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('rep_code', 16)->nullable()->after('role_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('rep_code');
        });
    }
};
