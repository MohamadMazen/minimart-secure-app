<x-guest-layout>

    <!--
    |--------------------------------------------------------------------------
    | Secure Area Information Message
    |--------------------------------------------------------------------------
    |
    | This message is shown to users before they access
    | a protected section of the application.
    |
    | Users must confirm their password again for security purposes.
    |
    -->

    <div class="mb-4 text-sm text-gray-600">

        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}

    </div>

    <!--
    |--------------------------------------------------------------------------
    | Password Confirmation Form
    |--------------------------------------------------------------------------
    |
    | Sends the password confirmation request
    | to Laravel authentication system.
    |
    -->

    <form method="POST" action="{{ route('password.confirm') }}">

        <!-- CSRF Protection Token -->
        @csrf

        <!--
        |--------------------------------------------------------------------------
        | Password Input Section
        |--------------------------------------------------------------------------
        -->

        <div>

            <!-- Password Label -->
            <x-input-label
                for="password"
                :value="__('Password')"
            />

            <!-- Password Input Field -->
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />

            <!-- Validation Error Message -->
            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        <!--
        |--------------------------------------------------------------------------
        | Submit Button Section
        |--------------------------------------------------------------------------
        -->

        <div class="flex justify-end mt-4">

            <!-- Confirm Password Button -->
            <x-primary-button>

                {{ __('Confirm') }}

            </x-primary-button>

        </div>

    </form>

</x-guest-layout>