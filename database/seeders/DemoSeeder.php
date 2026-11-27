<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Testdaten-Welt: 150 erfundene Kunden mit Umsätzen 2021–2026, Ansprechpartnern,
 * CRM-Profilen, Besuchsberichten, Kampagnen und Mitteilungen.
 * ALLE DATEN SIND FIKTIV (Kundennummern 9xxxx, Adressen @beispiel.test).
 *
 * Ausführen:  php artisan db:seed --class=DemoSeeder
 * Lädt nur Tabellen, die es schon gibt – also nach dem Bau der Module 01, 04 und 05.
 */
class DemoSeeder extends Seeder
{
    private const ORDER = [
        'lector_customers', 'lector_contacts', 'lector_revenues',
        'crm_profiles', 'visit_reports', 'campaigns', 'campaign_targets', 'announcements',
    ];

    private array $ids = [];

    /** Mitteilungen mit Zielgruppe: Titel => Rollen-Schlüssel */
    private array $audiences = [];

    public function run(): void
    {
        foreach (self::ORDER as $table) {
            if (! Schema::hasTable($table)) {
                $this->command?->warn("Übersprungen (Tabelle fehlt noch): {$table}");

                continue;
            }

            $rows = $this->readCsv(database_path("demo/{$table}.csv"));
            DB::table($table)->delete();

            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table($table)->insert(array_map(fn ($row) => $this->resolve($table, $row), $chunk));
            }

            $this->command?->info("{$table}: ".count($rows).' Zeilen');
        }

        // Zielgruppen der Mitteilungen (Spalte "roles") nachtragen
        if (Schema::hasTable('announcement_role')) {
            foreach ($this->audiences as $title => $roleKeys) {
                $announcementId = DB::table('announcements')->where('title', $title)->value('id');
                foreach (explode(',', $roleKeys) as $key) {
                    $roleId = Role::where('key', trim($key))->value('id');
                    if ($announcementId && $roleId) {
                        DB::table('announcement_role')->insert(['announcement_id' => $announcementId, 'role_id' => $roleId]);
                    }
                }
            }
        }
    }

    /** Verweise über sprechende Schlüssel auflösen (Kundennummer, E-Mail, Kampagnenname). */
    private function resolve(string $table, array $row): array
    {
        $map = [
            'customer_lector_id' => ['lector_customer_id', 'lector_customers', 'lector_id'],
            'contact_lector_id' => ['lector_contact_id', 'lector_contacts', 'lector_id'],
            'campaign_name' => ['campaign_id', 'campaigns', 'name'],
        ];

        foreach ($map as $from => [$to, $refTable, $refColumn]) {
            if (array_key_exists($from, $row)) {
                $row[$to] = $this->lookup($refTable, $refColumn, $row[$from]);
                unset($row[$from]);
            }
        }

        foreach (['user_email' => 'user_id', 'owner_email' => 'owner_id'] as $from => $to) {
            if (array_key_exists($from, $row)) {
                $row[$to] = $row[$from] ? User::where('email', $row[$from])->value('id') : null;
                unset($row[$from]);
            }
        }

        if (! empty($row['roles'])) {
            $this->audiences[$row['title']] = $row['roles'];
        }
        unset($row['roles']);

        $row = array_map(fn ($v) => $v === '' ? null : $v, $row);

        $columns = Schema::getColumnListing($table);
        if (in_array('created_at', $columns, true)) {
            $row['created_at'] ??= now();
        }
        if (in_array('updated_at', $columns, true)) {
            $row['updated_at'] ??= now();
        }

        return array_intersect_key($row, array_flip($columns));
    }

    private function lookup(string $table, string $column, ?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $this->ids[$table][$value] ??= DB::table($table)->where($column, $value)->value('id');
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle, escape: '');
        $rows = [];
        while (($line = fgetcsv($handle, escape: '')) !== false) {
            $rows[] = array_combine($header, $line);
        }
        fclose($handle);

        return $rows;
    }
}
