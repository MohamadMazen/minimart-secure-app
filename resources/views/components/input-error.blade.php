<!-- Component Props -->
<!-- 
    messages = Array atau string mesej validation error
-->
@props(['messages'])

<!-- Check if validation messages exist -->
@if ($messages)

    <!-- Error Message List Container -->
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>

        <!-- Loop through each error message -->
        @foreach ((array) $messages as $message)

            <!-- Display individual error message -->
            <li>{{ $message }}</li>

        @endforeach

    </ul>

@endif