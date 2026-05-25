<section class="space-y-6">
    <!-- Section container with vertical spacing between elements -->

    <header>
        <!-- Title for delete account section -->
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Delete Account') }}
        </h2>

        <!-- Warning message explaining consequences of account deletion -->
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <!-- Button to trigger delete confirmation modal -->
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        {{ __('Delete Account') }}
    </x-danger-button>

    <!-- Modal popup for confirming account deletion -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <!-- Form to submit account deletion request -->
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            <!-- CSRF protection token -->

            @method('delete')
            <!-- Spoof DELETE HTTP request -->

            <!-- Confirmation title inside modal -->
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <!-- Additional warning message -->
            <p class="mt-1 text-sm text-gray-600">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <!-- Password confirmation input -->
            <div class="mt-6">

                <!-- Hidden accessible label for password field -->
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <!-- Password input field -->
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Password') }}"
                />

                <!-- Validation error message for password -->
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <!-- Action buttons -->
            <div class="mt-6 flex justify-end">

                <!-- Cancel button to close modal -->
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <!-- Final delete confirmation button -->
                <x-danger-button class="ms-3">
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>