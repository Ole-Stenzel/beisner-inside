<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['key', 'name', 'primary_group', 'full_access'];

    protected function casts(): array
    {
        return ['full_access' => 'boolean'];
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function allows(Module $module): bool
    {
        return $this->full_access || $this->modules->contains($module);
    }

    /** Bereiche in Menü-Reihenfolge, Hauptrubrik zuerst */
    public function orderedGroups(): array
    {
        $groups = config('beisner.groups');

        if ($this->primary_group && isset($groups[$this->primary_group])) {
            $groups = [$this->primary_group => $groups[$this->primary_group]] + $groups;
        }

        return $groups;
    }
}
