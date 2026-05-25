@props([
    'name', // Nama unik modal untuk buka/tutup modal menggunakan event
    'show' => false, // Menentukan sama ada modal dipaparkan secara default atau tidak
    'maxWidth' => '2xl' // Saiz maksimum lebar modal
])

@php
// Tetapkan kelas Tailwind berdasarkan saiz modal yang dipilih
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<!-- Modal Container -->
<div
    x-data="{
        // State untuk kawal buka/tutup modal
        show: @js($show),

        // Dapatkan semua elemen yang boleh difokuskan dalam modal
        focusables() {
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'

            return [...$el.querySelectorAll(selector)]
                .filter(el => ! el.hasAttribute('disabled'))
        },

        // Fokus elemen pertama
        firstFocusable() { return this.focusables()[0] },

        // Fokus elemen terakhir
        lastFocusable() { return this.focusables().slice(-1)[0] },

        // Fokus elemen seterusnya
        nextFocusable() {
            return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable()
        },

        // Fokus elemen sebelumnya
        prevFocusable() {
            return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable()
        },

        // Kira index fokus seterusnya
        nextFocusableIndex() {
            return (this.focusables().indexOf(document.activeElement) + 1)
                % (this.focusables().length + 1)
        },

        // Kira index fokus sebelumnya
        prevFocusableIndex() {
            return Math.max(0, this.focusables().indexOf(document.activeElement)) -1
        },
    }"

    <!-- Pantau perubahan state modal -->
    x-init="$watch('show', value => {
        if (value) {
            // Disable scroll body apabila modal dibuka
            document.body.classList.add('overflow-y-hidden');

            // Fokus automatik pada elemen pertama jika focusable diset
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            // Enable semula scroll body apabila modal ditutup
            document.body.classList.remove('overflow-y-hidden');
        }
    })"

    <!-- Event untuk buka modal -->
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"

    <!-- Event untuk tutup modal -->
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"

    <!-- Tutup modal apabila event close dipanggil -->
    x-on:close.stop="show = false"

    <!-- Tutup modal apabila tekan ESC -->
    x-on:keydown.escape.window="show = false"

    <!-- Kawalan fokus menggunakan TAB -->
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"

    <!-- Kawalan fokus menggunakan SHIFT + TAB -->
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"

    <!-- Paparkan modal -->
    x-show="show"

    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"

    <!-- Display awal -->
    style="display: {{ $show ? 'block' : 'none' }};"
>

    <!-- Background Overlay -->
    <div
        x-show="show"
        class="fixed inset-0 transform transition-all"

        <!-- Klik overlay untuk tutup modal -->
        x-on:click="show = false"

        <!-- Animasi masuk -->
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"

        <!-- Animasi keluar -->
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <!-- Background gelap -->
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <!-- Modal Content -->
    <div
        x-show="show"

        class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"

        <!-- Animasi masuk modal -->
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"

        <!-- Animasi keluar modal -->
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        <!-- Kandungan modal akan dimasukkan di sini -->
        {{ $slot }}
    </div>
</div>