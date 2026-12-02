<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerSegmentRetailRecord;
use App\Models\CustomerSegmentRetailParty;
use App\Models\CustomerSegmentRetailCash;
use App\Models\CustomerSegmentRetailCrew;
use App\Models\CustomerSegmentRetailSupply;
use App\Models\CustomerSegmentRetailDiary;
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
                'name' => 'Brightworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000056',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-segment-retail.test'],
            [
                'name' => 'Mateo Pereira Brightworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000000561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-segment-retail.test'],
            [
                'name' => 'Sofia Silva Brightworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000000562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightworks',
            'legal_name' => 'Brightworks Customer Segment Retail',
            'tagline' => 'Customer Segment Retail in Medellin',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '156 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000056',
            'company_email' => 'hello@customer-segment-retail.test',
            'whatsapp' => '5700000056',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'BRIG-0056',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerSegmentRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Segment Retail record 1 · Mateo Pereira Brightworks · Brightworks'],
            [
                'counter_name' => 'Customer Segment Retail record 1 · Mateo Pereira Brightworks · Brightworks',
                'sku_code' => 'Medellin SKU 1',
                'aisle_code' => 'Medellin Aisle 1',
                'taxable_item' => true,
                'window_end' => '2026-12-03 08:15:00',
                'balance_due' => 1104.00
            ]
        );
        CustomerSegmentRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Segment Retail record 2 · Sofia Silva Brightworks · Brightworks'],
            [
                'counter_name' => 'Customer Segment Retail record 2 · Sofia Silva Brightworks · Brightworks',
                'sku_code' => 'Medellin SKU 2',
                'aisle_code' => 'Medellin Aisle 2',
                'taxable_item' => false,
                'window_end' => '2026-12-04 09:15:00',
                'balance_due' => 1128.00
            ]
        );
        CustomerSegmentRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Segment Retail record 3 · Camila Pereira Brightworks · Brightworks'],
            [
                'counter_name' => 'Customer Segment Retail record 3 · Camila Pereira Brightworks · Brightworks',
                'sku_code' => 'Medellin SKU 3',
                'aisle_code' => 'Medellin Aisle 3',
                'taxable_item' => true,
                'window_end' => '2026-12-05 10:15:00',
                'balance_due' => 1152.00
            ]
        );
        CustomerSegmentRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Segment Retail record 4 · Andre Silva Brightworks · Brightworks'],
            [
                'counter_name' => 'Customer Segment Retail record 4 · Andre Silva Brightworks · Brightworks',
                'sku_code' => 'Medellin SKU 4',
                'aisle_code' => 'Medellin Aisle 4',
                'taxable_item' => false,
                'window_end' => '2026-12-06 11:15:00',
                'balance_due' => 1176.00
            ]
        );
        CustomerSegmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Segment Retail party 1 · Lucia Pereira Brightworks · Brightworks'],
            [
                'shopper_name' => 'Customer Segment Retail party 1 · Lucia Pereira Brightworks · Brightworks',
                'loyalty_code' => 'Medellin Loyalty code 1',
                'visit_count' => 58,
                'last_visit_on' => '2026-12-03',
                'contact_name' => 'Lucia Pereira Brightworks',
                'external_ref' => 'Medellin External reference 1'
            ]
        );
        CustomerSegmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Segment Retail party 2 · Diego Silva Brightworks · Brightworks'],
            [
                'shopper_name' => 'Customer Segment Retail party 2 · Diego Silva Brightworks · Brightworks',
                'loyalty_code' => 'Medellin Loyalty code 2',
                'visit_count' => 63,
                'last_visit_on' => '2026-12-04',
                'contact_name' => 'Diego Silva Brightworks',
                'external_ref' => 'Medellin External reference 2'
            ]
        );
        CustomerSegmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Segment Retail party 3 · Valentina Pereira Brightworks · Brightworks'],
            [
                'shopper_name' => 'Customer Segment Retail party 3 · Valentina Pereira Brightworks · Brightworks',
                'loyalty_code' => 'Medellin Loyalty code 3',
                'visit_count' => 68,
                'last_visit_on' => '2026-12-05',
                'contact_name' => 'Valentina Pereira Brightworks',
                'external_ref' => 'Medellin External reference 3'
            ]
        );
        CustomerSegmentRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Segment Retail party 4 · Noah Silva Brightworks · Brightworks'],
            [
                'shopper_name' => 'Customer Segment Retail party 4 · Noah Silva Brightworks · Brightworks',
                'loyalty_code' => 'Medellin Loyalty code 4',
                'visit_count' => 73,
                'last_visit_on' => '2026-12-06',
                'contact_name' => 'Noah Silva Brightworks',
                'external_ref' => 'Medellin External reference 4'
            ]
        );
        CustomerSegmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Retail cash 1 · Isabella Pereira Brightworks · Brightworks'],
            [
                'money_title' => 'Customer Segment Retail cash 1 · Isabella Pereira Brightworks · Brightworks',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'reference_code' => 'Medellin Reference 1',
                'currency_code' => 'Medellin Currency 1',
                'money_note' => 'Customer Segment Retail cash 1 · Isabella Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1126.00 COP. It belongs on the Money · Brightworks book and is not reused by another application.'
            ]
        );
        CustomerSegmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Retail cash 2 · Leo Silva Brightworks · Brightworks'],
            [
                'money_title' => 'Customer Segment Retail cash 2 · Leo Silva Brightworks · Brightworks',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'reference_code' => 'Medellin Reference 2',
                'currency_code' => 'Medellin Currency 2',
                'money_note' => 'Customer Segment Retail cash 2 · Leo Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1150.00 COP. It belongs on the Money · Brightworks book and is not reused by another application.'
            ]
        );
        CustomerSegmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Retail cash 3 · Maya Pereira Brightworks · Brightworks'],
            [
                'money_title' => 'Customer Segment Retail cash 3 · Maya Pereira Brightworks · Brightworks',
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'reference_code' => 'Medellin Reference 3',
                'currency_code' => 'Medellin Currency 3',
                'money_note' => 'Customer Segment Retail cash 3 · Maya Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1174.00 COP. It belongs on the Money · Brightworks book and is not reused by another application.'
            ]
        );
        CustomerSegmentRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Retail cash 4 · Owen Silva Brightworks · Brightworks'],
            [
                'money_title' => 'Customer Segment Retail cash 4 · Owen Silva Brightworks · Brightworks',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'reference_code' => 'Medellin Reference 4',
                'currency_code' => 'Medellin Currency 4',
                'money_note' => 'Customer Segment Retail cash 4 · Owen Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1198.00 COP. It belongs on the Money · Brightworks book and is not reused by another application.'
            ]
        );
        CustomerSegmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Retail crew 1 · Mateo Pereira Brightworks · Brightworks'],
            [
                'crew_name' => 'Customer Segment Retail crew 1 · Mateo Pereira Brightworks · Brightworks',
                'shift_name' => 'open',
                'phone_no' => 'Medellin Phone 1',
                'active_crew' => true,
                'crew_note' => 'Customer Segment Retail crew 1 · Mateo Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1137.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Mateo Pereira Brightworks'
            ]
        );
        CustomerSegmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Retail crew 2 · Sofia Silva Brightworks · Brightworks'],
            [
                'crew_name' => 'Customer Segment Retail crew 2 · Sofia Silva Brightworks · Brightworks',
                'shift_name' => 'mid',
                'phone_no' => 'Medellin Phone 2',
                'active_crew' => false,
                'crew_note' => 'Customer Segment Retail crew 2 · Sofia Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1161.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Sofia Silva Brightworks'
            ]
        );
        CustomerSegmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Retail crew 3 · Camila Pereira Brightworks · Brightworks'],
            [
                'crew_name' => 'Customer Segment Retail crew 3 · Camila Pereira Brightworks · Brightworks',
                'shift_name' => 'close',
                'phone_no' => 'Medellin Phone 3',
                'active_crew' => true,
                'crew_note' => 'Customer Segment Retail crew 3 · Camila Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1185.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Camila Pereira Brightworks'
            ]
        );
        CustomerSegmentRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Retail crew 4 · Andre Silva Brightworks · Brightworks'],
            [
                'crew_name' => 'Customer Segment Retail crew 4 · Andre Silva Brightworks · Brightworks',
                'shift_name' => 'night',
                'phone_no' => 'Medellin Phone 4',
                'active_crew' => false,
                'crew_note' => 'Customer Segment Retail crew 4 · Andre Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1209.00 COP. It belongs on the Crew · Medellin book and is not reused by another application.',
                'language_name' => 'Andre Silva Brightworks'
            ]
        );
        CustomerSegmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Retail supply 1 · Lucia Pereira Brightworks · Brightworks'],
            [
                'supplier_name' => 'Customer Segment Retail supply 1 · Lucia Pereira Brightworks · Brightworks',
                'sku_code' => 'Medellin Supplier SKU 1',
                'lead_days' => 58,
                'contact_name' => 'Lucia Pereira Brightworks',
                'contract_until' => '2026-12-03',
                'tax_number' => 'Medellin Tax number 1'
            ]
        );
        CustomerSegmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Retail supply 2 · Diego Silva Brightworks · Brightworks'],
            [
                'supplier_name' => 'Customer Segment Retail supply 2 · Diego Silva Brightworks · Brightworks',
                'sku_code' => 'Medellin Supplier SKU 2',
                'lead_days' => 63,
                'contact_name' => 'Diego Silva Brightworks',
                'contract_until' => '2026-12-04',
                'tax_number' => 'Medellin Tax number 2'
            ]
        );
        CustomerSegmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Retail supply 3 · Valentina Pereira Brightworks · Brightworks'],
            [
                'supplier_name' => 'Customer Segment Retail supply 3 · Valentina Pereira Brightworks · Brightworks',
                'sku_code' => 'Medellin Supplier SKU 3',
                'lead_days' => 68,
                'contact_name' => 'Valentina Pereira Brightworks',
                'contract_until' => '2026-12-05',
                'tax_number' => 'Medellin Tax number 3'
            ]
        );
        CustomerSegmentRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Retail supply 4 · Noah Silva Brightworks · Brightworks'],
            [
                'supplier_name' => 'Customer Segment Retail supply 4 · Noah Silva Brightworks · Brightworks',
                'sku_code' => 'Medellin Supplier SKU 4',
                'lead_days' => 73,
                'contact_name' => 'Noah Silva Brightworks',
                'contract_until' => '2026-12-06',
                'tax_number' => 'Medellin Tax number 4'
            ]
        );
        CustomerSegmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Retail diary 1 · Isabella Pereira Brightworks · Brightworks'],
            [
                'entry_title' => 'Customer Segment Retail diary 1 · Isabella Pereira Brightworks · Brightworks',
                'happened_at' => '2026-12-03 08:15:00',
                'entry_body' => 'Customer Segment Retail diary 1 · Isabella Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1159.00 COP. It belongs on the Diary · Brightworks book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Isabella Pereira Brightworks',
                'attachment_ref' => 'Medellin File reference 1'
            ]
        );
        CustomerSegmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Retail diary 2 · Leo Silva Brightworks · Brightworks'],
            [
                'entry_title' => 'Customer Segment Retail diary 2 · Leo Silva Brightworks · Brightworks',
                'happened_at' => '2026-12-04 09:15:00',
                'entry_body' => 'Customer Segment Retail diary 2 · Leo Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1183.00 COP. It belongs on the Diary · Brightworks book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Leo Silva Brightworks',
                'attachment_ref' => 'Medellin File reference 2'
            ]
        );
        CustomerSegmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Retail diary 3 · Maya Pereira Brightworks · Brightworks'],
            [
                'entry_title' => 'Customer Segment Retail diary 3 · Maya Pereira Brightworks · Brightworks',
                'happened_at' => '2026-12-05 10:15:00',
                'entry_body' => 'Customer Segment Retail diary 3 · Maya Pereira Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1207.00 COP. It belongs on the Diary · Brightworks book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Maya Pereira Brightworks',
                'attachment_ref' => 'Medellin File reference 3'
            ]
        );
        CustomerSegmentRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Retail diary 4 · Owen Silva Brightworks · Brightworks'],
            [
                'entry_title' => 'Customer Segment Retail diary 4 · Owen Silva Brightworks · Brightworks',
                'happened_at' => '2026-12-06 11:15:00',
                'entry_body' => 'Customer Segment Retail diary 4 · Owen Silva Brightworks · Brightworks is a retail row for Brightworks in Medellin, Colombia. The amount on this row is 1231.00 COP. It belongs on the Diary · Brightworks book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Owen Silva Brightworks',
                'attachment_ref' => 'Medellin File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-segment-retail-open'],
            [
                'title' => 'How Brightworks opens Customer Segment Retail',
                'excerpt' => 'Brightworks in Medellin: For retail in Medellin, Brightworks uses Customer Segment Retail instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Brightworks in Medellin runs Customer Segment Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-segment-retail-monday'],
            [
                'title' => 'Customer Segment Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Customer Segment Retail, then Money · Brightworks, then Diary · Brightworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
