<?php

namespace App\Console\Commands;

use Filament\Commands\MakeUserCommand;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * Menimpa `php artisan make:filament-user` bawaan Filament supaya user yang
 * dibuat lewat perintah ini otomatis ditandai is_admin = true.
 */
class MakeFilamentUserCommand extends MakeUserCommand
{
    protected $name = 'make:filament-user';

    protected $aliases = [
        'filament:make-user',
        'filament:user',
    ];

    protected function createUser(): Model & Authenticatable
    {
        $user = parent::createUser();

        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }
}
