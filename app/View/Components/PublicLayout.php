<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    public function __construct(
        public string $title = 'F+ CONSTRUCTION — Engineering Enduring Spaces in Iloilo & Beyond',
        public string $description = 'Full-service architectural engineering, general contracting, and ASTM-grade construction material supply in Dumangas, Iloilo, Philippines.',
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('layouts.public');
    }
}
