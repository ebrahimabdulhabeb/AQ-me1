<li class="menu-item
{{ $isActive }}
 ">
    <a href="
    {{ $route }}
     " class="menu-link">
        <i class="menu-icon icon-base {{ $icon }}"></i>
        <div data-i18n="{{ $title }}">{{ $title }}</div>
        @if ($badge)
            <div class="badge text-bg-danger rounded-pill ms-auto">{{ $badge }}</div>
        @endif
    </a>
</li>
