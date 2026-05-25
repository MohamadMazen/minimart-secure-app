<section>
    <!-- Main section container for updating user password -->

    <header>
        <!-- Section heading -->
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <!-- Security instruction text -->
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <!-- Password update form -->
    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        
        @csrf
        <!-- CSRF token protection -->

        @method('put')
        <!-- Spoof PUT request method -->

        <!-- Current Password Field -->
        <div>
            <!-- Label for current password -->
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />

            <!-- Current password input -->
            <x-text-input 
                id="update_password_current_password" 
                name="current_password" 
                type="password" 
                class="mt-1 block w-full" 
                autocomplete="current-password" 
            />

            <!-- Validation error for current password -->
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- New Password Field -->
        <div>
            <!-- Label for new password -->
            <x-input-label for="update_password_password" :value="__('New Password')" />

            <!-- New password input -->
            <x-text-input 
                id="update_password_password" 
                name="password" 
                type="password" 
                class="mt-1 block w-full" 
                autocomplete="new-password" 
            />

            <!-- Validation error for new password -->
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password Field -->
        <div>
            <!-- Label for password confirmation -->
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />

            <!-- Confirm password input -->
            <x-text-input 
                id="update_password_password_confirmation" 
                name="password_confirmation" 
                type="password" 
                class="mt-1 block w-full" 
                autocomplete="new-password" 
            />

            <!-- Validation error for password confirmation -->
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit button and success message -->
        <div class="flex items-center gap-4">

            <!-- Save button -->
            <x-primary-button>
                {{ __('Save') }}
            </x-primary-button>

            <!-- Temporary success notification -->
            @if (session('status') === 'password-updated')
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