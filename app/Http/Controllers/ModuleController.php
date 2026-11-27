<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Support\DashboardLayout;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    // Zugriff prüft die Route (->can('use-module', 'module')).
    public function show(Request $request, Module $module): View
    {
        return view('pages.module', [
            'module' => $module->load('roles'),
            'isFavorite' => in_array($module->key, DashboardLayout::for($request->user())['fav'], true),
        ]);
    }
}
