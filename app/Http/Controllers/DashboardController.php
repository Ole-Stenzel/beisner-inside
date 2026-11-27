<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Support\DashboardLayout;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('role');
        $modules = $user->allowedModules();
        $hour = now()->hour;

        return view('dashboard.index', [
            'user' => $user,
            'modules' => $modules,
            'groups' => $user->role?->orderedGroups() ?? config('beisner.groups'),
            'layout' => DashboardLayout::for($user),
            'editing' => $request->boolean('anpassen'),
            'totalModules' => Module::count(),
            'greeting' => $hour < 11 ? 'Guten Morgen' : ($hour < 18 ? 'Guten Tag' : 'Guten Abend'),
        ]);
    }
}
