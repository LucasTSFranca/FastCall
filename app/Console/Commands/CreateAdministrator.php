<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdministrator extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create the first administrator interactively';

    public function handle(): int
    {
        if (User::where('perfil', 'administrador')->exists()) {
            $this->components->error('An administrator already exists. Use the user management screen instead.');

            return self::FAILURE;
        }

        $validator = Validator::make([
            'nome' => $this->ask('Admin name'),
            'email' => $this->ask('Admin email'),
            'password' => $this->secret('Password (minimum 12 characters)'),
        ], [
            'nome' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(12)],
        ]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $validated = $validator->validated();

        User::create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'perfil' => 'administrador',
            'ativo' => true,
            'tema_preferido' => 'dark',
        ]);

        $this->components->info('Administrator created successfully.');

        return self::SUCCESS;
    }
}
