@props([
    'disabled' => false // Tentukan sama ada input field disabled atau tidak
])

<!-- Reusable Input Component -->
<input

    <!-- Jika disabled = true, atribut disabled akan ditambah -->
    {{ $disabled ? 'disabled' : '' }}

    <!-- Gabungkan semua atribut tambahan bersama class default -->
    {!! $attributes->merge([

        // Tailwind CSS styling untuk input field
        'class' => '
            border-gray-300
            focus:border-indigo-500
            focus:ring-indigo-500
            rounded-md
            shadow-sm
        '

    ]) !!}

>