<?php

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('khan:admin {email}', function () {
    $email = mb_strtolower(trim($this->argument('email')));
    $validator = Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:255', 'unique:users']]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }

    $password = $this->secret('Password (at least 12 characters)');
    if (!is_string($password) || strlen($password) > 72 || Validator::make(['password' => $password], ['password' => ['required', Password::min(12)]])->fails()) {
        $this->error('Use at least 12 characters and at most 72 UTF-8 bytes.');
        return 1;
    }
    if ($password !== $this->secret('Confirm password')) {
        $this->error('Passwords do not match.');
        return 1;
    }

    $user = new User(['name' => 'Khan Bostan administrator', 'email' => $email, 'password' => $password]);
    $user->is_content_admin = true;
    try {
        $user->save();
    } catch (UniqueConstraintViolationException $error) {
        if (!User::where('email', $email)->exists()) {
            throw $error;
        }

        $this->error('An account with this email already exists.');
        return 1;
    }
    $this->info('Administrator created.');
    return 0;
})->purpose('Create a dashboard administrator');
