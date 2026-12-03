<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiFarmManagerRecord;
use App\Models\MultiFarmManagerParty;
use App\Models\MultiFarmManagerCash;
use App\Models\MultiFarmManagerCrew;
use App\Models\MultiFarmManagerSupply;
use App\Models\MultiFarmManagerDiary;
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
                'name' => 'Velvetpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000514',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-farm-manager.test'],
            [
                'name' => 'Mateo Santos Velvetpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000005141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-farm-manager.test'],
            [
                'name' => 'Sofia Oliveira Velvetpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000005142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetpost',
            'legal_name' => 'Velvetpost Multi Farm Manager',
            'tagline' => 'Multi Farm Manager in Mexico City',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '614 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000514',
            'company_email' => 'hello@multi-farm-manager.test',
            'whatsapp' => '5200000514',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'VELV-0514',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiFarmManagerRecord::query()->updateOrCreate(
            ['field_code' => 'Multi Farm Manager record 1 · Mateo Santos Velvetpost · Velvetpost'],
            [
                'field_code' => 'Multi Farm Manager record 1 · Mateo Santos Velvetpost · Velvetpost',
                'crop_name' => 'Mateo Santos Velvetpost',
                'irrigated' => true,
                'quantity_count' => 66,
                'tax_amount' => 206.00,
                'renewal_on' => '2026-12-02'
            ]
        );
        MultiFarmManagerRecord::query()->updateOrCreate(
            ['field_code' => 'Multi Farm Manager record 2 · Sofia Oliveira Velvetpost · Velvetpost'],
            [
                'field_code' => 'Multi Farm Manager record 2 · Sofia Oliveira Velvetpost · Velvetpost',
                'crop_name' => 'Sofia Oliveira Velvetpost',
                'irrigated' => false,
                'quantity_count' => 71,
                'tax_amount' => 230.00,
                'renewal_on' => '2026-12-03'
            ]
        );
        MultiFarmManagerRecord::query()->updateOrCreate(
            ['field_code' => 'Multi Farm Manager record 3 · Camila Santos Velvetpost · Velvetpost'],
            [
                'field_code' => 'Multi Farm Manager record 3 · Camila Santos Velvetpost · Velvetpost',
                'crop_name' => 'Camila Santos Velvetpost',
                'irrigated' => true,
                'quantity_count' => 76,
                'tax_amount' => 254.00,
                'renewal_on' => '2026-12-04'
            ]
        );
        MultiFarmManagerRecord::query()->updateOrCreate(
            ['field_code' => 'Multi Farm Manager record 4 · Andre Oliveira Velvetpost · Velvetpost'],
            [
                'field_code' => 'Multi Farm Manager record 4 · Andre Oliveira Velvetpost · Velvetpost',
                'crop_name' => 'Andre Oliveira Velvetpost',
                'irrigated' => false,
                'quantity_count' => 81,
                'tax_amount' => 278.00,
                'renewal_on' => '2026-12-05'
            ]
        );
        MultiFarmManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Farm Manager party 1 · Lucia Santos Velvetpost · Velvetpost'],
            [
                'account_name' => 'Multi Farm Manager party 1 · Lucia Santos Velvetpost · Velvetpost',
                'contact_name' => 'Lucia Santos Velvetpost',
                'credit_ok' => true,
                'window_start' => '2026-12-02 08:15:00',
                'window_end' => '2026-12-02 08:15:00',
                'sequence_no' => 66
            ]
        );
        MultiFarmManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Farm Manager party 2 · Diego Oliveira Velvetpost · Velvetpost'],
            [
                'account_name' => 'Multi Farm Manager party 2 · Diego Oliveira Velvetpost · Velvetpost',
                'contact_name' => 'Diego Oliveira Velvetpost',
                'credit_ok' => false,
                'window_start' => '2026-12-03 09:15:00',
                'window_end' => '2026-12-03 09:15:00',
                'sequence_no' => 71
            ]
        );
        MultiFarmManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Farm Manager party 3 · Valentina Santos Velvetpost · Velvetpost'],
            [
                'account_name' => 'Multi Farm Manager party 3 · Valentina Santos Velvetpost · Velvetpost',
                'contact_name' => 'Valentina Santos Velvetpost',
                'credit_ok' => true,
                'window_start' => '2026-12-04 10:15:00',
                'window_end' => '2026-12-04 10:15:00',
                'sequence_no' => 76
            ]
        );
        MultiFarmManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Farm Manager party 4 · Noah Oliveira Velvetpost · Velvetpost'],
            [
                'account_name' => 'Multi Farm Manager party 4 · Noah Oliveira Velvetpost · Velvetpost',
                'contact_name' => 'Noah Oliveira Velvetpost',
                'credit_ok' => false,
                'window_start' => '2026-12-05 11:15:00',
                'window_end' => '2026-12-05 11:15:00',
                'sequence_no' => 81
            ]
        );
        MultiFarmManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Farm Manager cash 1 · Isabella Santos Velvetpost · Velvetpost'],
            [
                'money_title' => 'Multi Farm Manager cash 1 · Isabella Santos Velvetpost · Velvetpost',
                'payer_name' => 'Isabella Santos Velvetpost',
                'reference_code' => 'Mexico City Reference 1',
                'chase_on' => '2026-12-02',
                'approved_flag' => true,
                'money_note' => 'Multi Farm Manager cash 1 · Isabella Santos Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 228.00 MXN. It belongs on the Money · Velvetpost book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Farm Manager cash 2 · Leo Oliveira Velvetpost · Velvetpost'],
            [
                'money_title' => 'Multi Farm Manager cash 2 · Leo Oliveira Velvetpost · Velvetpost',
                'payer_name' => 'Leo Oliveira Velvetpost',
                'reference_code' => 'Mexico City Reference 2',
                'chase_on' => '2026-12-03',
                'approved_flag' => false,
                'money_note' => 'Multi Farm Manager cash 2 · Leo Oliveira Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 252.00 MXN. It belongs on the Money · Velvetpost book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Farm Manager cash 3 · Maya Santos Velvetpost · Velvetpost'],
            [
                'money_title' => 'Multi Farm Manager cash 3 · Maya Santos Velvetpost · Velvetpost',
                'payer_name' => 'Maya Santos Velvetpost',
                'reference_code' => 'Mexico City Reference 3',
                'chase_on' => '2026-12-04',
                'approved_flag' => true,
                'money_note' => 'Multi Farm Manager cash 3 · Maya Santos Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 276.00 MXN. It belongs on the Money · Velvetpost book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Farm Manager cash 4 · Owen Oliveira Velvetpost · Velvetpost'],
            [
                'money_title' => 'Multi Farm Manager cash 4 · Owen Oliveira Velvetpost · Velvetpost',
                'payer_name' => 'Owen Oliveira Velvetpost',
                'reference_code' => 'Mexico City Reference 4',
                'chase_on' => '2026-12-05',
                'approved_flag' => false,
                'money_note' => 'Multi Farm Manager cash 4 · Owen Oliveira Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 300.00 MXN. It belongs on the Money · Velvetpost book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Farm Manager crew 1 · Mateo Santos Velvetpost · Velvetpost'],
            [
                'crew_name' => 'Multi Farm Manager crew 1 · Mateo Santos Velvetpost · Velvetpost',
                'shift_name' => 'open',
                'hourly_rate' => 239.00,
                'hours_week' => 66,
                'active_crew' => true,
                'crew_note' => 'Multi Farm Manager crew 1 · Mateo Santos Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 239.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Farm Manager crew 2 · Sofia Oliveira Velvetpost · Velvetpost'],
            [
                'crew_name' => 'Multi Farm Manager crew 2 · Sofia Oliveira Velvetpost · Velvetpost',
                'shift_name' => 'mid',
                'hourly_rate' => 263.00,
                'hours_week' => 71,
                'active_crew' => false,
                'crew_note' => 'Multi Farm Manager crew 2 · Sofia Oliveira Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 263.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Farm Manager crew 3 · Camila Santos Velvetpost · Velvetpost'],
            [
                'crew_name' => 'Multi Farm Manager crew 3 · Camila Santos Velvetpost · Velvetpost',
                'shift_name' => 'close',
                'hourly_rate' => 287.00,
                'hours_week' => 76,
                'active_crew' => true,
                'crew_note' => 'Multi Farm Manager crew 3 · Camila Santos Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 287.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        MultiFarmManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Farm Manager crew 4 · Andre Oliveira Velvetpost · Velvetpost'],
            [
                'crew_name' => 'Multi Farm Manager crew 4 · Andre Oliveira Velvetpost · Velvetpost',
                'shift_name' => 'night',
                'hourly_rate' => 311.00,
                'hours_week' => 81,
                'active_crew' => false,
                'crew_note' => 'Multi Farm Manager crew 4 · Andre Oliveira Velvetpost · Velvetpost is a agriculture row for Velvetpost in Mexico City, Mexico. The amount on this row is 311.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.'
            ]
        );
        MultiFarmManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Farm Manager supply 1 · Lucia Santos Velvetpost · Velvetpost'],
            [
                'supplier_name' => 'Multi Farm Manager supply 1 · Lucia Santos Velvetpost · Velvetpost',
                'sku_code' => 'Mexico City Supplier SKU 1',
                'last_cost' => 250.00,
                'lead_days' => 66,
                'preferred' => true,
                'currency_code' => 'Mexico City Currency 1'
            ]
        );
        MultiFarmManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Farm Manager supply 2 · Diego Oliveira Velvetpost · Velvetpost'],
            [
                'supplier_name' => 'Multi Farm Manager supply 2 · Diego Oliveira Velvetpost · Velvetpost',
                'sku_code' => 'Mexico City Supplier SKU 2',
                'last_cost' => 274.00,
                'lead_days' => 71,
                'preferred' => false,
                'currency_code' => 'Mexico City Currency 2'
            ]
        );
        MultiFarmManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Farm Manager supply 3 · Valentina Santos Velvetpost · Velvetpost'],
            [
                'supplier_name' => 'Multi Farm Manager supply 3 · Valentina Santos Velvetpost · Velvetpost',
                'sku_code' => 'Mexico City Supplier SKU 3',
                'last_cost' => 298.00,
                'lead_days' => 76,
                'preferred' => true,
                'currency_code' => 'Mexico City Currency 3'
            ]
        );
        MultiFarmManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Farm Manager supply 4 · Noah Oliveira Velvetpost · Velvetpost'],
            [
                'supplier_name' => 'Multi Farm Manager supply 4 · Noah Oliveira Velvetpost · Velvetpost',
                'sku_code' => 'Mexico City Supplier SKU 4',
                'last_cost' => 322.00,
                'lead_days' => 81,
                'preferred' => false,
                'currency_code' => 'Mexico City Currency 4'
            ]
        );
        MultiFarmManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Farm Manager diary 1 · Isabella Santos Velvetpost · Velvetpost'],
            [
                'entry_title' => 'Multi Farm Manager diary 1 · Isabella Santos Velvetpost · Velvetpost',
                'happened_at' => '2026-12-02 08:15:00',
                'location_name' => 'Isabella Santos Velvetpost',
                'attachment_ref' => 'Mexico City File reference 1',
                'minutes_spent' => 66,
                'next_step' => 'Mexico City Next step 1'
            ]
        );
        MultiFarmManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Farm Manager diary 2 · Leo Oliveira Velvetpost · Velvetpost'],
            [
                'entry_title' => 'Multi Farm Manager diary 2 · Leo Oliveira Velvetpost · Velvetpost',
                'happened_at' => '2026-12-03 09:15:00',
                'location_name' => 'Leo Oliveira Velvetpost',
                'attachment_ref' => 'Mexico City File reference 2',
                'minutes_spent' => 71,
                'next_step' => 'Mexico City Next step 2'
            ]
        );
        MultiFarmManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Farm Manager diary 3 · Maya Santos Velvetpost · Velvetpost'],
            [
                'entry_title' => 'Multi Farm Manager diary 3 · Maya Santos Velvetpost · Velvetpost',
                'happened_at' => '2026-12-04 10:15:00',
                'location_name' => 'Maya Santos Velvetpost',
                'attachment_ref' => 'Mexico City File reference 3',
                'minutes_spent' => 76,
                'next_step' => 'Mexico City Next step 3'
            ]
        );
        MultiFarmManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Farm Manager diary 4 · Owen Oliveira Velvetpost · Velvetpost'],
            [
                'entry_title' => 'Multi Farm Manager diary 4 · Owen Oliveira Velvetpost · Velvetpost',
                'happened_at' => '2026-12-05 11:15:00',
                'location_name' => 'Owen Oliveira Velvetpost',
                'attachment_ref' => 'Mexico City File reference 4',
                'minutes_spent' => 81,
                'next_step' => 'Mexico City Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-farm-manager-open'],
            [
                'title' => 'How Velvetpost opens Multi Farm Manager',
                'excerpt' => 'In Mexico City, Velvetpost runs Multi Farm Manager as the daily book of the farm, from the first quote to the paid invoice.',
                'body' => 'Velvetpost in Mexico City runs Multi Farm Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-farm-manager-monday'],
            [
                'title' => 'Multi Farm Manager Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Multi Farm Manager, then Money · Velvetpost, then Diary · Velvetpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
