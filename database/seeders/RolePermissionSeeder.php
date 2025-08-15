<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // Movie Management
            'create movies',
            'view movies',
            'edit movies',
            'delete movies',

            // Showtime Management
            'create showtimes',
            'view showtimes',
            'edit showtimes',
            'delete showtimes',

            // Booking Management
            'create bookings',
            'view bookings',
            'edit bookings',
            'cancel bookings',

            // Customer Management
            'view customers',
            'edit customers',
            'delete customers',

            // Reports
            'view reports',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $customer = Role::firstOrCreate(['name' => 'customer']);

        // Assign permissions to roles

        // Admin: full access
        $admin->givePermissionTo(Permission::all());

        // Customer: limited to their own bookings
        $customer->givePermissionTo([
            'create bookings',
            'view movies',
            'view showtimes',
            'view bookings',
            'cancel bookings',
        ]);
    }
}
