<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    $products = DB::table('products')
        ->whereNull('photo')
        ->orWhere('photo', '')
        ->orWhere('photo', 'not like', '%.%')
        ->orWhereIn('id', [381, 399])
        ->select('id', 'title', 'photo')
        ->get();
    echo "<h1>Malformed/Empty Photos</h1>";
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Photo Value</th></tr>";
    foreach ($products as $prod) {
        echo "<tr><td>{$prod->id}</td><td>{$prod->title}</td><td>" . htmlspecialchars($prod->photo ?? 'NULL') . "</td></tr>";
    }
    echo "</table>";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}

