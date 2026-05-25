<x-guest-layout>

    <!--
    |--------------------------------------------------------------------------
    | Forgot Password Information Message
    |--------------------------------------------------------------------------
    |
    | This message explains the password reset process to the user.
    |
    | Users will receive a password reset link via email
    | after submitting their registered email address.
    |
    -->

    <div class="mb-4 text-sm text-gray-600">

        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}

    </div>

    <!--
    |--------------------------------------------------------------------------
    | Session Status Message
    |--------------------------------------------------------------------------
    |
    | Displays success messages from session data.
    |
    | Example:
    | - Password reset email sent successfully
    |
    -->

    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <!--
    |--------------------------------------------------------------------------
    | Password Reset Request Form
    |--------------------------------------------------------------------------
    |
    | Sends the user's email address to Laravel
    | password reset route.
    |
    -->

    <form method="POST" action="{{ route('password.email') }}">

        <!-- CSRF Protection Token -->
        @csrf

        <!--
        |--------------------------------------------------------------------------
        | Email Address Input Section
        |--------------------------------------------------------------------------
        -->

        <div>

            <!-- Email Input Label -->
            <x-input-label
                for="email"
                :value="__('Email')"
            />

            <!-- Email Input Field -->
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
            />

            <!-- Validation Error Messages -->
            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        <!--
        |--------------------------------------------------------------------------
        | Submit Button Section
        |--------------------------------------------------------------------------
        -->

        <div class="flex items-center justify-end mt-4">

            <!-- Submit Reset Link Button -->
            <x-primary-button>

                {{ __('Email Password Reset Link') }}

            </x-primary-button>

        </div>

    </form>

</x-guest-layout>