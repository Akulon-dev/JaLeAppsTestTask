<?php

namespace App\Http\Requests\Auth;

use App\Helper\EmailHmac;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'], // Т.к. в ТЗ просят именно email, password, gender, я не указываю confirmed
            'gender' => ['required', 'string', 'in:male,female'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $email = $this->input('email');

            if ($email && !$validator->errors()->has('email')) {
                $hmac = EmailHmac::make($email);

                if (app(UserRepository::class)->existsByEmailHmac($hmac)) {
                    $validator->errors()->add('email', __('validation.unique', ['attribute' => 'email']));
                }
            }
        });
    }
}
