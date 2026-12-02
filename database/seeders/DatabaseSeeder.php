<?php

namespace Database\Seeders;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin User', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);

        $sales = collect([
            ['name' => 'Riya Sharma', 'email' => 'riya@example.com'],
            ['name' => 'Arjun Das',   'email' => 'arjun@example.com'],
        ])->map(fn ($u) => User::create($u + ['password' => 'password', 'role' => 'sales']));

        foreach (range(1, 25) as $i) {
            $lead = Lead::create([
                'user_id'        => $sales->random()->id,
                'name'           => fake()->name(),
                'email'          => fake()->unique()->safeEmail(),
                'phone'          => fake()->numerify('9#########'),
                'company'        => fake()->company(),
                'source'         => fake()->randomElement(Lead::SOURCES),
                'status'         => fake()->randomElement(Lead::STATUSES),
                'expected_value' => fake()->numberBetween(5, 200) * 1000,
                'created_at'     => now()->subDays(rand(0, 60)),
            ]);

            foreach (range(1, rand(0, 3)) as $n) {
                if ($n === 0) { continue; }
                FollowUp::create([
                    'lead_id'        => $lead->id,
                    'follow_up_date' => today()->addDays(rand(-5, 5)),
                    'notes'          => fake()->sentence(),
                    'status'         => fake()->randomElement(['pending', 'completed']),
                ]);
            }
        }
    }
}
