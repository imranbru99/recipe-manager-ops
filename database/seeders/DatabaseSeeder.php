<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RecipeManagerOpsRecord;
use App\Models\RecipeManagerOpsParty;
use App\Models\RecipeManagerOpsCash;
use App\Models\RecipeManagerOpsCrew;
use App\Models\RecipeManagerOpsSupply;
use App\Models\RecipeManagerOpsDiary;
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
                'name' => 'Civicdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000118',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@recipe-manager-ops.test'],
            [
                'name' => 'Omar Khan Civicdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000001181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@recipe-manager-ops.test'],
            [
                'name' => 'Layla Nasser Civicdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000001182',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicdesk',
            'legal_name' => 'Civicdesk Recipe Manager',
            'tagline' => 'Recipe Manager in Riyadh',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '218 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000118',
            'company_email' => 'hello@recipe-manager-ops.test',
            'whatsapp' => '96600000118',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'CIVI-0118',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RecipeManagerOpsRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Manager record 1 · Omar Khan Civicdesk · Civicdesk'],
            [
                'recipe_name' => 'Recipe Manager record 1 · Omar Khan Civicdesk · Civicdesk',
                'portion_count' => 30,
                'food_cost' => 2282.00,
                'approved_dish' => true,
                'pass_note' => 'Recipe Manager record 1 · Omar Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2282.00 SAR. It belongs on the Recipe Manager book and is not reused by another application.',
                'sequence_no' => 30
            ]
        );
        RecipeManagerOpsRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Manager record 2 · Layla Nasser Civicdesk · Civicdesk'],
            [
                'recipe_name' => 'Recipe Manager record 2 · Layla Nasser Civicdesk · Civicdesk',
                'portion_count' => 35,
                'food_cost' => 2306.00,
                'approved_dish' => false,
                'pass_note' => 'Recipe Manager record 2 · Layla Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2306.00 SAR. It belongs on the Recipe Manager book and is not reused by another application.',
                'sequence_no' => 35
            ]
        );
        RecipeManagerOpsRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Manager record 3 · Hassan Khan Civicdesk · Civicdesk'],
            [
                'recipe_name' => 'Recipe Manager record 3 · Hassan Khan Civicdesk · Civicdesk',
                'portion_count' => 40,
                'food_cost' => 2330.00,
                'approved_dish' => true,
                'pass_note' => 'Recipe Manager record 3 · Hassan Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2330.00 SAR. It belongs on the Recipe Manager book and is not reused by another application.',
                'sequence_no' => 40
            ]
        );
        RecipeManagerOpsRecord::query()->updateOrCreate(
            ['recipe_name' => 'Recipe Manager record 4 · Yara Nasser Civicdesk · Civicdesk'],
            [
                'recipe_name' => 'Recipe Manager record 4 · Yara Nasser Civicdesk · Civicdesk',
                'portion_count' => 45,
                'food_cost' => 2354.00,
                'approved_dish' => false,
                'pass_note' => 'Recipe Manager record 4 · Yara Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2354.00 SAR. It belongs on the Recipe Manager book and is not reused by another application.',
                'sequence_no' => 45
            ]
        );
        RecipeManagerOpsParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Manager party 1 · Karim Khan Civicdesk · Civicdesk'],
            [
                'guest_name' => 'Recipe Manager party 1 · Karim Khan Civicdesk · Civicdesk',
                'favourite_dish' => 'Riyadh Favourite dish 1',
                'cover_count' => 30,
                'guest_note' => 'Recipe Manager party 1 · Karim Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2293.00 SAR. It belongs on the Accounts · Recipe Manager book and is not reused by another application.',
                'money_amount' => 2293.00,
                'external_ref' => 'Riyadh External reference 1'
            ]
        );
        RecipeManagerOpsParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Manager party 2 · Hiba Nasser Civicdesk · Civicdesk'],
            [
                'guest_name' => 'Recipe Manager party 2 · Hiba Nasser Civicdesk · Civicdesk',
                'favourite_dish' => 'Riyadh Favourite dish 2',
                'cover_count' => 35,
                'guest_note' => 'Recipe Manager party 2 · Hiba Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2317.00 SAR. It belongs on the Accounts · Recipe Manager book and is not reused by another application.',
                'money_amount' => 2317.00,
                'external_ref' => 'Riyadh External reference 2'
            ]
        );
        RecipeManagerOpsParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Manager party 3 · Samir Khan Civicdesk · Civicdesk'],
            [
                'guest_name' => 'Recipe Manager party 3 · Samir Khan Civicdesk · Civicdesk',
                'favourite_dish' => 'Riyadh Favourite dish 3',
                'cover_count' => 40,
                'guest_note' => 'Recipe Manager party 3 · Samir Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2341.00 SAR. It belongs on the Accounts · Recipe Manager book and is not reused by another application.',
                'money_amount' => 2341.00,
                'external_ref' => 'Riyadh External reference 3'
            ]
        );
        RecipeManagerOpsParty::query()->updateOrCreate(
            ['guest_name' => 'Recipe Manager party 4 · Dina Nasser Civicdesk · Civicdesk'],
            [
                'guest_name' => 'Recipe Manager party 4 · Dina Nasser Civicdesk · Civicdesk',
                'favourite_dish' => 'Riyadh Favourite dish 4',
                'cover_count' => 45,
                'guest_note' => 'Recipe Manager party 4 · Dina Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2365.00 SAR. It belongs on the Accounts · Recipe Manager book and is not reused by another application.',
                'money_amount' => 2365.00,
                'external_ref' => 'Riyadh External reference 4'
            ]
        );
        RecipeManagerOpsCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Manager cash 1 · Rashid Khan Civicdesk · Civicdesk'],
            [
                'money_title' => 'Recipe Manager cash 1 · Rashid Khan Civicdesk · Civicdesk',
                'net_amount' => 2304.00,
                'tax_amount' => 2304.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'late_fee' => 2304.00
            ]
        );
        RecipeManagerOpsCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Manager cash 2 · Salma Nasser Civicdesk · Civicdesk'],
            [
                'money_title' => 'Recipe Manager cash 2 · Salma Nasser Civicdesk · Civicdesk',
                'net_amount' => 2328.00,
                'tax_amount' => 2328.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'late_fee' => 2328.00
            ]
        );
        RecipeManagerOpsCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Manager cash 3 · Farid Khan Civicdesk · Civicdesk'],
            [
                'money_title' => 'Recipe Manager cash 3 · Farid Khan Civicdesk · Civicdesk',
                'net_amount' => 2352.00,
                'tax_amount' => 2352.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'late_fee' => 2352.00
            ]
        );
        RecipeManagerOpsCash::query()->updateOrCreate(
            ['money_title' => 'Recipe Manager cash 4 · Amira Nasser Civicdesk · Civicdesk'],
            [
                'money_title' => 'Recipe Manager cash 4 · Amira Nasser Civicdesk · Civicdesk',
                'net_amount' => 2376.00,
                'tax_amount' => 2376.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'late_fee' => 2376.00
            ]
        );
        RecipeManagerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Manager crew 1 · Omar Khan Civicdesk · Civicdesk'],
            [
                'crew_name' => 'Recipe Manager crew 1 · Omar Khan Civicdesk · Civicdesk',
                'phone_no' => 'Riyadh Phone 1',
                'hours_week' => 30,
                'skill_name' => 'Omar Khan Civicdesk',
                'review_on' => '2026-12-11',
                'crew_note' => 'Recipe Manager crew 1 · Omar Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2315.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Manager crew 2 · Layla Nasser Civicdesk · Civicdesk'],
            [
                'crew_name' => 'Recipe Manager crew 2 · Layla Nasser Civicdesk · Civicdesk',
                'phone_no' => 'Riyadh Phone 2',
                'hours_week' => 35,
                'skill_name' => 'Layla Nasser Civicdesk',
                'review_on' => '2026-12-12',
                'crew_note' => 'Recipe Manager crew 2 · Layla Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2339.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Manager crew 3 · Hassan Khan Civicdesk · Civicdesk'],
            [
                'crew_name' => 'Recipe Manager crew 3 · Hassan Khan Civicdesk · Civicdesk',
                'phone_no' => 'Riyadh Phone 3',
                'hours_week' => 40,
                'skill_name' => 'Hassan Khan Civicdesk',
                'review_on' => '2026-12-13',
                'crew_note' => 'Recipe Manager crew 3 · Hassan Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2363.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Recipe Manager crew 4 · Yara Nasser Civicdesk · Civicdesk'],
            [
                'crew_name' => 'Recipe Manager crew 4 · Yara Nasser Civicdesk · Civicdesk',
                'phone_no' => 'Riyadh Phone 4',
                'hours_week' => 45,
                'skill_name' => 'Yara Nasser Civicdesk',
                'review_on' => '2026-12-14',
                'crew_note' => 'Recipe Manager crew 4 · Yara Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2387.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Manager supply 1 · Karim Khan Civicdesk · Civicdesk'],
            [
                'supplier_name' => 'Recipe Manager supply 1 · Karim Khan Civicdesk · Civicdesk',
                'last_cost' => 2326.00,
                'min_order' => 30,
                'contract_until' => '2026-12-11',
                'supply_note' => 'Recipe Manager supply 1 · Karim Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2326.00 SAR. It belongs on the Suppliers · Recipe Manager book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 1'
            ]
        );
        RecipeManagerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Manager supply 2 · Hiba Nasser Civicdesk · Civicdesk'],
            [
                'supplier_name' => 'Recipe Manager supply 2 · Hiba Nasser Civicdesk · Civicdesk',
                'last_cost' => 2350.00,
                'min_order' => 35,
                'contract_until' => '2026-12-12',
                'supply_note' => 'Recipe Manager supply 2 · Hiba Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2350.00 SAR. It belongs on the Suppliers · Recipe Manager book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 2'
            ]
        );
        RecipeManagerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Manager supply 3 · Samir Khan Civicdesk · Civicdesk'],
            [
                'supplier_name' => 'Recipe Manager supply 3 · Samir Khan Civicdesk · Civicdesk',
                'last_cost' => 2374.00,
                'min_order' => 40,
                'contract_until' => '2026-12-13',
                'supply_note' => 'Recipe Manager supply 3 · Samir Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2374.00 SAR. It belongs on the Suppliers · Recipe Manager book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 3'
            ]
        );
        RecipeManagerOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Recipe Manager supply 4 · Dina Nasser Civicdesk · Civicdesk'],
            [
                'supplier_name' => 'Recipe Manager supply 4 · Dina Nasser Civicdesk · Civicdesk',
                'last_cost' => 2398.00,
                'min_order' => 45,
                'contract_until' => '2026-12-14',
                'supply_note' => 'Recipe Manager supply 4 · Dina Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2398.00 SAR. It belongs on the Suppliers · Recipe Manager book and is not reused by another application.',
                'tax_number' => 'Riyadh Tax number 4'
            ]
        );
        RecipeManagerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Manager diary 1 · Rashid Khan Civicdesk · Civicdesk'],
            [
                'entry_title' => 'Recipe Manager diary 1 · Rashid Khan Civicdesk · Civicdesk',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Recipe Manager diary 1 · Rashid Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2337.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'diary_note' => 'Recipe Manager diary 1 · Rashid Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2337.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Manager diary 2 · Salma Nasser Civicdesk · Civicdesk'],
            [
                'entry_title' => 'Recipe Manager diary 2 · Salma Nasser Civicdesk · Civicdesk',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Recipe Manager diary 2 · Salma Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2361.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'diary_note' => 'Recipe Manager diary 2 · Salma Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2361.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Manager diary 3 · Farid Khan Civicdesk · Civicdesk'],
            [
                'entry_title' => 'Recipe Manager diary 3 · Farid Khan Civicdesk · Civicdesk',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Recipe Manager diary 3 · Farid Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2385.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'diary_note' => 'Recipe Manager diary 3 · Farid Khan Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2385.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.'
            ]
        );
        RecipeManagerOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Recipe Manager diary 4 · Amira Nasser Civicdesk · Civicdesk'],
            [
                'entry_title' => 'Recipe Manager diary 4 · Amira Nasser Civicdesk · Civicdesk',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Recipe Manager diary 4 · Amira Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2409.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'diary_note' => 'Recipe Manager diary 4 · Amira Nasser Civicdesk · Civicdesk is a restaurant row for Civicdesk in Riyadh, Saudi Arabia. The amount on this row is 2409.00 SAR. It belongs on the Diary · Civicdesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'recipe-manager-ops-open'],
            [
                'title' => 'How Civicdesk opens Recipe Manager',
                'excerpt' => 'Riyadh is where Civicdesk put Recipe Manager. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Civicdesk in Riyadh runs Recipe Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'recipe-manager-ops-monday'],
            [
                'title' => 'Recipe Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Recipe Manager, then Money · Civicdesk, then Diary · Civicdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
