<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Einheitliches App-Symbol für eigene Teilprojekte (public/icons/beisner-<name>.svg)
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('app_icon', 40)->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn('app_icon');
        });
    }
};
