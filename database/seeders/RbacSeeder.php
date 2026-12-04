<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Дозволи
        $createPost = Permission::findOrCreate('createPost');
        $updatePost = Permission::findOrCreate('updatePost');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost');

        // Роль author — може створювати і редагувати лише свої записи
        $author = Role::findOrCreate('author');
        $author->syncPermissions([$createPost, $updateOwnPost]);

        // Роль admin — може все
        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions([$createPost, $updateOwnPost, $updatePost]);
    }
}
