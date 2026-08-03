<?php

namespace Database\Seeders;

use App\Models\BusinessCategory;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Subscription Plans ────────────────────────────────────────────────
        $plans = [
            [
                'name'                   => 'Starter',
                'slug'                   => 'starter',
                'description'            => 'Perfect for small businesses just getting started.',
                'price_monthly'          => 499,
                'price_yearly'           => 4990,
                'max_branches'           => 1,
                'max_customers'          => 1000,
                'max_staff'              => 2,
                'max_qr_codes'           => 5,
                'has_campaigns'          => false,
                'has_referrals'          => false,
                'has_advanced_analytics' => false,
                'has_auto_reengagement'  => false,
                'has_whatsapp'           => false,
                'has_api_access'         => false,
                'is_active'              => true,
                'sort_order'             => 1,
            ],
            [
                'name'                   => 'Growth',
                'slug'                   => 'growth',
                'description'            => 'For growing businesses that need more power.',
                'price_monthly'          => 999,
                'price_yearly'           => 9990,
                'max_branches'           => 5,
                'max_customers'          => 10000,
                'max_staff'              => 10,
                'max_qr_codes'           => 25,
                'has_campaigns'          => true,
                'has_referrals'          => true,
                'has_advanced_analytics' => true,
                'has_auto_reengagement'  => false,
                'has_whatsapp'           => false,
                'has_api_access'         => false,
                'is_active'              => true,
                'sort_order'             => 2,
            ],
            [
                'name'                   => 'Pro',
                'slug'                   => 'pro',
                'description'            => 'Unlimited power for established businesses.',
                'price_monthly'          => 1999,
                'price_yearly'           => 19990,
                'max_branches'           => 99,
                'max_customers'          => 999999,
                'max_staff'              => 50,
                'max_qr_codes'           => 999,
                'has_campaigns'          => true,
                'has_referrals'          => true,
                'has_advanced_analytics' => true,
                'has_auto_reengagement'  => true,
                'has_whatsapp'           => true,
                'has_api_access'         => true,
                'is_active'              => true,
                'sort_order'             => 3,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        // ── Business Categories ────────────────────────────────────────────────
        $categories = [
            ['name' => 'Cafe',        'slug' => 'cafe',        'icon' => '☕', 'sort_order' => 1],
            ['name' => 'Restaurant',  'slug' => 'restaurant',  'icon' => '🍽️', 'sort_order' => 2],
            ['name' => 'Salon',       'slug' => 'salon',       'icon' => '💇', 'sort_order' => 3],
            ['name' => 'Spa',         'slug' => 'spa',         'icon' => '💆', 'sort_order' => 4],
            ['name' => 'Gym',         'slug' => 'gym',         'icon' => '🏋️', 'sort_order' => 5],
            ['name' => 'Bakery',      'slug' => 'bakery',      'icon' => '🥐', 'sort_order' => 6],
            ['name' => 'Retail',      'slug' => 'retail',      'icon' => '🛍️', 'sort_order' => 7],
            ['name' => 'Clothing',    'slug' => 'clothing',    'icon' => '👗', 'sort_order' => 8],
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => '📱', 'sort_order' => 9],
            ['name' => 'Pharmacy',    'slug' => 'pharmacy',    'icon' => '💊', 'sort_order' => 10],
            ['name' => 'Grocery',     'slug' => 'grocery',     'icon' => '🛒', 'sort_order' => 11],
            ['name' => 'Other',       'slug' => 'other',       'icon' => '🏪', 'sort_order' => 12],
        ];

        foreach ($categories as $cat) {
            BusinessCategory::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }

        // ── Super Admin ────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@looply.com'],
            [
                'name'      => 'Super Admin',
                'email'     => 'admin@looply.com',
                'password'  => Hash::make('password'),
                'user_type' => 'super_admin',
                'is_active' => true,
            ]
        );

        // ── Demo Business Owner ────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'demo@looply.com'],
            [
                'name'      => 'Demo Owner',
                'email'     => 'demo@looply.com',
                'password'  => Hash::make('password'),
                'user_type' => 'business_owner',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Seeded: Plans, Categories, Super Admin, Demo Owner');
        $this->command->info('   Admin:  admin@looply.com / password');
        $this->command->info('   Demo:   demo@looply.com / password');
    }
}
