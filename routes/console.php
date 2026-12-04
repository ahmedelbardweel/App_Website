<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('wasla:admin {email} {--generate : Save a generated password in a local private file}', function () {
    $email = $this->argument('email');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid email.');
        return 1;
    }
    if (\App\Models\User::where('email', $email)->exists()) {
        $this->error('This account already exists; use the account page to change its password.');
        return 1;
    }
    $password = $this->option('generate') ? \Illuminate\Support\Str::password(24) : $this->secret('Admin password (at least 12 characters, letters and numbers)');
    if (strlen($password ?? '') < 12 || ! preg_match('/[a-zA-Z]/', $password) || ! preg_match('/[0-9]/', $password)) {
        $this->error('Use at least 12 characters including letters and numbers.');
        return 1;
    }
    $user = new \App\Models\User;
    $user->forceFill(['name' => 'مدير وصلة', 'email' => $email, 'password' => $password, 'is_admin' => true])->save();
    if ($this->option('generate')) {
        \Illuminate\Support\Facades\Storage::disk('local')->put('admin-credentials.txt', "Email: {$email}\nPassword: {$password}\nChange this password from /admin/account after signing in.\n");
        $this->info('Credentials saved to storage/app/private/admin-credentials.txt');
    }
    $this->info('Admin created. Sign in at /admin/login');
})->purpose('Create a Wasla administrator without public registration');
