<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CateringManagerRecord;
use App\Models\CateringManagerParty;
use App\Models\CateringManagerCash;
use App\Models\CateringManagerCrew;
use App\Models\CateringManagerSupply;
use App\Models\CateringManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Velvetdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000114',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@catering-manager.test'],
            [
                'name' => 'Elena Moreau Velvetdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000001141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@catering-manager.test'],
            [
                'name' => 'Jonas Costa Velvetdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000001142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetdesk',
            'legal_name' => 'Velvetdesk Catering Manager',
            'tagline' => 'Catering Manager in Oslo',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '214 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000114',
            'company_email' => 'hello@catering-manager.test',
            'whatsapp' => '4700000114',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'VELV-0114',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CateringManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Catering Manager record 1 · Elena Moreau Velvetdesk · Velvetdesk'],
            [
                'ticket_no' => 'Catering Manager record 1 · Elena Moreau Velvetdesk · Velvetdesk',
                'table_code' => 'Oslo Table 1',
                'cover_count' => 26,
                'channel_name' => 'Elena Moreau Velvetdesk',
                'approved_flag' => true,
                'external_ref' => 'Oslo External reference 1'
            ]
        );
        CateringManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Catering Manager record 2 · Jonas Costa Velvetdesk · Velvetdesk'],
            [
                'ticket_no' => 'Catering Manager record 2 · Jonas Costa Velvetdesk · Velvetdesk',
                'table_code' => 'Oslo Table 2',
                'cover_count' => 31,
                'channel_name' => 'Jonas Costa Velvetdesk',
                'approved_flag' => false,
                'external_ref' => 'Oslo External reference 2'
            ]
        );
        CateringManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Catering Manager record 3 · Ines Moreau Velvetdesk · Velvetdesk'],
            [
                'ticket_no' => 'Catering Manager record 3 · Ines Moreau Velvetdesk · Velvetdesk',
                'table_code' => 'Oslo Table 3',
                'cover_count' => 36,
                'channel_name' => 'Ines Moreau Velvetdesk',
                'approved_flag' => true,
                'external_ref' => 'Oslo External reference 3'
            ]
        );
        CateringManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Catering Manager record 4 · Hugo Costa Velvetdesk · Velvetdesk'],
            [
                'ticket_no' => 'Catering Manager record 4 · Hugo Costa Velvetdesk · Velvetdesk',
                'table_code' => 'Oslo Table 4',
                'cover_count' => 41,
                'channel_name' => 'Hugo Costa Velvetdesk',
                'approved_flag' => false,
                'external_ref' => 'Oslo External reference 4'
            ]
        );
        CateringManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Catering Manager party 1 · Greta Moreau Velvetdesk · Velvetdesk'],
            [
                'guest_name' => 'Catering Manager party 1 · Greta Moreau Velvetdesk · Velvetdesk',
                'favourite_dish' => 'Oslo Favourite dish 1',
                'cover_count' => 26,
                'guest_note' => 'Catering Manager party 1 · Greta Moreau Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2217.00 NOK. It belongs on the Accounts · Catering Manager book and is not reused by another application.',
                'due_on' => '2026-12-07',
                'tax_amount' => 2217.00
            ]
        );
        CateringManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Catering Manager party 2 · Luca Costa Velvetdesk · Velvetdesk'],
            [
                'guest_name' => 'Catering Manager party 2 · Luca Costa Velvetdesk · Velvetdesk',
                'favourite_dish' => 'Oslo Favourite dish 2',
                'cover_count' => 31,
                'guest_note' => 'Catering Manager party 2 · Luca Costa Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2241.00 NOK. It belongs on the Accounts · Catering Manager book and is not reused by another application.',
                'due_on' => '2026-12-08',
                'tax_amount' => 2241.00
            ]
        );
        CateringManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Catering Manager party 3 · Freya Moreau Velvetdesk · Velvetdesk'],
            [
                'guest_name' => 'Catering Manager party 3 · Freya Moreau Velvetdesk · Velvetdesk',
                'favourite_dish' => 'Oslo Favourite dish 3',
                'cover_count' => 36,
                'guest_note' => 'Catering Manager party 3 · Freya Moreau Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2265.00 NOK. It belongs on the Accounts · Catering Manager book and is not reused by another application.',
                'due_on' => '2026-12-09',
                'tax_amount' => 2265.00
            ]
        );
        CateringManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Catering Manager party 4 · Mateo Costa Velvetdesk · Velvetdesk'],
            [
                'guest_name' => 'Catering Manager party 4 · Mateo Costa Velvetdesk · Velvetdesk',
                'favourite_dish' => 'Oslo Favourite dish 4',
                'cover_count' => 41,
                'guest_note' => 'Catering Manager party 4 · Mateo Costa Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2289.00 NOK. It belongs on the Accounts · Catering Manager book and is not reused by another application.',
                'due_on' => '2026-12-10',
                'tax_amount' => 2289.00
            ]
        );
        CateringManagerCash::query()->updateOrCreate(
            ['money_title' => 'Catering Manager cash 1 · Clara Moreau Velvetdesk · Velvetdesk'],
            [
                'money_title' => 'Catering Manager cash 1 · Clara Moreau Velvetdesk · Velvetdesk',
                'due_on' => '2026-12-07',
                'reference_code' => 'Oslo Reference 1',
                'chase_on' => '2026-12-07',
                'late_fee' => 2228.00,
                'approved_flag' => true
            ]
        );
        CateringManagerCash::query()->updateOrCreate(
            ['money_title' => 'Catering Manager cash 2 · Soren Costa Velvetdesk · Velvetdesk'],
            [
                'money_title' => 'Catering Manager cash 2 · Soren Costa Velvetdesk · Velvetdesk',
                'due_on' => '2026-12-08',
                'reference_code' => 'Oslo Reference 2',
                'chase_on' => '2026-12-08',
                'late_fee' => 2252.00,
                'approved_flag' => false
            ]
        );
        CateringManagerCash::query()->updateOrCreate(
            ['money_title' => 'Catering Manager cash 3 · Petra Moreau Velvetdesk · Velvetdesk'],
            [
                'money_title' => 'Catering Manager cash 3 · Petra Moreau Velvetdesk · Velvetdesk',
                'due_on' => '2026-12-09',
                'reference_code' => 'Oslo Reference 3',
                'chase_on' => '2026-12-09',
                'late_fee' => 2276.00,
                'approved_flag' => true
            ]
        );
        CateringManagerCash::query()->updateOrCreate(
            ['money_title' => 'Catering Manager cash 4 · Nolan Costa Velvetdesk · Velvetdesk'],
            [
                'money_title' => 'Catering Manager cash 4 · Nolan Costa Velvetdesk · Velvetdesk',
                'due_on' => '2026-12-10',
                'reference_code' => 'Oslo Reference 4',
                'chase_on' => '2026-12-10',
                'late_fee' => 2300.00,
                'approved_flag' => false
            ]
        );
        CateringManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Catering Manager crew 1 · Elena Moreau Velvetdesk · Velvetdesk'],
            [
                'crew_name' => 'Catering Manager crew 1 · Elena Moreau Velvetdesk · Velvetdesk',
                'phone_no' => 'Oslo Phone 1',
                'hired_on' => '2026-12-07',
                'review_on' => '2026-12-07',
                'overtime_ok' => true,
                'language_name' => 'Elena Moreau Velvetdesk'
            ]
        );
        CateringManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Catering Manager crew 2 · Jonas Costa Velvetdesk · Velvetdesk'],
            [
                'crew_name' => 'Catering Manager crew 2 · Jonas Costa Velvetdesk · Velvetdesk',
                'phone_no' => 'Oslo Phone 2',
                'hired_on' => '2026-12-08',
                'review_on' => '2026-12-08',
                'overtime_ok' => false,
                'language_name' => 'Jonas Costa Velvetdesk'
            ]
        );
        CateringManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Catering Manager crew 3 · Ines Moreau Velvetdesk · Velvetdesk'],
            [
                'crew_name' => 'Catering Manager crew 3 · Ines Moreau Velvetdesk · Velvetdesk',
                'phone_no' => 'Oslo Phone 3',
                'hired_on' => '2026-12-09',
                'review_on' => '2026-12-09',
                'overtime_ok' => true,
                'language_name' => 'Ines Moreau Velvetdesk'
            ]
        );
        CateringManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Catering Manager crew 4 · Hugo Costa Velvetdesk · Velvetdesk'],
            [
                'crew_name' => 'Catering Manager crew 4 · Hugo Costa Velvetdesk · Velvetdesk',
                'phone_no' => 'Oslo Phone 4',
                'hired_on' => '2026-12-10',
                'review_on' => '2026-12-10',
                'overtime_ok' => false,
                'language_name' => 'Hugo Costa Velvetdesk'
            ]
        );
        CateringManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Catering Manager supply 1 · Greta Moreau Velvetdesk · Velvetdesk'],
            [
                'supplier_name' => 'Catering Manager supply 1 · Greta Moreau Velvetdesk · Velvetdesk',
                'last_cost' => 2250.00,
                'preferred' => true,
                'min_order' => 26,
                'warehouse_name' => 'Greta Moreau Velvetdesk',
                'supply_note' => 'Catering Manager supply 1 · Greta Moreau Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2250.00 NOK. It belongs on the Suppliers · Catering Manager book and is not reused by another application.'
            ]
        );
        CateringManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Catering Manager supply 2 · Luca Costa Velvetdesk · Velvetdesk'],
            [
                'supplier_name' => 'Catering Manager supply 2 · Luca Costa Velvetdesk · Velvetdesk',
                'last_cost' => 2274.00,
                'preferred' => false,
                'min_order' => 31,
                'warehouse_name' => 'Luca Costa Velvetdesk',
                'supply_note' => 'Catering Manager supply 2 · Luca Costa Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2274.00 NOK. It belongs on the Suppliers · Catering Manager book and is not reused by another application.'
            ]
        );
        CateringManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Catering Manager supply 3 · Freya Moreau Velvetdesk · Velvetdesk'],
            [
                'supplier_name' => 'Catering Manager supply 3 · Freya Moreau Velvetdesk · Velvetdesk',
                'last_cost' => 2298.00,
                'preferred' => true,
                'min_order' => 36,
                'warehouse_name' => 'Freya Moreau Velvetdesk',
                'supply_note' => 'Catering Manager supply 3 · Freya Moreau Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2298.00 NOK. It belongs on the Suppliers · Catering Manager book and is not reused by another application.'
            ]
        );
        CateringManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Catering Manager supply 4 · Mateo Costa Velvetdesk · Velvetdesk'],
            [
                'supplier_name' => 'Catering Manager supply 4 · Mateo Costa Velvetdesk · Velvetdesk',
                'last_cost' => 2322.00,
                'preferred' => false,
                'min_order' => 41,
                'warehouse_name' => 'Mateo Costa Velvetdesk',
                'supply_note' => 'Catering Manager supply 4 · Mateo Costa Velvetdesk · Velvetdesk is a restaurant row for Velvetdesk in Oslo, Norway. The amount on this row is 2322.00 NOK. It belongs on the Suppliers · Catering Manager book and is not reused by another application.'
            ]
        );
        CateringManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Catering Manager diary 1 · Clara Moreau Velvetdesk · Velvetdesk'],
            [
                'entry_title' => 'Catering Manager diary 1 · Clara Moreau Velvetdesk · Velvetdesk',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'severity' => 'info',
                'attachment_ref' => 'Oslo File reference 1',
                'cost_impact' => 2261.00
            ]
        );
        CateringManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Catering Manager diary 2 · Soren Costa Velvetdesk · Velvetdesk'],
            [
                'entry_title' => 'Catering Manager diary 2 · Soren Costa Velvetdesk · Velvetdesk',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'severity' => 'watch',
                'attachment_ref' => 'Oslo File reference 2',
                'cost_impact' => 2285.00
            ]
        );
        CateringManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Catering Manager diary 3 · Petra Moreau Velvetdesk · Velvetdesk'],
            [
                'entry_title' => 'Catering Manager diary 3 · Petra Moreau Velvetdesk · Velvetdesk',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => true,
                'severity' => 'act',
                'attachment_ref' => 'Oslo File reference 3',
                'cost_impact' => 2309.00
            ]
        );
        CateringManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Catering Manager diary 4 · Nolan Costa Velvetdesk · Velvetdesk'],
            [
                'entry_title' => 'Catering Manager diary 4 · Nolan Costa Velvetdesk · Velvetdesk',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => false,
                'severity' => 'stop',
                'attachment_ref' => 'Oslo File reference 4',
                'cost_impact' => 2333.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'catering-manager-open'],
            [
                'title' => 'How Velvetdesk opens Catering Manager',
                'excerpt' => 'In Oslo, Velvetdesk runs Catering Manager as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Velvetdesk in Oslo runs Catering Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'catering-manager-monday'],
            [
                'title' => 'Catering Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Catering Manager, then Money · Velvetdesk, then Diary · Velvetdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
