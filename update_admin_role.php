<?php

use App\Models\User;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = User::first();
if ($user) {
    $user->role = 'organizadora';
    $user->save();
    echo "User {$user->name} ({$user->email}) role updated to: {$user->role}\n";
} else {
    echo "No user found.\n";
}
