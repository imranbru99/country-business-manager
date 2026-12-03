<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CountryBusinessManagerRecord;
use App\Models\CountryBusinessManagerParty;
use App\Models\CountryBusinessManagerCash;
use App\Models\CountryBusinessManagerCrew;
use App\Models\CountryBusinessManagerSupply;
use App\Models\CountryBusinessManagerDiary;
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
                'name' => 'Harborwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000952',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@country-business-manager.test'],
            [
                'name' => 'Amara Mensah Harborwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000009521',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@country-business-manager.test'],
            [
                'name' => 'Chika Nkrumah Harborwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000009522',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborwest',
            'legal_name' => 'Harborwest Country Business Manager',
            'tagline' => 'Country Business Manager in Accra',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '1052 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000952',
            'company_email' => 'hello@country-business-manager.test',
            'whatsapp' => '23300000952',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'HARB-0952',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CountryBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Country Business Manager record 1 · Amara Mensah Harborwest · Harborwest'],
            [
                'job_title' => 'Country Business Manager record 1 · Amara Mensah Harborwest · Harborwest',
                'booked_for' => '2026-12-08 08:15:00',
                'due_on' => '2026-12-08',
                'desk_note' => 'Country Business Manager record 1 · Amara Mensah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3728.00 GHS. It belongs on the Country Business Manager book and is not reused by another application.',
                'reference_code' => 'Accra Reference 1',
                'source_name' => 'Amara Mensah Harborwest'
            ]
        );
        CountryBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Country Business Manager record 2 · Chika Nkrumah Harborwest · Harborwest'],
            [
                'job_title' => 'Country Business Manager record 2 · Chika Nkrumah Harborwest · Harborwest',
                'booked_for' => '2026-12-09 09:15:00',
                'due_on' => '2026-12-09',
                'desk_note' => 'Country Business Manager record 2 · Chika Nkrumah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3752.00 GHS. It belongs on the Country Business Manager book and is not reused by another application.',
                'reference_code' => 'Accra Reference 2',
                'source_name' => 'Chika Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Country Business Manager record 3 · Kwame Mensah Harborwest · Harborwest'],
            [
                'job_title' => 'Country Business Manager record 3 · Kwame Mensah Harborwest · Harborwest',
                'booked_for' => '2026-12-10 10:15:00',
                'due_on' => '2026-12-10',
                'desk_note' => 'Country Business Manager record 3 · Kwame Mensah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3776.00 GHS. It belongs on the Country Business Manager book and is not reused by another application.',
                'reference_code' => 'Accra Reference 3',
                'source_name' => 'Kwame Mensah Harborwest'
            ]
        );
        CountryBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Country Business Manager record 4 · Amina Nkrumah Harborwest · Harborwest'],
            [
                'job_title' => 'Country Business Manager record 4 · Amina Nkrumah Harborwest · Harborwest',
                'booked_for' => '2026-12-11 11:15:00',
                'due_on' => '2026-12-11',
                'desk_note' => 'Country Business Manager record 4 · Amina Nkrumah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3800.00 GHS. It belongs on the Country Business Manager book and is not reused by another application.',
                'reference_code' => 'Accra Reference 4',
                'source_name' => 'Amina Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Country Business Manager party 1 · Jelani Mensah Harborwest · Harborwest'],
            [
                'account_name' => 'Country Business Manager party 1 · Jelani Mensah Harborwest · Harborwest',
                'phone_no' => 'Accra Phone 1',
                'city_name' => 'Jelani Mensah Harborwest',
                'due_on' => '2026-12-08',
                'priority_band' => 'low',
                'handler_name' => 'Jelani Mensah Harborwest'
            ]
        );
        CountryBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Country Business Manager party 2 · Zuri Nkrumah Harborwest · Harborwest'],
            [
                'account_name' => 'Country Business Manager party 2 · Zuri Nkrumah Harborwest · Harborwest',
                'phone_no' => 'Accra Phone 2',
                'city_name' => 'Zuri Nkrumah Harborwest',
                'due_on' => '2026-12-09',
                'priority_band' => 'normal',
                'handler_name' => 'Zuri Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Country Business Manager party 3 · Kofi Mensah Harborwest · Harborwest'],
            [
                'account_name' => 'Country Business Manager party 3 · Kofi Mensah Harborwest · Harborwest',
                'phone_no' => 'Accra Phone 3',
                'city_name' => 'Kofi Mensah Harborwest',
                'due_on' => '2026-12-10',
                'priority_band' => 'high',
                'handler_name' => 'Kofi Mensah Harborwest'
            ]
        );
        CountryBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Country Business Manager party 4 · Ayo Nkrumah Harborwest · Harborwest'],
            [
                'account_name' => 'Country Business Manager party 4 · Ayo Nkrumah Harborwest · Harborwest',
                'phone_no' => 'Accra Phone 4',
                'city_name' => 'Ayo Nkrumah Harborwest',
                'due_on' => '2026-12-11',
                'priority_band' => 'urgent',
                'handler_name' => 'Ayo Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerCash::query()->updateOrCreate(
            ['money_title' => 'Country Business Manager cash 1 · Imani Mensah Harborwest · Harborwest'],
            [
                'money_title' => 'Country Business Manager cash 1 · Imani Mensah Harborwest · Harborwest',
                'payer_name' => 'Imani Mensah Harborwest',
                'due_on' => '2026-12-08',
                'paid_amount' => 3750.00,
                'receipt_sent' => true,
                'late_fee' => 3750.00
            ]
        );
        CountryBusinessManagerCash::query()->updateOrCreate(
            ['money_title' => 'Country Business Manager cash 2 · Thabo Nkrumah Harborwest · Harborwest'],
            [
                'money_title' => 'Country Business Manager cash 2 · Thabo Nkrumah Harborwest · Harborwest',
                'payer_name' => 'Thabo Nkrumah Harborwest',
                'due_on' => '2026-12-09',
                'paid_amount' => 3774.00,
                'receipt_sent' => false,
                'late_fee' => 3774.00
            ]
        );
        CountryBusinessManagerCash::query()->updateOrCreate(
            ['money_title' => 'Country Business Manager cash 3 · Nia Mensah Harborwest · Harborwest'],
            [
                'money_title' => 'Country Business Manager cash 3 · Nia Mensah Harborwest · Harborwest',
                'payer_name' => 'Nia Mensah Harborwest',
                'due_on' => '2026-12-10',
                'paid_amount' => 3798.00,
                'receipt_sent' => true,
                'late_fee' => 3798.00
            ]
        );
        CountryBusinessManagerCash::query()->updateOrCreate(
            ['money_title' => 'Country Business Manager cash 4 · Sefu Nkrumah Harborwest · Harborwest'],
            [
                'money_title' => 'Country Business Manager cash 4 · Sefu Nkrumah Harborwest · Harborwest',
                'payer_name' => 'Sefu Nkrumah Harborwest',
                'due_on' => '2026-12-11',
                'paid_amount' => 3822.00,
                'receipt_sent' => false,
                'late_fee' => 3822.00
            ]
        );
        CountryBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Country Business Manager crew 1 · Amara Mensah Harborwest · Harborwest'],
            [
                'crew_name' => 'Country Business Manager crew 1 · Amara Mensah Harborwest · Harborwest',
                'role_title' => 'Accra Role title 1',
                'phone_no' => 'Accra Phone 1',
                'hired_on' => '2026-12-08',
                'overtime_ok' => true,
                'language_name' => 'Amara Mensah Harborwest'
            ]
        );
        CountryBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Country Business Manager crew 2 · Chika Nkrumah Harborwest · Harborwest'],
            [
                'crew_name' => 'Country Business Manager crew 2 · Chika Nkrumah Harborwest · Harborwest',
                'role_title' => 'Accra Role title 2',
                'phone_no' => 'Accra Phone 2',
                'hired_on' => '2026-12-09',
                'overtime_ok' => false,
                'language_name' => 'Chika Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Country Business Manager crew 3 · Kwame Mensah Harborwest · Harborwest'],
            [
                'crew_name' => 'Country Business Manager crew 3 · Kwame Mensah Harborwest · Harborwest',
                'role_title' => 'Accra Role title 3',
                'phone_no' => 'Accra Phone 3',
                'hired_on' => '2026-12-10',
                'overtime_ok' => true,
                'language_name' => 'Kwame Mensah Harborwest'
            ]
        );
        CountryBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Country Business Manager crew 4 · Amina Nkrumah Harborwest · Harborwest'],
            [
                'crew_name' => 'Country Business Manager crew 4 · Amina Nkrumah Harborwest · Harborwest',
                'role_title' => 'Accra Role title 4',
                'phone_no' => 'Accra Phone 4',
                'hired_on' => '2026-12-11',
                'overtime_ok' => false,
                'language_name' => 'Amina Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Country Business Manager supply 1 · Jelani Mensah Harborwest · Harborwest'],
            [
                'supplier_name' => 'Country Business Manager supply 1 · Jelani Mensah Harborwest · Harborwest',
                'item_name' => 'Jelani Mensah Harborwest',
                'lead_days' => 54,
                'next_delivery' => '2026-12-08',
                'preferred' => true,
                'warehouse_name' => 'Jelani Mensah Harborwest'
            ]
        );
        CountryBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Country Business Manager supply 2 · Zuri Nkrumah Harborwest · Harborwest'],
            [
                'supplier_name' => 'Country Business Manager supply 2 · Zuri Nkrumah Harborwest · Harborwest',
                'item_name' => 'Zuri Nkrumah Harborwest',
                'lead_days' => 59,
                'next_delivery' => '2026-12-09',
                'preferred' => false,
                'warehouse_name' => 'Zuri Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Country Business Manager supply 3 · Kofi Mensah Harborwest · Harborwest'],
            [
                'supplier_name' => 'Country Business Manager supply 3 · Kofi Mensah Harborwest · Harborwest',
                'item_name' => 'Kofi Mensah Harborwest',
                'lead_days' => 64,
                'next_delivery' => '2026-12-10',
                'preferred' => true,
                'warehouse_name' => 'Kofi Mensah Harborwest'
            ]
        );
        CountryBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Country Business Manager supply 4 · Ayo Nkrumah Harborwest · Harborwest'],
            [
                'supplier_name' => 'Country Business Manager supply 4 · Ayo Nkrumah Harborwest · Harborwest',
                'item_name' => 'Ayo Nkrumah Harborwest',
                'lead_days' => 69,
                'next_delivery' => '2026-12-11',
                'preferred' => false,
                'warehouse_name' => 'Ayo Nkrumah Harborwest'
            ]
        );
        CountryBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Country Business Manager diary 1 · Imani Mensah Harborwest · Harborwest'],
            [
                'entry_title' => 'Country Business Manager diary 1 · Imani Mensah Harborwest · Harborwest',
                'happened_on' => '2026-12-08',
                'closed_flag' => true,
                'entry_body' => 'Country Business Manager diary 1 · Imani Mensah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3783.00 GHS. It belongs on the Diary · Harborwest book and is not reused by another application.',
                'attachment_ref' => 'Accra File reference 1',
                'public_flag' => true
            ]
        );
        CountryBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Country Business Manager diary 2 · Thabo Nkrumah Harborwest · Harborwest'],
            [
                'entry_title' => 'Country Business Manager diary 2 · Thabo Nkrumah Harborwest · Harborwest',
                'happened_on' => '2026-12-09',
                'closed_flag' => false,
                'entry_body' => 'Country Business Manager diary 2 · Thabo Nkrumah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3807.00 GHS. It belongs on the Diary · Harborwest book and is not reused by another application.',
                'attachment_ref' => 'Accra File reference 2',
                'public_flag' => false
            ]
        );
        CountryBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Country Business Manager diary 3 · Nia Mensah Harborwest · Harborwest'],
            [
                'entry_title' => 'Country Business Manager diary 3 · Nia Mensah Harborwest · Harborwest',
                'happened_on' => '2026-12-10',
                'closed_flag' => true,
                'entry_body' => 'Country Business Manager diary 3 · Nia Mensah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3831.00 GHS. It belongs on the Diary · Harborwest book and is not reused by another application.',
                'attachment_ref' => 'Accra File reference 3',
                'public_flag' => true
            ]
        );
        CountryBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Country Business Manager diary 4 · Sefu Nkrumah Harborwest · Harborwest'],
            [
                'entry_title' => 'Country Business Manager diary 4 · Sefu Nkrumah Harborwest · Harborwest',
                'happened_on' => '2026-12-11',
                'closed_flag' => false,
                'entry_body' => 'Country Business Manager diary 4 · Sefu Nkrumah Harborwest · Harborwest is a local business row for Harborwest in Accra, Ghana. The amount on this row is 3855.00 GHS. It belongs on the Diary · Harborwest book and is not reused by another application.',
                'attachment_ref' => 'Accra File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'country-business-manager-open'],
            [
                'title' => 'How Harborwest opens Country Business Manager',
                'excerpt' => 'Harborwest in Accra: For local business in Accra, Harborwest uses Country Business Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Harborwest in Accra runs Country Business Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'country-business-manager-monday'],
            [
                'title' => 'Country Business Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Country Business Manager, then Money · Harborwest, then Diary · Harborwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
