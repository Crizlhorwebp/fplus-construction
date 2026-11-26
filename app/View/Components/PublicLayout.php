<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    public function __construct(
        public string $title = 'F+ CONSTRUCTION — Design | Build | Supply',
        public string $description = 'F+ Construction is a full-service building, architectural contracting, and construction material supply company in Brgy. Ermita, Dumangas, Iloilo. Design | Build | Supply.',
        public string $bodyClass = '',
        public bool $hideDispatch = false,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('layouts.public');
    }
}
