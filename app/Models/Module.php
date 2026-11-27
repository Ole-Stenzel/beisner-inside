<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    protected $fillable = ['key', 'group', 'icon', 'name', 'system', 'description', 'url', 'app_url', 'sort'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function isLinked(): bool
    {
        return filled($this->url) || filled($this->app_url);
    }

    public function groupName(): string
    {
        return config('beisner.groups.'.$this->group, $this->group);
    }
}
