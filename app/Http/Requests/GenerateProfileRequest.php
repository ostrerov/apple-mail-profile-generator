<?php

namespace App\Http\Requests;

use App\Exceptions\ImapConnectionException;
use App\Services\ImapCredentialsChecker;
use App\Support\MailServer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class GenerateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'login' => ['required', 'string', 'max:255', 'regex:/^\S+$/'],
            'password' => ['required', 'string', 'max:255', 'regex:/^[^\r\n]+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Укажите имя.',
            'first_name.max' => 'Имя не должно превышать 100 символов.',
            'last_name.required' => 'Укажите фамилию.',
            'last_name.max' => 'Фамилия не должна превышать 100 символов.',
            'login.required' => 'Укажите логин.',
            'login.max' => 'Логин не должен превышать 255 символов.',
            'login.regex' => 'Логин не должен содержать пробелов.',
            'password.required' => 'Укажите пароль.',
            'password.max' => 'Пароль не должен превышать 255 символов.',
            'password.regex' => 'Пароль содержит недопустимые символы.',
        ];
    }

    /**
     * Проверка учётных данных на IMAP-сервере после базовой валидации.
     *
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var MailServer $server */
                $server = $this->route('server');

                if (! $server->verifyCredentials) {
                    return;
                }

                try {
                    $authenticated = app(ImapCredentialsChecker::class)->check(
                        $server,
                        $server->imapUsername($this->loginLocalPart()),
                        $this->string('password')->value(),
                    );
                } catch (ImapConnectionException $exception) {
                    report($exception);
                    $validator->errors()->add('password', 'Не удалось подключиться к почтовому серверу. Попробуйте позже.');

                    return;
                }

                if (! $authenticated) {
                    $validator->errors()->add('password', 'Неверный логин или пароль.');
                }
            },
        ];
    }

    /**
     * Локальная часть логина: доменная часть отбрасывается, если введена.
     */
    public function loginLocalPart(): string
    {
        return Str::before($this->string('login')->trim()->value(), '@');
    }
}
