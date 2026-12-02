<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiStoreManagerRecord;
use App\Models\MultiStoreManagerParty;
use App\Models\MultiStoreManagerCash;
use App\Models\MultiStoreManagerCrew;
use App\Models\MultiStoreManagerSupply;
use App\Models\MultiStoreManagerDiary;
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
                'name' => 'Velvetlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000014',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-store-manager.test'],
            [
                'name' => 'Elena Moreau Velvetlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000000141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-store-manager.test'],
            [
                'name' => 'Jonas Costa Velvetlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000000142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetlane',
            'legal_name' => 'Velvetlane Multi Store Manager',
            'tagline' => 'Multi Store Manager in Dublin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '114 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000014',
            'company_email' => 'hello@multi-store-manager.test',
            'whatsapp' => '35300000014',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'VELV-0014',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiStoreManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Store Manager record 1 · Elena Moreau · Velvetlane'],
            [
                'counter_name' => 'Multi Store Manager record 1 · Elena Moreau · Velvetlane',
                'sku_code' => 'Dublin SKU 1',
                'aisle_code' => 'Dublin Aisle 1',
                'on_hand' => 16,
                'handler_name' => 'Elena Moreau',
                'window_start' => '2026-12-15 08:15:00'
            ]
        );
        MultiStoreManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Store Manager record 2 · Jonas Costa · Velvetlane'],
            [
                'counter_name' => 'Multi Store Manager record 2 · Jonas Costa · Velvetlane',
                'sku_code' => 'Dublin SKU 2',
                'aisle_code' => 'Dublin Aisle 2',
                'on_hand' => 21,
                'handler_name' => 'Jonas Costa',
                'window_start' => '2026-12-16 09:15:00'
            ]
        );
        MultiStoreManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Store Manager record 3 · Ines Moreau · Velvetlane'],
            [
                'counter_name' => 'Multi Store Manager record 3 · Ines Moreau · Velvetlane',
                'sku_code' => 'Dublin SKU 3',
                'aisle_code' => 'Dublin Aisle 3',
                'on_hand' => 26,
                'handler_name' => 'Ines Moreau',
                'window_start' => '2026-12-17 10:15:00'
            ]
        );
        MultiStoreManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Store Manager record 4 · Hugo Costa · Velvetlane'],
            [
                'counter_name' => 'Multi Store Manager record 4 · Hugo Costa · Velvetlane',
                'sku_code' => 'Dublin SKU 4',
                'aisle_code' => 'Dublin Aisle 4',
                'on_hand' => 31,
                'handler_name' => 'Hugo Costa',
                'window_start' => '2026-12-18 11:15:00'
            ]
        );
        MultiStoreManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Store Manager party 1 · Greta Moreau · Velvetlane'],
            [
                'shopper_name' => 'Multi Store Manager party 1 · Greta Moreau · Velvetlane',
                'loyalty_code' => 'Dublin Loyalty code 1',
                'visit_count' => 16,
                'lifetime_spend' => 317.00,
                'opened_on' => '2026-12-15',
                'tax_amount' => 317.00
            ]
        );
        MultiStoreManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Store Manager party 2 · Luca Costa · Velvetlane'],
            [
                'shopper_name' => 'Multi Store Manager party 2 · Luca Costa · Velvetlane',
                'loyalty_code' => 'Dublin Loyalty code 2',
                'visit_count' => 21,
                'lifetime_spend' => 341.00,
                'opened_on' => '2026-12-16',
                'tax_amount' => 341.00
            ]
        );
        MultiStoreManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Store Manager party 3 · Freya Moreau · Velvetlane'],
            [
                'shopper_name' => 'Multi Store Manager party 3 · Freya Moreau · Velvetlane',
                'loyalty_code' => 'Dublin Loyalty code 3',
                'visit_count' => 26,
                'lifetime_spend' => 365.00,
                'opened_on' => '2026-12-17',
                'tax_amount' => 365.00
            ]
        );
        MultiStoreManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Store Manager party 4 · Mateo Costa Velvetlane · Velvetlane'],
            [
                'shopper_name' => 'Multi Store Manager party 4 · Mateo Costa Velvetlane · Velvetlane',
                'loyalty_code' => 'Dublin Loyalty code 4',
                'visit_count' => 31,
                'lifetime_spend' => 389.00,
                'opened_on' => '2026-12-18',
                'tax_amount' => 389.00
            ]
        );
        MultiStoreManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Store Manager cash 1 · Clara Moreau · Velvetlane'],
            [
                'money_title' => 'Multi Store Manager cash 1 · Clara Moreau · Velvetlane',
                'payer_name' => 'Clara Moreau',
                'due_on' => '2026-12-15',
                'reference_code' => 'Dublin Reference 1',
                'late_fee' => 328.00,
                'approved_flag' => true
            ]
        );
        MultiStoreManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Store Manager cash 2 · Soren Costa · Velvetlane'],
            [
                'money_title' => 'Multi Store Manager cash 2 · Soren Costa · Velvetlane',
                'payer_name' => 'Soren Costa',
                'due_on' => '2026-12-16',
                'reference_code' => 'Dublin Reference 2',
                'late_fee' => 352.00,
                'approved_flag' => false
            ]
        );
        MultiStoreManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Store Manager cash 3 · Petra Moreau · Velvetlane'],
            [
                'money_title' => 'Multi Store Manager cash 3 · Petra Moreau · Velvetlane',
                'payer_name' => 'Petra Moreau',
                'due_on' => '2026-12-17',
                'reference_code' => 'Dublin Reference 3',
                'late_fee' => 376.00,
                'approved_flag' => true
            ]
        );
        MultiStoreManagerCash::query()->updateOrCreate(
            ['money_title' => 'Multi Store Manager cash 4 · Nolan Costa · Velvetlane'],
            [
                'money_title' => 'Multi Store Manager cash 4 · Nolan Costa · Velvetlane',
                'payer_name' => 'Nolan Costa',
                'due_on' => '2026-12-18',
                'reference_code' => 'Dublin Reference 4',
                'late_fee' => 400.00,
                'approved_flag' => false
            ]
        );
        MultiStoreManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Store Manager crew 1 · Elena Moreau Velvetlane · Velvetlane'],
            [
                'crew_name' => 'Multi Store Manager crew 1 · Elena Moreau Velvetlane · Velvetlane',
                'role_title' => 'Dublin Role title 1',
                'phone_no' => 'Dublin Phone 1',
                'active_crew' => true,
                'emergency_name' => 'Elena Moreau Velvetlane',
                'language_name' => 'Elena Moreau Velvetlane'
            ]
        );
        MultiStoreManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Store Manager crew 2 · Jonas Costa Velvetlane · Velvetlane'],
            [
                'crew_name' => 'Multi Store Manager crew 2 · Jonas Costa Velvetlane · Velvetlane',
                'role_title' => 'Dublin Role title 2',
                'phone_no' => 'Dublin Phone 2',
                'active_crew' => false,
                'emergency_name' => 'Jonas Costa Velvetlane',
                'language_name' => 'Jonas Costa Velvetlane'
            ]
        );
        MultiStoreManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Store Manager crew 3 · Ines Moreau Velvetlane · Velvetlane'],
            [
                'crew_name' => 'Multi Store Manager crew 3 · Ines Moreau Velvetlane · Velvetlane',
                'role_title' => 'Dublin Role title 3',
                'phone_no' => 'Dublin Phone 3',
                'active_crew' => true,
                'emergency_name' => 'Ines Moreau Velvetlane',
                'language_name' => 'Ines Moreau Velvetlane'
            ]
        );
        MultiStoreManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Store Manager crew 4 · Hugo Costa Velvetlane · Velvetlane'],
            [
                'crew_name' => 'Multi Store Manager crew 4 · Hugo Costa Velvetlane · Velvetlane',
                'role_title' => 'Dublin Role title 4',
                'phone_no' => 'Dublin Phone 4',
                'active_crew' => false,
                'emergency_name' => 'Hugo Costa Velvetlane',
                'language_name' => 'Hugo Costa Velvetlane'
            ]
        );
        MultiStoreManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Store Manager supply 1 · Greta Moreau Velvetlane · Velvetlane'],
            [
                'supplier_name' => 'Multi Store Manager supply 1 · Greta Moreau Velvetlane · Velvetlane',
                'item_name' => 'Greta Moreau Velvetlane',
                'lead_days' => 16,
                'contact_name' => 'Greta Moreau Velvetlane',
                'contract_until' => '2026-12-15',
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        MultiStoreManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Store Manager supply 2 · Luca Costa Velvetlane · Velvetlane'],
            [
                'supplier_name' => 'Multi Store Manager supply 2 · Luca Costa Velvetlane · Velvetlane',
                'item_name' => 'Luca Costa Velvetlane',
                'lead_days' => 21,
                'contact_name' => 'Luca Costa Velvetlane',
                'contract_until' => '2026-12-16',
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        MultiStoreManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Store Manager supply 3 · Freya Moreau Velvetlane · Velvetlane'],
            [
                'supplier_name' => 'Multi Store Manager supply 3 · Freya Moreau Velvetlane · Velvetlane',
                'item_name' => 'Freya Moreau Velvetlane',
                'lead_days' => 26,
                'contact_name' => 'Freya Moreau Velvetlane',
                'contract_until' => '2026-12-17',
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        MultiStoreManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Store Manager supply 4 · Mateo Costa Velvetlane · Velvetlane'],
            [
                'supplier_name' => 'Multi Store Manager supply 4 · Mateo Costa Velvetlane · Velvetlane',
                'item_name' => 'Mateo Costa Velvetlane',
                'lead_days' => 31,
                'contact_name' => 'Mateo Costa Velvetlane',
                'contract_until' => '2026-12-18',
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        MultiStoreManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Store Manager diary 1 · Clara Moreau Velvetlane · Velvetlane'],
            [
                'entry_title' => 'Multi Store Manager diary 1 · Clara Moreau Velvetlane · Velvetlane',
                'happened_on' => '2026-12-15',
                'entry_body' => 'Multi Store Manager diary 1 · Clara Moreau Velvetlane · Velvetlane is a retail row for Velvetlane in Dublin, Ireland. The amount on this row is 361.00 EUR. It belongs on the Diary · Velvetlane book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Clara Moreau Velvetlane',
                'minutes_spent' => 16
            ]
        );
        MultiStoreManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Store Manager diary 2 · Soren Costa Velvetlane · Velvetlane'],
            [
                'entry_title' => 'Multi Store Manager diary 2 · Soren Costa Velvetlane · Velvetlane',
                'happened_on' => '2026-12-16',
                'entry_body' => 'Multi Store Manager diary 2 · Soren Costa Velvetlane · Velvetlane is a retail row for Velvetlane in Dublin, Ireland. The amount on this row is 385.00 EUR. It belongs on the Diary · Velvetlane book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Soren Costa Velvetlane',
                'minutes_spent' => 21
            ]
        );
        MultiStoreManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Store Manager diary 3 · Petra Moreau Velvetlane · Velvetlane'],
            [
                'entry_title' => 'Multi Store Manager diary 3 · Petra Moreau Velvetlane · Velvetlane',
                'happened_on' => '2026-12-17',
                'entry_body' => 'Multi Store Manager diary 3 · Petra Moreau Velvetlane · Velvetlane is a retail row for Velvetlane in Dublin, Ireland. The amount on this row is 409.00 EUR. It belongs on the Diary · Velvetlane book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Petra Moreau Velvetlane',
                'minutes_spent' => 26
            ]
        );
        MultiStoreManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Store Manager diary 4 · Nolan Costa Velvetlane · Velvetlane'],
            [
                'entry_title' => 'Multi Store Manager diary 4 · Nolan Costa Velvetlane · Velvetlane',
                'happened_on' => '2026-12-18',
                'entry_body' => 'Multi Store Manager diary 4 · Nolan Costa Velvetlane · Velvetlane is a retail row for Velvetlane in Dublin, Ireland. The amount on this row is 433.00 EUR. It belongs on the Diary · Velvetlane book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Nolan Costa Velvetlane',
                'minutes_spent' => 31
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-store-manager-open'],
            [
                'title' => 'How Velvetlane opens Multi Store Manager',
                'excerpt' => 'Dublin is where Velvetlane put Multi Store Manager. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Velvetlane in Dublin runs Multi Store Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-store-manager-monday'],
            [
                'title' => 'Multi Store Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Multi Store Manager, then Money · Velvetlane, then Diary · Velvetlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
