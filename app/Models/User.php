<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'entra_oid', 'role_id', 'rep_code', 'active', 'dashboard_layout', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'dashboard_layout' => 'array',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->role?->full_access;
    }

    public function canUseModule(Module $module): bool
    {
        return $this->active && $this->role !== null && $this->role->allows($module);
    }

    /** Alle freigegebenen Werkzeuge, sortiert nach Hauptrubrik der Rolle */
    public function allowedModules(): Collection
    {
        if (! $this->role || ! $this->active) {
            return new Collection;
        }

        $modules = $this->role->full_access
            ? Module::orderBy('sort')->get()
            : $this->role->modules()->orderBy('sort')->get();

        $order = array_keys($this->role->orderedGroups());

        return $modules->sortBy(fn (Module $m) => [array_search($m->group, $order, true), $m->sort])->values();
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->name))[0];
    }
}
