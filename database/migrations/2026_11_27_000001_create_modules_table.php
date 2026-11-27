<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Werkzeuge, die im Dashboard als Kachel erscheinen
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // kurzer Name für die Adresse, z. B. "lector"
            $table->string('group');                  // Bereich, siehe config/beisner.php
            $table->string('icon')->default('box');
            $table->string('name');
            $table->string('system')->nullable();     // dahinterliegendes System
            $table->string('description')->nullable();
            $table->string('url')->nullable();        // Web-Link
            $table->string('app_url')->nullable();    // Desktop-App, z. B. ms-outlook://
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Welche Rolle welches Werkzeug nutzen darf
        Schema::create('module_role', function (Blueprint $table) {
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['module_id', 'role_id']);
        });

        // Protokoll: wer hat wann was geändert
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject')->nullable();
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('module_role');
        Schema::dropIfExists('modules');
    }
};
