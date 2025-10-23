<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Badge::create([
            'name' => 'First Borrow',
            'description' => 'Borrow your first book',
            'icon' => 'fas fa-book-open',
            'points_required' => 10,
        ]);

        Badge::create([
            'name' => 'Bookworm',
            'description' => 'Borrow 10 books',
            'icon' => 'fas fa-worm',
            'points_required' => 100,
        ]);

        Badge::create([
            'name' => 'Reviewer',
            'description' => 'Rate and review 5 books',
            'icon' => 'fas fa-star',
            'points_required' => 50,
        ]);

        Badge::create([
            'name' => 'Loyal Reader',
            'description' => 'Borrow books for 6 months',
            'icon' => 'fas fa-calendar-alt',
            'points_required' => 200,
        ]);

        Badge::create([
            'name' => 'Top Contributor',
            'description' => 'Earn 500 points',
            'icon' => 'fas fa-trophy',
            'points_required' => 500,
        ]);
    }
}
