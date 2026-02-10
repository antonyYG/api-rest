<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        
        $user=User::factory()->create([
            'name' => 'Pepe',
            'email' => 'pepe@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        Task::factory(100)->create([
            'user_id' => $user
        ]);

        Category::factory(10)->create();
        Post::factory(100)->create();

        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $user->assignRole(Role::findByName('admin', 'api'));

    }
}