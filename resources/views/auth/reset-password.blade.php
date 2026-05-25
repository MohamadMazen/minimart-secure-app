<x-guest-layout>

    <!-- Password Reset Form -->
    <form method="POST" action="{{ route('password.store') }}">
        
        <!-- CSRF Protection Token -->
        @csrf

        <!-- Hidden Password Reset Token -->
        <!-- Token digunakan untuk mengesahkan permintaan reset password -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address Input -->
        <div>
            <!-- Label untuk email -->
            <x-input-label for="email" :value="__('Email')" />

            <!-- Input email pengguna -->
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email', $request->email)" 
                required 
                autofocus 
                autocomplete="username" 
            />

            <!-- Paparkan validation error untuk email -->
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- New Password Input -->
        <div class="mt-4">

            <!-- Label password -->
            <x-input-label for="password" :value="__('Password')" />

            <!-- Input password baharu -->
            <x-text-input 
                id="password" 
                class="block mt-1 w-full" 
                type="password" 
                name="password" 
                required 
                autocomplete="new-password" 
            />

            <!-- Paparkan validation error untuk password -->
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password Input -->
        <div class="mt-4">

            <!-- Label confirm password -->
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <!-- Input pengesahan password -->
            <x-text-input 
                id="password_confirmation" 
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password" 
            />

            <!-- Paparkan validation error untuk confirm password -->
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">

            <!-- Button untuk reset password -->
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>