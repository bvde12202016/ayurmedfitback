<?php
// Temporary script to query database tables and users
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    $users = DB::table('users')->select('id', 'name', 'email', 'role')->get();
    echo "<h1>Users List</h1>";
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
    foreach ($users as $user) {
        echo "<tr><td>{$user->id}</td><td>{$user->name}</td><td>{$user->email}</td><td>{$user->role}</td></tr>";
    }
    echo "</table>";

    $categories = DB::table('categories')->select('id', 'title', 'slug')->limit(10)->get();
    echo "<h1>Categories List</h1>";
    echo "<ul>";
    foreach ($categories as $cat) {
        echo "<li><a href='/ayurmedfitback/public/category/{$cat->slug}'>{$cat->title} (Slug: {$cat->slug})</a></li>";
    }
    echo "</ul>";

    $products = DB::table('products')->select('id', 'title', 'slug')->limit(10)->get();
    echo "<h1>Products List</h1>";
    echo "<ul>";
    foreach ($products as $prod) {
        echo "<li><a href='/ayurmedfitback/public/product-detail/{$prod->slug}'>{$prod->title} (Slug: {$prod->slug})</a></li>";
    }
    echo "</ul>";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}

