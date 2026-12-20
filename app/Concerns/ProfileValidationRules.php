<?php

namespace App\Concerns;

use App\Enums\UserRoleEnum;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate user profiles.
     *
     * @return array<string, array<int, Unique|ValidationRule|array<mixed>|string>>
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($userId),
            'role' => $this->roleRules(),
            'avatar' => $this->avatarRules(),
        ];
    }

    /**
     * Get the validation rules used to validate user names.
     *
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255'];
    }

    /**
     * Get the validation rules used to validate user emails.
     *
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
     */
    protected function emailRules(?int $userId = null): array
    {
        return [
            'required',
            'string',
            'email',
            'max:255',
            $userId === null
                ? Rule::unique(User::class)
                : Rule::unique(User::class)->ignore($userId),
        ];
    }

    /**
     * Get the validation rules used to validate user roles.
     * A user can't be created with the admin role, the role has to be changed by the owner of the website or an already existing admin user
     *
     * @return array<string|\Illuminate\Validation\Rules\In>
     */
    protected function roleRules(): array
    {
        return [
            'required',
            Rule::in([
                UserRoleEnum::Client->value,
                UserRoleEnum::Vendor->value,
            ]),
        ];
    }

    /**
     * Get the validation rules used to validate user avatars.
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function avatarRules(): array
    {
        return ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
    }
}
