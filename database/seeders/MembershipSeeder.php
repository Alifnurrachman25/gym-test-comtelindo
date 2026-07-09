<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Membership;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Membership::updateOrCreate(
            ['name' => 'Basic'],
            ['description' => 'Basic membership plan', 'monthly_price' => 100000]
        );

        Membership::updateOrCreate(
            ['name' => 'Premium'],
            ['description' => 'Premium membership plan', 'monthly_price' => 200000]
        );
        Membership::updateOrCreate(
            ['name' => 'VIP'],
            ['description' => 'VIP membership plan', 'monthly_price' => 350000]
        );
    }
}
