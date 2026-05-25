<section>
    <!-- Profile information management section -->

    <header>
        <!-- Section title -->
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <!-- Description text -->
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <!-- Hidden form used to resend email verification -->
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
        <!-- CSRF protection token -->
    </form>

    <!-- Main profile update form -->
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">

        @csrf
        <!-- CSRF token for secure form submission -->

        @method('patch')
        <!-- HTTP PATCH method spoofing -->

        <!-- Name Input Field -->
        <div>

            <!-- Label for user name -->
            <x-input-label for="name" :value="__('Name')" />

            <!-- User name input -->
            <x-text-input 
                id="name" 
                name="name" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('name', $user->name)" 
                required 
                autofocus 
                autocomplete="name" 
            />

            <!-- Validation errors for name -->
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email Input Field -->
        <div>

            <!-- Label for email -->
            <x-input-label for="email" :value="__('Email')" />

            <!-- Email input -->
            <x-text-input 
                id="email" 
                name="email" 
                type="email" 
                class="mt-1 block w-full" 
                :value="old('email', $user->email)" 
                required 
                autocomplete="username" 
            />

            <!-- Validation errors for email -->
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            <!-- Email verification reminder -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>

                    <!-- Verification notice -->
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <!-- Button to resend verification email -->
                        <button 
                            form="send-verification" 
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    <!-- Success message after sending verification email -->
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Save button and update notification -->
        <div class="flex items-center gap-4">

            <!-- Submit save button -->
            <x-primary-button>
                {{ __('Save') }}
            </x-primary-button>

            <!-- Temporary success message -->
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>