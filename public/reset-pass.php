<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    $hashedPassword = Hash::make('password');
    
    DB::table('users')
        ->where('email', 'admin@gmail.com')
        ->update(['password' => $hashedPassword]);
        
    DB::table('users')
        ->where('email', 'user@gmail.com')
        ->update(['password' => $hashedPassword]);
        
    echo "Passwords updated successfully to 'password'.";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
