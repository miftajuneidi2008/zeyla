<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create
                            {email : Login email of the admin}
                            {--name= : Display name (defaults to Admin)}
                            {--password= : Password (asked for if left out)}';

    protected $description = 'Create a dashboard admin, or reset the password of an existing one';

    public function handle(): int
    {
        $password = $this->option('password') ?: $this->secret('Password (at least 8 characters)');

        $validator = Validator::make(
            ['email' => $this->argument('email'), 'password' => $password],
            ['email' => ['required', 'email'], 'password' => ['required', 'string', 'min:8']],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $existed = $user->exists;

        $user->name = $this->option('name') ?: ($user->name ?: 'Admin');
        $user->password = $password; // hashed by the model cast
        $user->save();

        $this->info($existed ? "Updated admin {$user->email}." : "Created admin {$user->email}.");

        return self::SUCCESS;
    }
}
