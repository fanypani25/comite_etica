<?php

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@admin.com';
$roleName = config('filament-shield.super_admin.name', 'super_admin');

$role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
$user = User::where('email', $email)->first();

if ($user) {
    if (!$user->hasRole($roleName)) {
        $user->assignRole($role);
        echo "Role $roleName assigned to $email\n";
    } else {
        echo "User already has role $roleName\n";
    }
} else {
    echo "User $email not found\n";
}
