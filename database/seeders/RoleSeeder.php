<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================================
        // Crear permisos
        // ============================================================
        $permissions = [
            'ver tareas',
            'crear tareas',
            'editar tareas',
            'eliminar tareas',
            'ver usuarios',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ============================================================
        // Crear roles y asignar permisos
        // ============================================================

        // Administrador: CRUD completo de tareas + ver usuarios
        $admin = Role::firstOrCreate(['name' => 'administrador']);
        $admin->syncPermissions($permissions);

        // Editor: CRUD completo de tareas
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $editor->syncPermissions(['ver tareas', 'crear tareas', 'editar tareas', 'eliminar tareas']);

        // Usuario: solo ver tareas
        $usuario = Role::firstOrCreate(['name' => 'usuario']);
        $usuario->syncPermissions(['ver tareas']);

        // ============================================================
        // Crear usuarios de prueba
        // ============================================================

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin', 'password' => bcrypt('password')]
        );
        $adminUser->assignRole('administrador');

        $editorUser = User::firstOrCreate(
            ['email' => 'editor@test.com'],
            ['name' => 'Editor', 'password' => bcrypt('password')]
        );
        $editorUser->assignRole('editor');

        $normalUser = User::firstOrCreate(
            ['email' => 'user@test.com'],
            ['name' => 'Usuario', 'password' => bcrypt('password')]
        );
        $normalUser->assignRole('usuario');
    }
}
