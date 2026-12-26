<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use App\Traits\AuditsActions;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreatePanelAdmin extends Command
{
    use AuditsActions;

    protected $signature = 'admin:create-panel-user {username} {email}';

    protected $description = 'Create a platform administrator with a panel username';

    public function handle(): int
    {
        $name = trim($this->argument('username'));
        $username = strtolower($name);
        $email = mb_strtolower(trim($this->argument('email')));
        $validator = Validator::make(compact('username', 'email'), [
            'username' => ['required', 'alpha_dash:ascii', 'max:64', 'unique:users,panel_username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Admin password', false);
        if (! is_string($password) || strlen($password) < 12 || strlen($password) > 72
            || str_contains($password, "\0")) {
            $this->error('Enter a password between 12 and 72 bytes.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Confirm admin password', false)) {
            $this->error('The passwords did not match.');

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($name, $username, $email, $password) {
                $role = Role::firstOrCreate(
                    ['slug' => 'admin'],
                    ['name' => 'Admin', 'description' => 'Platform administrator']
                );
                $user = User::forceCreate([
                    'name' => $name,
                    'email' => $email,
                    'panel_username' => $username,
                    'password' => $password,
                    'status' => 'active',
                ]);
                $user->roles()->attach($role->id);

                $this->audit(null, 'setup.admin_created', User::class, $user->id, purpose: 'console_provisioning');
            });
        } catch (UniqueConstraintViolationException) {
            $this->error('An account with that username or email already exists.');

            return self::FAILURE;
        }

        $this->info('Administrator created.');

        return self::SUCCESS;
    }
}
