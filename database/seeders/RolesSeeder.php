<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->upsert([
            ['name' => 'Модератор', 'slug' => 'moderator'],
            ['name' => 'Читатель', 'slug' => 'reader'],
        ], ['slug'], ['name']);
    }
}
