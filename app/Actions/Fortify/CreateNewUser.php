<?php

namespace App\Actions\Fortify;

use App\Enums\Papel;
use App\Models\Loja;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Cadastro público: cria a loja e o primeiro usuário dela.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'loja' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                // E-mail é global: o login acontece antes de se saber a loja.
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], attributes: [
            'loja' => 'nome da loja',
        ])->validate();

        return DB::transaction(function () use ($input) {
            $loja = Loja::create(['nome' => $input['loja']]);

            $user = new User([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
            ]);
            $user->loja()->associate($loja);
            $user->papel = Papel::Admin; // quem cria a loja é o administrador dela
            $user->save();

            return $user;
        });
    }
}
