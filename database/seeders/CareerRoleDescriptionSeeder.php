<?php

namespace Database\Seeders;

use App\Models\CareerRole;
use Illuminate\Database\Seeder;

class CareerRoleDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        CareerRole::withCount('roleSkills')->chunkById(100, function ($roles) {
            foreach ($roles as $role) {
                if (trim((string) $role->description) === '') {
                    $role->forceFill([
                        'description' => CareerRoleSeeder::describe($role->title, $role->role_skills_count),
                    ])->save();
                }
            }
        });
    }
}
