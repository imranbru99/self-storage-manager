<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SelfStorageManagerRecord;
use App\Models\SelfStorageManagerParty;
use App\Models\SelfStorageManagerCash;
use App\Models\SelfStorageManagerCrew;
use App\Models\SelfStorageManagerSupply;
use App\Models\SelfStorageManagerDiary;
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
                'name' => 'Kindredhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000876',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@self-storage-manager.test'],
            [
                'name' => 'Amina Khan Kindredhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000008761',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@self-storage-manager.test'],
            [
                'name' => 'Yusuf Rahman Kindredhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000008762',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredhall',
            'legal_name' => 'Kindredhall Self Storage Manager',
            'tagline' => 'Self Storage Manager in Mumbai',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '976 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000876',
            'company_email' => 'hello@self-storage-manager.test',
            'whatsapp' => '9100000876',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'KIND-0876',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SelfStorageManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Self Storage Manager record 1 · Amina Khan Kindredhall · Kindredhall'],
            [
                'job_title' => 'Self Storage Manager record 1 · Amina Khan Kindredhall · Kindredhall',
                'booked_for' => '2026-12-13 08:15:00',
                'charge_amt' => 2284.00,
                'desk_note' => 'Self Storage Manager record 1 · Amina Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2284.00 INR. It belongs on the Self Storage Manager book and is not reused by another application.',
                'priority_band' => 'low',
                'money_amount' => 2284.00
            ]
        );
        SelfStorageManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Self Storage Manager record 2 · Yusuf Rahman Kindredhall · Kindredhall'],
            [
                'job_title' => 'Self Storage Manager record 2 · Yusuf Rahman Kindredhall · Kindredhall',
                'booked_for' => '2026-12-14 09:15:00',
                'charge_amt' => 2308.00,
                'desk_note' => 'Self Storage Manager record 2 · Yusuf Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2308.00 INR. It belongs on the Self Storage Manager book and is not reused by another application.',
                'priority_band' => 'normal',
                'money_amount' => 2308.00
            ]
        );
        SelfStorageManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Self Storage Manager record 3 · Noor Khan Kindredhall · Kindredhall'],
            [
                'job_title' => 'Self Storage Manager record 3 · Noor Khan Kindredhall · Kindredhall',
                'booked_for' => '2026-12-15 10:15:00',
                'charge_amt' => 2332.00,
                'desk_note' => 'Self Storage Manager record 3 · Noor Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2332.00 INR. It belongs on the Self Storage Manager book and is not reused by another application.',
                'priority_band' => 'high',
                'money_amount' => 2332.00
            ]
        );
        SelfStorageManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Self Storage Manager record 4 · Farid Rahman Kindredhall · Kindredhall'],
            [
                'job_title' => 'Self Storage Manager record 4 · Farid Rahman Kindredhall · Kindredhall',
                'booked_for' => '2026-12-16 11:15:00',
                'charge_amt' => 2356.00,
                'desk_note' => 'Self Storage Manager record 4 · Farid Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2356.00 INR. It belongs on the Self Storage Manager book and is not reused by another application.',
                'priority_band' => 'urgent',
                'money_amount' => 2356.00
            ]
        );
        SelfStorageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Self Storage Manager party 1 · Hana Khan Kindredhall · Kindredhall'],
            [
                'account_name' => 'Self Storage Manager party 1 · Hana Khan Kindredhall · Kindredhall',
                'phone_no' => 'Mumbai Phone 1',
                'city_name' => 'Hana Khan Kindredhall',
                'open_balance' => 2295.00,
                'account_note' => 'Self Storage Manager party 1 · Hana Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2295.00 INR. It belongs on the Accounts · Self Storage Manager book and is not reused by another application.',
                'balance_due' => 2295.00
            ]
        );
        SelfStorageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Self Storage Manager party 2 · Imran Rahman Kindredhall · Kindredhall'],
            [
                'account_name' => 'Self Storage Manager party 2 · Imran Rahman Kindredhall · Kindredhall',
                'phone_no' => 'Mumbai Phone 2',
                'city_name' => 'Imran Rahman Kindredhall',
                'open_balance' => 2319.00,
                'account_note' => 'Self Storage Manager party 2 · Imran Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2319.00 INR. It belongs on the Accounts · Self Storage Manager book and is not reused by another application.',
                'balance_due' => 2319.00
            ]
        );
        SelfStorageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Self Storage Manager party 3 · Sadia Khan Kindredhall · Kindredhall'],
            [
                'account_name' => 'Self Storage Manager party 3 · Sadia Khan Kindredhall · Kindredhall',
                'phone_no' => 'Mumbai Phone 3',
                'city_name' => 'Sadia Khan Kindredhall',
                'open_balance' => 2343.00,
                'account_note' => 'Self Storage Manager party 3 · Sadia Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2343.00 INR. It belongs on the Accounts · Self Storage Manager book and is not reused by another application.',
                'balance_due' => 2343.00
            ]
        );
        SelfStorageManagerParty::query()->updateOrCreate(
            ['account_name' => 'Self Storage Manager party 4 · Rahim Rahman Kindredhall · Kindredhall'],
            [
                'account_name' => 'Self Storage Manager party 4 · Rahim Rahman Kindredhall · Kindredhall',
                'phone_no' => 'Mumbai Phone 4',
                'city_name' => 'Rahim Rahman Kindredhall',
                'open_balance' => 2367.00,
                'account_note' => 'Self Storage Manager party 4 · Rahim Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2367.00 INR. It belongs on the Accounts · Self Storage Manager book and is not reused by another application.',
                'balance_due' => 2367.00
            ]
        );
        SelfStorageManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Self Storage Manager cash 1 · Lamia Khan Kindredhall · Kindredhall'],
            [
                'currency_code' => 'Self Storage Manager cash 1 · Lamia Khan Kindredhall · Kindredhall',
                'money_note' => 'Self Storage Manager cash 1 · Lamia Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2306.00 INR. It belongs on the Money · Kindredhall book and is not reused by another application.',
                'net_amount' => 2306.00,
                'tax_amount' => 2306.00,
                'paid_amount' => 2306.00,
                'money_state' => 'draft'
            ]
        );
        SelfStorageManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Self Storage Manager cash 2 · Kabir Rahman Kindredhall · Kindredhall'],
            [
                'currency_code' => 'Self Storage Manager cash 2 · Kabir Rahman Kindredhall · Kindredhall',
                'money_note' => 'Self Storage Manager cash 2 · Kabir Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2330.00 INR. It belongs on the Money · Kindredhall book and is not reused by another application.',
                'net_amount' => 2330.00,
                'tax_amount' => 2330.00,
                'paid_amount' => 2330.00,
                'money_state' => 'sent'
            ]
        );
        SelfStorageManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Self Storage Manager cash 3 · Nusrat Khan Kindredhall · Kindredhall'],
            [
                'currency_code' => 'Self Storage Manager cash 3 · Nusrat Khan Kindredhall · Kindredhall',
                'money_note' => 'Self Storage Manager cash 3 · Nusrat Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2354.00 INR. It belongs on the Money · Kindredhall book and is not reused by another application.',
                'net_amount' => 2354.00,
                'tax_amount' => 2354.00,
                'paid_amount' => 2354.00,
                'money_state' => 'partial'
            ]
        );
        SelfStorageManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Self Storage Manager cash 4 · Tariq Rahman Kindredhall · Kindredhall'],
            [
                'currency_code' => 'Self Storage Manager cash 4 · Tariq Rahman Kindredhall · Kindredhall',
                'money_note' => 'Self Storage Manager cash 4 · Tariq Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2378.00 INR. It belongs on the Money · Kindredhall book and is not reused by another application.',
                'net_amount' => 2378.00,
                'tax_amount' => 2378.00,
                'paid_amount' => 2378.00,
                'money_state' => 'paid'
            ]
        );
        SelfStorageManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Self Storage Manager crew 1 · Amina Khan Kindredhall · Kindredhall'],
            [
                'phone_no' => 'Self Storage Manager crew 1 · Amina Khan Kindredhall · Kindredhall',
                'hired_on' => '2026-12-13',
                'skill_name' => 'Amina Khan Kindredhall',
                'review_on' => '2026-12-13',
                'overtime_ok' => true,
                'crew_note' => 'Self Storage Manager crew 1 · Amina Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2317.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        SelfStorageManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Self Storage Manager crew 2 · Yusuf Rahman Kindredhall · Kindredhall'],
            [
                'phone_no' => 'Self Storage Manager crew 2 · Yusuf Rahman Kindredhall · Kindredhall',
                'hired_on' => '2026-12-14',
                'skill_name' => 'Yusuf Rahman Kindredhall',
                'review_on' => '2026-12-14',
                'overtime_ok' => false,
                'crew_note' => 'Self Storage Manager crew 2 · Yusuf Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2341.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        SelfStorageManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Self Storage Manager crew 3 · Noor Khan Kindredhall · Kindredhall'],
            [
                'phone_no' => 'Self Storage Manager crew 3 · Noor Khan Kindredhall · Kindredhall',
                'hired_on' => '2026-12-15',
                'skill_name' => 'Noor Khan Kindredhall',
                'review_on' => '2026-12-15',
                'overtime_ok' => true,
                'crew_note' => 'Self Storage Manager crew 3 · Noor Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2365.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        SelfStorageManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Self Storage Manager crew 4 · Farid Rahman Kindredhall · Kindredhall'],
            [
                'phone_no' => 'Self Storage Manager crew 4 · Farid Rahman Kindredhall · Kindredhall',
                'hired_on' => '2026-12-16',
                'skill_name' => 'Farid Rahman Kindredhall',
                'review_on' => '2026-12-16',
                'overtime_ok' => false,
                'crew_note' => 'Self Storage Manager crew 4 · Farid Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2389.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        SelfStorageManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Self Storage Manager supply 1 · Hana Khan Kindredhall · Kindredhall'],
            [
                'warehouse_name' => 'Self Storage Manager supply 1 · Hana Khan Kindredhall · Kindredhall',
                'currency_code' => 'Mumbai Currency 1',
                'last_cost' => 2328.00,
                'next_delivery' => '2026-12-13',
                'min_order' => 68,
                'contract_until' => '2026-12-13'
            ]
        );
        SelfStorageManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Self Storage Manager supply 2 · Imran Rahman Kindredhall · Kindredhall'],
            [
                'warehouse_name' => 'Self Storage Manager supply 2 · Imran Rahman Kindredhall · Kindredhall',
                'currency_code' => 'Mumbai Currency 2',
                'last_cost' => 2352.00,
                'next_delivery' => '2026-12-14',
                'min_order' => 73,
                'contract_until' => '2026-12-14'
            ]
        );
        SelfStorageManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Self Storage Manager supply 3 · Sadia Khan Kindredhall · Kindredhall'],
            [
                'warehouse_name' => 'Self Storage Manager supply 3 · Sadia Khan Kindredhall · Kindredhall',
                'currency_code' => 'Mumbai Currency 3',
                'last_cost' => 2376.00,
                'next_delivery' => '2026-12-15',
                'min_order' => 78,
                'contract_until' => '2026-12-15'
            ]
        );
        SelfStorageManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Self Storage Manager supply 4 · Rahim Rahman Kindredhall · Kindredhall'],
            [
                'warehouse_name' => 'Self Storage Manager supply 4 · Rahim Rahman Kindredhall · Kindredhall',
                'currency_code' => 'Mumbai Currency 4',
                'last_cost' => 2400.00,
                'next_delivery' => '2026-12-16',
                'min_order' => 83,
                'contract_until' => '2026-12-16'
            ]
        );
        SelfStorageManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Self Storage Manager diary 1 · Lamia Khan Kindredhall · Kindredhall'],
            [
                'location_name' => 'Self Storage Manager diary 1 · Lamia Khan Kindredhall · Kindredhall',
                'severity' => 'info',
                'minutes_spent' => 68,
                'cost_impact' => 2339.00,
                'next_step' => 'Mumbai Next step 1',
                'diary_note' => 'Self Storage Manager diary 1 · Lamia Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2339.00 INR. It belongs on the Diary · Kindredhall book and is not reused by another application.'
            ]
        );
        SelfStorageManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Self Storage Manager diary 2 · Kabir Rahman Kindredhall · Kindredhall'],
            [
                'location_name' => 'Self Storage Manager diary 2 · Kabir Rahman Kindredhall · Kindredhall',
                'severity' => 'watch',
                'minutes_spent' => 73,
                'cost_impact' => 2363.00,
                'next_step' => 'Mumbai Next step 2',
                'diary_note' => 'Self Storage Manager diary 2 · Kabir Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2363.00 INR. It belongs on the Diary · Kindredhall book and is not reused by another application.'
            ]
        );
        SelfStorageManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Self Storage Manager diary 3 · Nusrat Khan Kindredhall · Kindredhall'],
            [
                'location_name' => 'Self Storage Manager diary 3 · Nusrat Khan Kindredhall · Kindredhall',
                'severity' => 'act',
                'minutes_spent' => 78,
                'cost_impact' => 2387.00,
                'next_step' => 'Mumbai Next step 3',
                'diary_note' => 'Self Storage Manager diary 3 · Nusrat Khan Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2387.00 INR. It belongs on the Diary · Kindredhall book and is not reused by another application.'
            ]
        );
        SelfStorageManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Self Storage Manager diary 4 · Tariq Rahman Kindredhall · Kindredhall'],
            [
                'location_name' => 'Self Storage Manager diary 4 · Tariq Rahman Kindredhall · Kindredhall',
                'severity' => 'stop',
                'minutes_spent' => 83,
                'cost_impact' => 2411.00,
                'next_step' => 'Mumbai Next step 4',
                'diary_note' => 'Self Storage Manager diary 4 · Tariq Rahman Kindredhall · Kindredhall is a local business row for Kindredhall in Mumbai, India. The amount on this row is 2411.00 INR. It belongs on the Diary · Kindredhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'self-storage-manager-open'],
            [
                'title' => 'How Kindredhall opens Self Storage Manager',
                'excerpt' => 'Self Storage Manager at Kindredhall is how a Mumbai desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Kindredhall in Mumbai runs Self Storage Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'self-storage-manager-monday'],
            [
                'title' => 'Self Storage Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Self Storage Manager, then Money · Kindredhall, then Diary · Kindredhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
