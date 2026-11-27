<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Prüfroutinen für das Rechtekonzept.
 * Laufen bei jeder Änderung automatisch (GitHub) und lokal mit: php artisan test
 */
class AccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_gaeste_werden_zur_anmeldung_geleitet(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('modules.show', 'lector'))->assertRedirect(route('login'));
    }

    public function test_anmeldeseite_zeigt_testbenutzer(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Testanmeldung aktiv')->assertSee('Jan-Ole Stenzel');
    }

    public function test_testanmeldung_ist_abschaltbar(): void
    {
        config(['beisner.test_login' => false]);
        $this->post(route('login.test'), ['user_id' => 1])->assertNotFound();
    }

    public function test_dashboard_zeigt_nur_freigegebene_werkzeuge(): void
    {
        $this->actingAs($this->user('produktion@beisner.test'))
            ->get('/')
            ->assertOk()
            ->assertSee('Druckplanung')
            ->assertDontSee('Vertriebsauswertungen');
    }

    public function test_gesperrtes_werkzeug_ist_auch_per_adresse_gesperrt(): void
    {
        $this->actingAs($this->user('produktion@beisner.test'))
            ->get(route('modules.show', 'lector'))
            ->assertForbidden();
    }

    public function test_freigegebenes_werkzeug_ist_erreichbar(): void
    {
        $this->actingAs($this->user('vertrieb@beisner.test'))
            ->get(route('modules.show', 'lector'))
            ->assertOk()
            ->assertSee('LECTOR');
    }

    public function test_verwaltung_nur_fuer_administration(): void
    {
        $this->actingAs($this->user('vertrieb@beisner.test'))->get(route('admin.rights'))->assertForbidden();
        $this->actingAs($this->user('ole@beisner.test'))->get(route('admin.rights'))->assertOk()->assertSee('Rechtematrix');
    }

    public function test_rechteaenderung_wird_gespeichert_und_protokolliert(): void
    {
        $produktion = Role::where('key', 'produktion')->first();
        $lector = Module::where('key', 'lector')->first();
        $access = [$produktion->id => [...$produktion->modules->pluck('id'), $lector->id]];

        $this->actingAs($this->user('ole@beisner.test'))
            ->put(route('admin.rights.matrix'), ['access' => $access])
            ->assertRedirect();

        $this->assertTrue($produktion->fresh()->modules->contains($lector));
        $this->assertTrue(AuditLog::where('action', 'rechte.geaendert')->where('subject', 'Produktion')->exists());
    }

    public function test_desktop_app_link_darf_kein_javascript_sein(): void
    {
        $module = Module::where('key', 'lector')->first();

        $this->actingAs($this->user('ole@beisner.test'))
            ->put(route('admin.modules.update', $module), [
                'name' => 'LECTOR', 'group' => 'sales', 'icon' => 'grid', 'app_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('app_url');
    }

    public function test_favorit_setzen_und_entfernen(): void
    {
        $user = $this->user('vertrieb@beisner.test');
        $this->actingAs($user)->post(route('favorites.toggle', 'lector'))->assertRedirect();
        $this->assertSame(['lector'], $user->fresh()->dashboard_layout['fav']);

        $this->actingAs($user)->post(route('favorites.toggle', 'lector'));
        $this->assertSame([], $user->fresh()->dashboard_layout['fav']);
    }

    public function test_inaktiver_benutzer_sieht_keine_werkzeuge(): void
    {
        $user = $this->user('vertrieb@beisner.test');
        $user->update(['active' => false]);

        $this->actingAs($user)->get(route('modules.show', 'lector'))->assertForbidden();
    }
}
