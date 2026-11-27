<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    protected $fillable = ['key', 'group', 'icon', 'app_icon', 'name', 'system', 'description', 'url', 'app_url', 'sort'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function isLinked(): bool
    {
        return filled($this->url) || filled($this->app_url);
    }

    /** Pfad zum einheitlichen App-Symbol, falls es ein eigenes Teilprojekt ist */
    public function appIconUrl(bool $symbolOnly = false): ?string
    {
        if (! $this->app_icon) {
            return null;
        }

        return asset('icons/beisner-'.$this->app_icon.($symbolOnly ? '-symbol' : '').'.svg');
    }

    public function groupName(): string
    {
        return config('beisner.groups.'.$this->group, $this->group);
    }
}
