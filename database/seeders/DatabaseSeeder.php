<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesSeeder::class);

        $moderatorRole = Role::query()->where('slug', 'moderator')->firstOrFail();
        $readerRole = Role::query()->where('slug', 'reader')->firstOrFail();

        User::query()->updateOrCreate(
            ['email' => env('MODERATOR_EMAIL', 'moderator@example.com')],
            [
                'name' => 'Модератор',
                'role_id' => $moderatorRole->id,
                'password' => env('MODERATOR_PASSWORD', 'password'),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'reader@example.com'],
            [
                'name' => 'Читатель',
                'role_id' => $readerRole->id,
                'password' => env('READER_PASSWORD', 'password'),
            ],
        );

        Article::factory()->count(10)->create([
            'published_at' => now(),
        ]);
    }
}
