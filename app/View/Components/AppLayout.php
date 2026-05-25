<?php

namespace App\View\\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / layout contents that represents the master component architecture wrapper.
     * Handled by Blade rendering mechanisms to apply dashboard shell designs uniformly across views.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}