<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Priority;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        collect([
            ['name' => 'Niski', 'weight' => 1],
            ['name' => 'Średni', 'weight' => 2],
            ['name' => 'Wysoki', 'weight' => 3],
        ])->each(fn ($data) => Priority::create($data));

        collect([
            'Sprzęt', 'Oprogramowanie', 'Sieć', 'Konto', 'Drukarki',
            'Poczta e-mail', 'VPN i dostęp zdalny', 'Bezpieczeństwo',
            'Telefonia', 'Backup i archiwizacja', 'Infrastruktura serwerowa', 'Inne',
        ])->each(fn ($name) => Category::create(['name' => $name]));

        collect([
            [
                'name' => 'Jan Kowalski',
                'email' => 'jan@helpdesk.test',
                'description' => 'Pracownik wsparcia IT odpowiedzialny za sprzęt komputerowy i drukarki. Pomaga w bieżących problemach technicznych w biurze.',
            ],
            [
                'name' => 'Anna Nowak',
                'email' => 'anna@helpdesk.test',
                'description' => 'Specjalistka od oprogramowania i kont użytkowników. Zajmuje się instalacją aplikacji oraz pomocą przy logowaniu i dostępach.',
            ],
            [
                'name' => 'Marek Dąbrowski',
                'email' => 'marek@helpdesk.test',
                'description' => 'Administrator sieci i VPN. Odpowiada za łączność, dostęp zdalny oraz konfigurację sprzętu sieciowego.',
            ],
            [
                'name' => 'Agnieszka Szymańska',
                'email' => 'agnieszka@helpdesk.test',
                'description' => 'Specjalistka do spraw bezpieczeństwa i poczty e-mail. Pomaga w sprawach związanych z kontami pocztowymi oraz incydentami bezpieczeństwa.',
            ],
        ])->each(fn ($data) => User::create([
            ...$data,
            'password' => Hash::make('Dupa123!'),
            'role' => 'STAFF',
        ]));

        collect([
            ['name' => 'Piotr Wiśniewski', 'email' => 'piotr@helpdesk.test'],
            ['name' => 'Katarzyna Wójcik', 'email' => 'kasia@helpdesk.test'],
            ['name' => 'Tomasz Kowalczyk', 'email' => 'tomek@helpdesk.test'],
        ])->each(fn ($data) => User::create([
            ...$data,
            'password' => Hash::make('Dupa123!'),
            'role' => 'CLIENT',
        ]));

        User::create([
            'name' => 'Admin',
            'email' => 'admin@helpdesk.test',
            'password' => Hash::make('Dupa123!'),
            'role' => 'ADMIN',
        ]);
    }
}
