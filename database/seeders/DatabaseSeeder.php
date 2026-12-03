<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportComplianceRecord;
use App\Models\TransportComplianceParty;
use App\Models\TransportComplianceCash;
use App\Models\TransportComplianceCrew;
use App\Models\TransportComplianceSupply;
use App\Models\TransportComplianceDiary;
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
                'name' => 'Primeline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000467',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-compliance.test'],
            [
                'name' => 'Mateo Almeida Primeline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000004671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-compliance.test'],
            [
                'name' => 'Sofia Costa Primeline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000004672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primeline',
            'legal_name' => 'Primeline Transport Compliance',
            'tagline' => 'Transport Compliance in Toronto',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '567 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000467',
            'company_email' => 'hello@transport-compliance.test',
            'whatsapp' => '100000467',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'PRIM-0467',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Transport Compliance record 1 · Mateo Almeida Primeline · Primeline'],
            [
                'control_name' => 'Transport Compliance record 1 · Mateo Almeida Primeline · Primeline',
                'rule_ref' => 'Toronto Rule reference 1',
                'next_due' => '2026-12-09',
                'departed_at' => '2026-12-09 08:15:00',
                'delivered' => true,
                'quantity_count' => 19
            ]
        );
        TransportComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Transport Compliance record 2 · Sofia Costa Primeline · Primeline'],
            [
                'control_name' => 'Transport Compliance record 2 · Sofia Costa Primeline · Primeline',
                'rule_ref' => 'Toronto Rule reference 2',
                'next_due' => '2026-12-10',
                'departed_at' => '2026-12-10 09:15:00',
                'delivered' => false,
                'quantity_count' => 24
            ]
        );
        TransportComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Transport Compliance record 3 · Camila Almeida Primeline · Primeline'],
            [
                'control_name' => 'Transport Compliance record 3 · Camila Almeida Primeline · Primeline',
                'rule_ref' => 'Toronto Rule reference 3',
                'next_due' => '2026-12-11',
                'departed_at' => '2026-12-11 10:15:00',
                'delivered' => true,
                'quantity_count' => 29
            ]
        );
        TransportComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Transport Compliance record 4 · Andre Costa Primeline · Primeline'],
            [
                'control_name' => 'Transport Compliance record 4 · Andre Costa Primeline · Primeline',
                'rule_ref' => 'Toronto Rule reference 4',
                'next_due' => '2026-12-12',
                'departed_at' => '2026-12-12 11:15:00',
                'delivered' => false,
                'quantity_count' => 34
            ]
        );
        TransportComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Transport Compliance party 1 · Lucia Almeida Primeline · Primeline'],
            [
                'account_name' => 'Transport Compliance party 1 · Lucia Almeida Primeline · Primeline',
                'contact_name' => 'Lucia Almeida Primeline',
                'credit_ok' => true,
                'owner_name' => 'Lucia Almeida Primeline',
                'channel_name' => 'Lucia Almeida Primeline',
                'external_ref' => 'Toronto External reference 1'
            ]
        );
        TransportComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Transport Compliance party 2 · Diego Costa Primeline · Primeline'],
            [
                'account_name' => 'Transport Compliance party 2 · Diego Costa Primeline · Primeline',
                'contact_name' => 'Diego Costa Primeline',
                'credit_ok' => false,
                'owner_name' => 'Diego Costa Primeline',
                'channel_name' => 'Diego Costa Primeline',
                'external_ref' => 'Toronto External reference 2'
            ]
        );
        TransportComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Transport Compliance party 3 · Valentina Almeida Primeline · Primeline'],
            [
                'account_name' => 'Transport Compliance party 3 · Valentina Almeida Primeline · Primeline',
                'contact_name' => 'Valentina Almeida Primeline',
                'credit_ok' => true,
                'owner_name' => 'Valentina Almeida Primeline',
                'channel_name' => 'Valentina Almeida Primeline',
                'external_ref' => 'Toronto External reference 3'
            ]
        );
        TransportComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Transport Compliance party 4 · Noah Costa Primeline · Primeline'],
            [
                'account_name' => 'Transport Compliance party 4 · Noah Costa Primeline · Primeline',
                'contact_name' => 'Noah Costa Primeline',
                'credit_ok' => false,
                'owner_name' => 'Noah Costa Primeline',
                'channel_name' => 'Noah Costa Primeline',
                'external_ref' => 'Toronto External reference 4'
            ]
        );
        TransportComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Transport Compliance cash 1 · Isabella Almeida Primeline · Primeline'],
            [
                'money_title' => 'Transport Compliance cash 1 · Isabella Almeida Primeline · Primeline',
                'payer_name' => 'Isabella Almeida Primeline',
                'issued_on' => '2026-12-09',
                'paid_amount' => 4135.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        TransportComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Transport Compliance cash 2 · Leo Costa Primeline · Primeline'],
            [
                'money_title' => 'Transport Compliance cash 2 · Leo Costa Primeline · Primeline',
                'payer_name' => 'Leo Costa Primeline',
                'issued_on' => '2026-12-10',
                'paid_amount' => 4159.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        TransportComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Transport Compliance cash 3 · Maya Almeida Primeline · Primeline'],
            [
                'money_title' => 'Transport Compliance cash 3 · Maya Almeida Primeline · Primeline',
                'payer_name' => 'Maya Almeida Primeline',
                'issued_on' => '2026-12-11',
                'paid_amount' => 4183.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        TransportComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Transport Compliance cash 4 · Owen Costa Primeline · Primeline'],
            [
                'money_title' => 'Transport Compliance cash 4 · Owen Costa Primeline · Primeline',
                'payer_name' => 'Owen Costa Primeline',
                'issued_on' => '2026-12-12',
                'paid_amount' => 4207.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        TransportComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Compliance crew 1 · Mateo Almeida Primeline · Primeline'],
            [
                'crew_name' => 'Transport Compliance crew 1 · Mateo Almeida Primeline · Primeline',
                'role_title' => 'Toronto Role title 1',
                'hourly_rate' => 4146.00,
                'phone_no' => 'Toronto Phone 1',
                'active_crew' => true,
                'review_on' => '2026-12-09'
            ]
        );
        TransportComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Compliance crew 2 · Sofia Costa Primeline · Primeline'],
            [
                'crew_name' => 'Transport Compliance crew 2 · Sofia Costa Primeline · Primeline',
                'role_title' => 'Toronto Role title 2',
                'hourly_rate' => 4170.00,
                'phone_no' => 'Toronto Phone 2',
                'active_crew' => false,
                'review_on' => '2026-12-10'
            ]
        );
        TransportComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Compliance crew 3 · Camila Almeida Primeline · Primeline'],
            [
                'crew_name' => 'Transport Compliance crew 3 · Camila Almeida Primeline · Primeline',
                'role_title' => 'Toronto Role title 3',
                'hourly_rate' => 4194.00,
                'phone_no' => 'Toronto Phone 3',
                'active_crew' => true,
                'review_on' => '2026-12-11'
            ]
        );
        TransportComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Compliance crew 4 · Andre Costa Primeline · Primeline'],
            [
                'crew_name' => 'Transport Compliance crew 4 · Andre Costa Primeline · Primeline',
                'role_title' => 'Toronto Role title 4',
                'hourly_rate' => 4218.00,
                'phone_no' => 'Toronto Phone 4',
                'active_crew' => false,
                'review_on' => '2026-12-12'
            ]
        );
        TransportComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Compliance supply 1 · Lucia Almeida Primeline · Primeline'],
            [
                'supplier_name' => 'Transport Compliance supply 1 · Lucia Almeida Primeline · Primeline',
                'item_name' => 'Lucia Almeida Primeline',
                'pack_qty' => 19,
                'preferred' => true,
                'contract_until' => '2026-12-09',
                'tax_number' => 'Toronto Tax number 1'
            ]
        );
        TransportComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Compliance supply 2 · Diego Costa Primeline · Primeline'],
            [
                'supplier_name' => 'Transport Compliance supply 2 · Diego Costa Primeline · Primeline',
                'item_name' => 'Diego Costa Primeline',
                'pack_qty' => 24,
                'preferred' => false,
                'contract_until' => '2026-12-10',
                'tax_number' => 'Toronto Tax number 2'
            ]
        );
        TransportComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Compliance supply 3 · Valentina Almeida Primeline · Primeline'],
            [
                'supplier_name' => 'Transport Compliance supply 3 · Valentina Almeida Primeline · Primeline',
                'item_name' => 'Valentina Almeida Primeline',
                'pack_qty' => 29,
                'preferred' => true,
                'contract_until' => '2026-12-11',
                'tax_number' => 'Toronto Tax number 3'
            ]
        );
        TransportComplianceSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Compliance supply 4 · Noah Costa Primeline · Primeline'],
            [
                'supplier_name' => 'Transport Compliance supply 4 · Noah Costa Primeline · Primeline',
                'item_name' => 'Noah Costa Primeline',
                'pack_qty' => 34,
                'preferred' => false,
                'contract_until' => '2026-12-12',
                'tax_number' => 'Toronto Tax number 4'
            ]
        );
        TransportComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Compliance diary 1 · Isabella Almeida Primeline · Primeline'],
            [
                'entry_title' => 'Transport Compliance diary 1 · Isabella Almeida Primeline · Primeline',
                'happened_on' => '2026-12-09',
                'location_name' => 'Isabella Almeida Primeline',
                'closed_flag' => true,
                'witness_name' => 'Isabella Almeida Primeline',
                'public_flag' => true
            ]
        );
        TransportComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Compliance diary 2 · Leo Costa Primeline · Primeline'],
            [
                'entry_title' => 'Transport Compliance diary 2 · Leo Costa Primeline · Primeline',
                'happened_on' => '2026-12-10',
                'location_name' => 'Leo Costa Primeline',
                'closed_flag' => false,
                'witness_name' => 'Leo Costa Primeline',
                'public_flag' => false
            ]
        );
        TransportComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Compliance diary 3 · Maya Almeida Primeline · Primeline'],
            [
                'entry_title' => 'Transport Compliance diary 3 · Maya Almeida Primeline · Primeline',
                'happened_on' => '2026-12-11',
                'location_name' => 'Maya Almeida Primeline',
                'closed_flag' => true,
                'witness_name' => 'Maya Almeida Primeline',
                'public_flag' => true
            ]
        );
        TransportComplianceDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Compliance diary 4 · Owen Costa Primeline · Primeline'],
            [
                'entry_title' => 'Transport Compliance diary 4 · Owen Costa Primeline · Primeline',
                'happened_on' => '2026-12-12',
                'location_name' => 'Owen Costa Primeline',
                'closed_flag' => false,
                'witness_name' => 'Owen Costa Primeline',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-compliance-open'],
            [
                'title' => 'How Primeline opens Transport Compliance',
                'excerpt' => 'Primeline keeps Transport Compliance on one screen so a transport team in Toronto can see jobs, stock, and cash together.',
                'body' => 'Primeline in Toronto runs Transport Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-compliance-monday'],
            [
                'title' => 'Transport Compliance Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Compliance, then Money · Primeline, then Diary · Primeline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
