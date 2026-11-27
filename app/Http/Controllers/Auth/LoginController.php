<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login', [
            'testUsers' => config('beisner.test_login')
                ? User::with('role')->where('active', true)->orderBy('name')->get()
                : collect(),
        ]);
    }

    /**
     * Testanmeldung: Benutzer auswählen, ohne Passwort.
     * Nur aktiv, wenn BEISNER_TEST_LOGIN=true – auf dem echten Server aus.
     */
    public function testLogin(Request $request): RedirectResponse
    {
        abort_unless(config('beisner.test_login'), 404);

        $data = $request->validate(['user_id' => ['required', 'integer', 'exists:users,id']]);
        $user = User::where('active', true)->findOrFail($data['user_id']);

        Auth::login($user);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        Audit::log('anmeldung.test', $user->name);

        return redirect()->intended(route('start'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Audit::log('abmeldung', $request->user()?->name);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
