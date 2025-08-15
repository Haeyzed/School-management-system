<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
	public function run(): void
	{
		// Create roles and permissions
		$permissions = [
			'students.view', 'students.create', 'students.update', 'students.delete',
			'courses.view', 'courses.create', 'courses.update', 'courses.delete',
			'enrollments.view', 'enrollments.create', 'enrollments.update', 'enrollments.delete',
		];
		foreach ($permissions as $perm) {
			Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
		}

		$adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
		$adminRole->givePermissionTo(Permission::all());

		// Admin user
		$admin = User::firstOrCreate(
			['email' => 'admin@example.com'],
			['name' => 'Administrator', 'password' => Hash::make('password')]
		);
		$admin->assignRole($adminRole);
	}
}