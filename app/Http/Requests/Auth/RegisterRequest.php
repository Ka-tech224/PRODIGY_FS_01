<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Registration is public. Access control is handled by the `guest`
     * middleware on the route, so any visitor may submit this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise input before validation runs, so the unique check and
     * the stored value both use the cleaned version.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name'))
                ? Str::squish($this->input('name'))
                : $this->input('name'),

            'email' => is_string($this->input('email'))
                ? Str::lower(trim($this->input('email')))
                : $this->input('email'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                "regex:/^[\p{L}\p{M}\s'.-]+$/u",
            ],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                Rule::unique(User::class, 'email'),
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'max:72', // bcrypt ignores anything beyond 72 bytes
                Password::defaults(),
            ],

            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Your name can only contain letters, spaces, apostrophes, periods and hyphens.',
            'email.unique' => 'An account with this email address already exists.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.max' => 'Your password may not be longer than 72 characters.',
            'terms.accepted' => 'You must accept the Terms of Service to create an account.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
        ];
    }
}