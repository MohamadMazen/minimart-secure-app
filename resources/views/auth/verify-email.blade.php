<x-guest-layout>

    <!-- Verification Information Message -->
    <div class="mb-4 text-sm text-gray-600">

        <!-- Maklumat kepada pengguna untuk verify email -->
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}

    </div>

    <!-- Success Message After Resending Verification Email -->
    @if (session('status') == 'verification-link-sent')

        <div class="mb-4 font-medium text-sm text-green-600">

            <!-- Paparkan mesej berjaya jika link verification dihantar -->
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}

        </div>

    @endif

    <!-- Main Action Buttons Section -->
    <div class="mt-4 flex items-center justify-between">

        <!-- Form to Resend Verification Email -->
        <form method="POST" action="{{ route('verification.send') }}">

            <!-- CSRF Protection -->
            @csrf

            <div>

                <!-- Button untuk hantar semula verification email -->
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>

            </div>

        </form>

        <!-- Logout Form -->
        <form method="POST" action="{{ route('logout') }}">

            <!-- CSRF Protection -->
            @csrf

            <!-- Logout Button -->
            <button 
                type="submit" 
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >

                <!-- Teks logout -->
                {{ __('Log Out') }}

            </button>

        </form>

    </div>

</x-guest-layout>