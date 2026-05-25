<!-- Secondary / Neutral Button Component -->

<button {{ $attributes->merge([

// Tetapkan atribut default button
'type' => 'button',

// Gabungkan Tailwind CSS classes untuk styling button
'class' => '
    inline-flex items-center
    px-4 py-2

    /* Warna & Border */
    bg-white
    border border-gray-300

    /* Bentuk Button */
    rounded-md

    /* Typography */
    font-semibold
    text-xs
    text-gray-700
    uppercase
    tracking-widest

    /* Shadow */
    shadow-sm

    /* Hover Effect */
    hover:bg-gray-50

    /* Focus State */
    focus:outline-none
    focus:ring-2
    focus:ring-indigo-500
    focus:ring-offset-2

    /* Disabled State */
    disabled:opacity-25

    /* Smooth Animation */
    transition ease-in-out duration-150
'

]) }}>

<!-- Kandungan button -->
{{ $slot }}

</button>