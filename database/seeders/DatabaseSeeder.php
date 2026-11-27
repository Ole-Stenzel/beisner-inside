<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Startdaten: Werkzeuge, Rollen und Rechte aus BeisnerINSIDE 2.2,
 * dazu drei Testbenutzer. Keine echten Mitarbeiterdaten!
 * Ausführen: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['druckplanung', 'prod', 'calendar', 'Druckplanung', 'Planung', 'Aktuelle Maschinenbelegung und Termine der Woche.', null, null],
            ['schichtplan', 'prod', 'shift', 'Schichtplan Druck', 'Planung', 'Schichten und Besetzung der Druckmaschinen.', null, null],
            ['prinect', 'prod', 'plug', 'Prinect Workflow', 'Heidelberg Prinect', 'Druckvorstufe, Jobstatus und Freigaben.', null, null],
            ['papier', 'prod', 'layers', 'Papierlager', 'BeisnerPAPERSTOCK', 'Bestände nach Sorte, Grammatur und Format suchen.', null, null],
            ['lector', 'sales', 'grid', 'LECTOR', 'MIS', 'Kalkulation, Angebote, Aufträge, Kunden und Material.', null, null],
            ['kunden', 'sales', 'search', 'Kundenrecherche', 'BeisnerCRM', 'Unternehmensprofil und Ansprechpartner vor dem Termin.', null, null],
            ['papierpreise', 'sales', 'euro', 'Papierpreise', 'BeisnerPAPERPRICES', 'Basispreise der Papierlieferanten abfragen.', null, null],
            ['vertrieb', 'sales', 'chart', 'Vertriebsauswertungen', 'LECTOR-Daten', 'Umsätze und Kennzahlen je Kunde und Mitarbeiter.', null, null],
            ['besuche', 'sales', 'note', 'Besuchsberichte', 'Vertrieb', 'Kundenbesuche dokumentieren und nachhalten.', null, null],
            ['timas', 'team', 'clock', 'Zeiterfassung', 'TiMaS', 'Arbeitszeiten, Urlaub und Abwesenheiten.', null, null],
            ['outlook', 'comm', 'mail', 'Outlook', 'Microsoft 365', 'E-Mail, Kalender und Kontakte.', 'https://outlook.office.com/mail/', 'ms-outlook://'],
            ['prompt', 'ki', 'wand', 'BeisnerPROMPT', 'Prompting-Tool', 'Ideen in gute KI-Prompts umwandeln, an mehrere KIs verteilen und Antworten vergleichen.', 'https://claude.ai/artifact/As72HdAscCmPYrfEgDwn9U', null],
            ['socialmedia', 'comm', 'note', 'BeisnerSOCIALMEDIA', 'Texte für Social Media', 'Postings für LinkedIn, Facebook und Instagram vorbereiten – zum Kopieren, kein direktes Posten.', 'https://claude.ai/artifact/XNEaaRvozFE7TntmTXMBtu', null],
            ['news', 'comm', 'bell', 'BeisnerNEWS', 'Branchen-News', 'Branchen-News kompakt: morgens, mittags und gegen 16 Uhr.', null, null],
        ];

        // Einheitliche App-Symbole der eigenen Teilprojekte
        $appIcons = ['papier' => 'stock', 'papierpreise' => 'prices', 'kunden' => 'crm', 'timas' => 'time', 'prompt' => 'prompt', 'socialmedia' => 'social', 'news' => 'news'];

        foreach ($modules as $i => [$key, $group, $icon, $name, $system, $desc, $url, $app]) {
            Module::updateOrCreate(['key' => $key], [
                'group' => $group, 'icon' => $icon, 'name' => $name, 'system' => $system,
                'description' => $desc, 'url' => $url, 'app_url' => $app, 'sort' => ($i + 1) * 10,
                'app_icon' => $appIcons[$key] ?? null,
            ]);
        }

        $roles = [
            ['admin', 'Administration', null, true, []],
            ['gf', 'Geschäftsführung', 'sales', false, ['druckplanung', 'schichtplan', 'prinect', 'papier', 'lector', 'kunden', 'papierpreise', 'vertrieb', 'besuche', 'timas', 'outlook', 'prompt', 'socialmedia', 'news']],
            ['vertrieb', 'Vertrieb', 'sales', false, ['druckplanung', 'papier', 'lector', 'kunden', 'papierpreise', 'vertrieb', 'besuche', 'timas', 'outlook', 'socialmedia', 'news']],
            ['av', 'Arbeitsvorbereitung / Vorstufe', 'prod', false, ['druckplanung', 'schichtplan', 'prinect', 'papier', 'lector', 'papierpreise', 'timas', 'outlook', 'news']],
            ['produktion', 'Produktion', 'prod', false, ['druckplanung', 'schichtplan', 'papier', 'timas', 'outlook', 'news']],
        ];

        foreach ($roles as [$key, $name, $primary, $full, $access]) {
            $role = Role::updateOrCreate(['key' => $key], [
                'name' => $name, 'primary_group' => $primary, 'full_access' => $full,
            ]);
            $role->modules()->sync(Module::whereIn('key', $access)->pluck('id'));
        }

        $users = [
            ['Jan-Ole Stenzel', 'ole@beisner.test', 'admin', null],
            ['Beispiel Vertrieb', 'vertrieb@beisner.test', 'vertrieb', 'V1'],
            ['Beispiel Vertrieb Zwei', 'vertrieb2@beisner.test', 'vertrieb', 'V2'],
            ['Beispiel Produktion', 'produktion@beisner.test', 'produktion', null],
        ];

        foreach ($users as [$name, $email, $role, $rep]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name, 'role_id' => Role::where('key', $role)->value('id'), 'rep_code' => $rep, 'active' => true,
            ]);
        }
    }
}
