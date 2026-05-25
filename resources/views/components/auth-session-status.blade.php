@props(['status'])

<!-- Check if status message exists -->
@if ($status)

    <!-- Success Status Message Container -->
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>

        <!-- Display dynamic status message -->
        {{ $status }}

    </div>

@endif