<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Returns true to allow all visitors access to attempt to submit a sign-in form request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Mandates that both email and password inputs must be present and well-structured.
     *
     * @return array<string, \Illuminate\\Contracts\Validation\\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     * Validates passwords against the database while guarding against brute-force attacks.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        // Enforce rate limiting checks before validating credentials
        $this->ensureIsNotRateLimited();

        // Check if the submitted email/password match an active record in the users database table
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // If authentication fails, increase the rate limiter attempt count block
            RateLimiter::hit($this->throttleKey());

            // Throw a standard login failure message back to the UI screen
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Clear the rate limit throttle lock upon a highly successful login response
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     * Restricts users to 5 maximum login attempts before locking them out temporarily.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        // Check if user has exceeded their threshold allocation of 5 unique login attempts
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        // Fire a standard system lockout event (used to log potential brute force security incidents)
        event(new Lockout($this));

        // Calculate how many seconds remain before the temporary account freeze expires
        $seconds = RateLimiter::availableIn($this->throttleKey());

        // Notify the user they are currently throttled out of authentication routes
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     * Combines a lower-cased version of the email address with the device IP to track individual abuse footprints.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}