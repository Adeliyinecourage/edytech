<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /** Roles from SRS section 13.1 mapped to permission names. */
    public const ROLES = [
        // Super Administrator gets everything via Gate::before in AppServiceProvider.
        'Super Administrator' => ['*'],
        'Administrator' => [
            'access admin',
            'view services', 'create services', 'edit services', 'delete services', 'publish services',
            'view faqs', 'create faqs', 'edit faqs', 'delete faqs', 'publish faqs',
            'view bookings', 'update bookings', 'assign bookings', 'export bookings',
            'view customers', 'export customers',
            'view contact messages',
            'view training applications', 'manage training applications',
            'manage settings', 'manage team', 'manage legal pages',
            'view activity logs',
        ],
        'Content Manager' => [
            'access admin',
            'view services', 'create services', 'edit services', 'publish services',
            'view faqs', 'create faqs', 'edit faqs', 'publish faqs',
            'manage team',
        ],
        'Repair Manager' => [
            'access admin',
            'view services',
            'view bookings', 'update bookings', 'assign bookings', 'export bookings',
            'view customers',
        ],
        'Training Manager' => [
            'access admin',
            'view training applications', 'manage training applications',
        ],
        'Support Staff' => [
            'access admin',
            'view bookings', 'update bookings',
            'view contact messages',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $all = collect(self::ROLES)->flatten()->reject(fn ($p) => $p === '*')->unique();
        foreach ($all as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (self::ROLES as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            if ($permissions !== ['*']) {
                $role->syncPermissions($permissions);
            }
        }
    }
}
