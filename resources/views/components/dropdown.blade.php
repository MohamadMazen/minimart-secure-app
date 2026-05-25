<!-- Component Props -->
<!-- 
    align           = Position of dropdown (left, right, top)
    width           = Width size of dropdown
    contentClasses  = Additional classes for dropdown content styling
-->
@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white'
])

@php

// Determine dropdown alignment classes
switch ($align) {

    // Align dropdown to left side
    case 'left':
        $alignmentClasses = 'ltr:origin-top-left rtl:origin-top-right start-0';
        break;

    // Align dropdown to top center
    case 'top':
        $alignmentClasses = 'origin-top';
        break;

    // Default alignment = right side
    case 'right':
    default:
        $alignmentClasses = 'ltr:origin-top-right rtl:origin-top-left end-0';
        break;
}

// Determine dropdown width classes
switch ($width) {

    // Width = 48 (Tailwind class w-48)
    case '48':
        $width = 'w-48';
        break;
}

@endphp

<!-- Main Dropdown Wrapper -->
<div 
    class="relative"

    <!-- Alpine.js state management -->
    x-data="{ open: false }"

    <!-- Close dropdown when clicking outside -->
    @click.outside="open = false"

    <!-- Close dropdown event listener -->
    @close.stop="open = false"
>

    <!-- Dropdown Trigger Button -->
    <div @click="open = ! open">

        <!-- Dynamic trigger content -->
        {{ $trigger }}

    </div>

    <!-- Dropdown Content -->
    <div 
        x-show="open"

        <!-- Dropdown opening animation -->
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"

        <!-- Dropdown closing animation -->
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"

        <!-- Dynamic dropdown styling -->
        class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"

        <!-- Hidden by default -->
        style="display: none;"

        <!-- Close dropdown after clicking item -->
        @click="open = false"
    >

        <!-- Dropdown Inner Content Container -->
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">

            <!-- Dynamic dropdown menu content -->
            {{ $content }}

        </div>

    </div>

</div>