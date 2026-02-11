<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SidenavGroup extends Component
{
    public string $isOpen;

    public function __construct(
        public string $title,
        public string $icon,
        public ?int $badge = null,
        public array $active = []
    ) {
        $this->isOpen = request()->routeIs($active)
            ? 'active open'
            : '';
    }

    public function render()
    {
        return view('components.admin.sidenav-group');
    }
}

