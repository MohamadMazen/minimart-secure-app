<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Get the view / layout files representing the basic unauthenticated guest page shells.
     * Renders simple wrappers around authorization forms like Login, Reset Password, or Registration views.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}