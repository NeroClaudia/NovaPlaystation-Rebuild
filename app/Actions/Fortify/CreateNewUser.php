<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\UserRole;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered customer.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        if (isset($input['phone']) && is_string($input['phone'])) {
            $input['phone'] = PhoneNumber::normalize(
                $input['phone']
            );
        }

        $validated = Validator::make($input, [
            ...$this->profileRules(),

            'phone' => $this->phoneRules(),

            'password' => $this->passwordRules(),

            'role' => ['missing'],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',

            'phone.regex' => 'Masukkan nomor HP yang valid.',

            'phone.unique' => 'Nomor HP sudah terdaftar.',

            'role.missing' => 'Jenis akun tidak dapat dipilih saat mendaftar.',
        ])->validate();

        $user = new User;

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
        ]);

        $user->role = UserRole::Customer;

        $user->save();

        return $user;
    }
}
