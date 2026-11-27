<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Support\DashboardLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LayoutController extends Controller
{
    public function toggleFavorite(Request $request, Module $module): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canUseModule($module), 403);

        $layout = DashboardLayout::for($user);
        $isFav = in_array($module->key, $layout['fav'], true);
        $layout['fav'] = $isFav
            ? array_values(array_diff($layout['fav'], [$module->key]))
            : [...$layout['fav'], $module->key];
        DashboardLayout::save($user, $layout);

        return back()->with('toast', $isFav ? 'Aus Favoriten entfernt' : 'Zu Favoriten hinzugefügt');
    }

    /** Formular "Dashboard anpassen": Bausteine an/aus und Reihenfolge */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $layout = DashboardLayout::for($user);
        $on = (array) $request->input('widgets_on', []);

        foreach ($layout['widgets'] as $i => $widget) {
            $layout['widgets'][$i]['on'] = in_array($widget['id'], $on, true);
        }

        $action = (string) $request->input('action', 'fertig');

        if (preg_match('/^(w|f)move:(\d+):(-?1)$/', $action, $m)) {
            $list = $m[1] === 'w' ? 'widgets' : 'fav';
            $layout[$list] = DashboardLayout::move($layout[$list], (int) $m[2], (int) $m[3]);
        } elseif (preg_match('/^fdel:(.+)$/', $action, $m)) {
            $layout['fav'] = array_values(array_diff($layout['fav'], [$m[1]]));
        }

        DashboardLayout::save($user, $layout);

        return $action === 'fertig'
            ? redirect()->route('start')->with('toast', 'Dashboard gespeichert')
            : redirect()->route('start', ['anpassen' => 1]);
    }

    public function reset(Request $request): RedirectResponse
    {
        DashboardLayout::save($request->user(), []);

        return redirect()->route('start')->with('toast', 'Standardansicht wiederhergestellt');
    }
}
