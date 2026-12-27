<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('gioncore:admin {email}', function () {
    $email = $this->argument('email');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Correo inválido.');
        return 1;
    }
    $user = \App\Models\User::firstOrNew(['email' => $email]);
    if ($user->exists && !$user->is_admin) {
        $this->error('Esta cuenta pertenece a otro usuario.');
        return 1;
    }
    $password = $this->secret('Contraseña nueva de 12 a 72 bytes');
    if (strlen((string) $password) < 12 || strlen($password) > 72 || $password !== $this->secret('Confirma la contraseña')) {
        $this->error('Revisa la longitud y la confirmación.');
        return 1;
    }
    $user->name ??= 'Administrador';
    $user->is_admin = true;
    $user->password = $password;
    $user->save();
    $this->info('Cuenta actualizada.');
})->purpose('Crear o actualizar el acceso privado de GionCore');
