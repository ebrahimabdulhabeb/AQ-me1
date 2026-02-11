<li class="menu-item {{ $isOpen ??'' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon icon-base {{ $icon }}"></i>
        <div data-i18n="{{ $title }}">{{ $title }}</div>
        @if ($badge)
            <div class="badge text-bg-danger rounded-pill ms-auto">{{ $badge }}</div>
        @endif
    </a>
    <ul class="menu-sub">
        {{ $slot }}
    </ul>
</li>
