<?php

use Illuminate\Support\Facades\Schedule;

// Alte Protokolleinträge nach 2 Jahren löschen (Datenschutz: Speicherbegrenzung)
Schedule::command('model:prune', ['--model' => [App\Models\AuditLog::class]])->daily();
