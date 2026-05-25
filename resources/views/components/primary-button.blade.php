<!-- Reusable Primary Button Component -->

<button {{ $attributes->merge([

// Tetapkan atribut default untuk button
'type' => 'submit',

// Gabungkan semua class Tailwind CSS untuk reka bentuk button
'class' => '
    inline-flex items-center
    px-4 py-2
    bg-gray-800
    border border-transparent
    rounded-md
    font-semibold
    text-xs
    text-white
    uppercase
    tracking-widest

    /* Hover Effect */
    hover:bg-gray-700

    /* Focus State */
    focus:bg-gray-700
    focus:outline-none
    focus:ring-2
    focus:ring-indigo-500
    focus:ring-offset-2

    /* Active / Click State */
    active:bg-gray-900

    /* Smooth Animation */
    transition ease-in-out duration-150
'

]) }}>

<!-- Paparkan kandungan button -->
{{ $slot }}

</button>