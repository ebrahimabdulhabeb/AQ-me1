<?php

namespace App\View\Components\admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SidenavItem extends Component
{
    public string $isActive;

    public function __construct(
        public string $title,
        public string $route,
        public string $icon,
        public ?int $badge = null,
        public array|string|null $active = null,
    ) {
        $this->isActive = request()->routeIs($active ?? $route)
            ? 'active'
            : '';
    }

    public function render()
    {
        return view('components.admin.sidenav-item');
    }
}

