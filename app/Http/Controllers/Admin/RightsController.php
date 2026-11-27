<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Seite "Benutzer & Rechte" – nur für die Administration (Route: can:admin) */
class RightsController extends Controller
{
    public function index(): View
    {
        return view('admin.rights', [
            'roles' => Role::with('modules')->orderBy('id')->get(),
            'modules' => Module::orderBy('sort')->get(),
            'users' => User::with('role')->orderBy('name')->get(),
            'icons' => array_keys(config('beisner-icons')),
        ]);
    }

    public function updateMatrix(Request $request): RedirectResponse
    {
        $access = (array) $request->input('access', []);

        foreach (Role::where('full_access', false)->get() as $role) {
            $ids = Module::whereIn('id', (array) ($access[$role->id] ?? []))->pluck('id')->all();
            $before = $role->modules()->pluck('modules.id')->sort()->values()->all();
            $role->modules()->sync($ids);
            sort($ids);

            if ($before !== $ids) {
                Audit::log('rechte.geaendert', $role->name, [
                    'vorher' => Module::whereIn('id', $before)->pluck('name')->all(),
                    'nachher' => Module::whereIn('id', $ids)->pluck('name')->all(),
                ]);
            }
        }

        return back()->with('toast', 'Rechte gespeichert');
    }

    public function updatePrimary(Request $request): RedirectResponse
    {
        $groups = array_keys(config('beisner.groups'));

        foreach ((array) $request->input('primary', []) as $roleId => $group) {
            $role = Role::find($roleId);
            if ($role && ($group === null || $group === '' || in_array($group, $groups, true))) {
                $role->update(['primary_group' => $group ?: null]);
            }
        }

        Audit::log('hauptrubriken.geaendert');

        return back()->with('toast', 'Hauptrubriken gespeichert');
    }

    public function storeModule(Request $request): RedirectResponse
    {
        $data = $this->validateModule($request);
        $data['key'] = $this->uniqueKey($data['name']);
        $data['sort'] = (int) Module::max('sort') + 10;
        $module = Module::create($data);
        Audit::log('werkzeug.angelegt', $module->name);

        return back()->with('toast', 'Werkzeug angelegt – Rechte in der Matrix vergeben');
    }

    public function updateModule(Request $request, Module $module): RedirectResponse
    {
        $module->update($this->validateModule($request));
        Audit::log('werkzeug.geaendert', $module->name, $module->getChanges());

        return back()->with('toast', 'Werkzeug gespeichert');
    }

    public function destroyModule(Module $module): RedirectResponse
    {
        Audit::log('werkzeug.entfernt', $module->name);
        $module->delete();

        return back()->with('toast', 'Werkzeug entfernt');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ]);
        $user = User::create($data);
        Audit::log('benutzer.angelegt', $user->name, ['rolle' => $user->role?->name]);

        return back()->with('toast', 'Benutzer angelegt');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['nullable', 'exists:roles,id'],
            'active' => ['boolean'],
        ]);
        $data['active'] = $request->boolean('active');

        if ($user->is($request->user())) {
            // Sich selbst nicht aussperren
            unset($data['role_id'], $data['active']);
        }

        $user->update($data);
        Audit::log('benutzer.geaendert', $user->name, $user->getChanges());

        return back()->with('toast', 'Benutzer gespeichert');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'Der angemeldete Benutzer kann sich nicht selbst entfernen.');
        Audit::log('benutzer.entfernt', $user->name);
        $user->delete();

        return back()->with('toast', 'Benutzer entfernt');
    }

    private function validateModule(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'system' => ['nullable', 'string', 'max:80'],
            'group' => ['required', Rule::in(array_keys(config('beisner.groups')))],
            'icon' => ['required', Rule::in(array_keys(config('beisner-icons')))],
            'app_icon' => ['nullable', Rule::in(array_keys(config('beisner.app_icons')))],
            'url' => ['nullable', 'url:https,http', 'max:500'],
            // Desktop-Apps starten über ein eigenes Protokoll, z. B. ms-outlook://
            'app_url' => ['nullable', 'string', 'max:200', 'regex:/^[a-z][a-z0-9+.\-]*:/i', 'not_regex:/^\s*(javascript|data|vbscript):/i'],
        ]);
    }

    private function uniqueKey(string $name): string
    {
        $base = str($name)->slug()->limit(40, '')->value() ?: 'werkzeug';
        $key = $base;
        $i = 2;
        while (Module::where('key', $key)->exists()) {
            $key = $base.'-'.$i++;
        }

        return $key;
    }
}
