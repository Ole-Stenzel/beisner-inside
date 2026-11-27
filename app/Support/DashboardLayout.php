<?php

namespace App\Support;

use App\Models\User;

/**
 * Persönliches Dashboard: welche Bausteine sichtbar sind, in welcher
 * Reihenfolge, und welche Werkzeuge als Favorit markiert sind.
 * Gespeichert je Benutzer in users.dashboard_layout.
 */
class DashboardLayout
{
    public static function for(User $user): array
    {
        $layout = $user->dashboard_layout ?? [];
        $widgets = array_keys(config('beisner.widgets'));

        $saved = collect($layout['widgets'] ?? [])
            ->filter(fn ($w) => in_array($w['id'] ?? null, $widgets, true))
            ->values();

        foreach ($widgets as $id) {
            if (! $saved->contains('id', $id)) {
                $saved->push(['id' => $id, 'on' => true]);
            }
        }

        // Nur Favoriten, die die Rolle (noch) nutzen darf
        $allowed = $user->allowedModules()->pluck('key')->all();
        $fav = array_values(array_filter($layout['fav'] ?? [], fn ($k) => in_array($k, $allowed, true)));

        return ['widgets' => $saved->all(), 'fav' => $fav];
    }

    public static function save(User $user, array $layout): void
    {
        $user->forceFill(['dashboard_layout' => $layout])->save();
    }

    public static function move(array $items, int $index, int $direction): array
    {
        $target = $index + $direction;

        if (isset($items[$index], $items[$target])) {
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
        }

        return array_values($items);
    }
}
