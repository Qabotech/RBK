<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

/*
 * Create an admin for /admin, or make an existing user admin and give them a new password.
 *   php artisan rbk:admin you@example.com --name="Omar"
 * The generated password is printed once.
 */
Artisan::command('rbk:admin {email} {--name=Admin}', function (string $email) {
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Ungültige E-Mail-Adresse.');

        return 1;
    }

    $password = Str::password(20, symbols: false);

    $user = User::firstOrNew(['email' => $email]);
    $user->name = $user->exists ? $user->name : $this->option('name');
    $user->password = $password;
    $user->is_admin = true;
    $user->save();

    $this->info(($user->wasRecentlyCreated ? 'Admin angelegt' : 'Admin aktualisiert').": {$email}");
    $this->line("Passwort: {$password}");
    $this->warn('Bitte nach dem ersten Login im Profil ändern.');
})->purpose('Admin-Benutzer für /admin anlegen oder Passwort zurücksetzen');
