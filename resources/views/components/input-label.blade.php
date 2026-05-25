<!-- Component Props -->
<!-- 
    value = Text label yang akan dipaparkan
-->
@props(['value'])

<!-- Label Element -->
<label 
    {{ 
        $attributes->merge([
            // Default Tailwind CSS styling untuk label
            'class' => 'block font-medium text-sm text-gray-700'
        ]) 
    }}
>

    <!-- Display value jika ada, jika tiada gunakan slot -->
    {{ $value ?? $slot }}

</label>