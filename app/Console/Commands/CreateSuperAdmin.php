<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateSuperAdmin extends Command
{
    protected $signature = 'admin:create-super';

    protected $description = 'Cria o primeiro Administrador Geral do sistema';

    public function handle(): int
    {
        if (User::where('is_super_admin', true)->exists()) {
            $this->error('Já existe um Administrador Geral cadastrado.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nome completo'));

        $email = trim((string) $this->ask('E-mail'));

        $password = $this->secret('Senha provisória (mínimo de 15 caracteres)', false);

        $this->line('Caracteres digitados: '.mb_strlen($password ?? ''));

        $confirmation = $this->secret('Confirme a senha', false);

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],

            'password' => [
                'bail',
                'required',
                'string',
                'confirmed',
                Password::min(15),
                'max:64',

                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('A senha não pode ultrapassar 72 bytes.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;

        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->is_super_admin = true;
        $user->must_change_password = true;

        $created = DB::transaction(function () use ($user) {
            // Impede duas criações iniciais simultâneas no PostgreSQL.
            DB::statement('LOCK TABLE users IN SHARE ROW EXCLUSIVE MODE');

            if (User::where('is_super_admin', true)->exists()) {
                return false;
            }

            if (User::where('email', $user->email)->exists()) {
                return false;
            }

            return $user->save();
        });

        if (! $created) {
            $this->error('Não foi possível criar o Administrador Geral. Confira as contas existentes.');

            return self::FAILURE;
        }

        $this->info('Administrador Geral cadastrado com sucesso!');

        return self::SUCCESS;
    }
}
