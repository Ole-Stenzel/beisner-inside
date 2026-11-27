<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rollen, z. B. Geschäftsführung, Vertrieb, Produktion
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('primary_group')->nullable();   // Hauptrubrik im Menü
            $table->boolean('full_access')->default(false); // Administration sieht alles
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('entra_oid')->nullable()->unique(); // Kennung aus Microsoft Entra ID
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
            $table->json('dashboard_layout')->nullable();      // Favoriten und Bausteine
            $table->boolean('active')->default(true);
            $table->string('password')->nullable();            // bleibt leer: Anmeldung über Microsoft
            $table->rememberToken();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
