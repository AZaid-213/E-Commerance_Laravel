<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Custom command to clear application cache
Artisan::command('app:clear-cache', function () {
    $this->info('Clearing application cache...');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    $this->info('Cache cleared successfully!');
})->purpose('Clear all application caches');

// Custom command to list users
Artisan::command('app:list-users', function () {
    $users = \App\Models\User::all();
    if ($users->isEmpty()) {
        $this->warn('No users found.');
        return;
    }
    $this->table(['ID', 'Name', 'Email', 'Created At'], $users->map(function ($user) {
        return [$user->id, $user->name, $user->email, $user->created_at];
    }));
})->purpose('List all registered users');

// Custom command to create a test user
Artisan::command('app:create-test-user', function () {
    $user = \App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
    $this->info("Test user created: {$user->email}");
})->purpose('Create a test user for development');
