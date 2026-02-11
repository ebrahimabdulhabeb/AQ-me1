<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <!-- شعار التطبيق -->
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bold ms-2">AQ</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        {{-- <x-admin.sidenav-item
    title="لوحة التحكم"
    icon="bx-home"
    :route="route('admin.dashboard')"
    :active="['admin.dashboard']"
/> --}}

        {{-- <x-admin.sidenav-group
        title="لوحات المعلومات"
        icon="bx-home-smile"
        :badge="5"
        :active="['admin.dashboard', 'admin.analytics']"
        >
        <x-admin.sidenav-item
            title="لوحة التحكم"
            :route="route('admin.dashboard')"
            icon="bx-home"
            :active="['admin.dashboard']"
        />

        <x-admin.sidenav-item
            title="التحليلات"
            :route="route('admin.analytics')"
            icon="bx-bar-chart"
            :active="['admin.analytics']"
        />
    </x-admin.sidenav-group> --}}


    <x-admin.sidenav-group
        title="ادارة القائمة"
        icon="bx-home-smile"
        :badge="0"
        :active="['admin.categories.index', 'admin.products.index']"
        >
        <x-admin.sidenav-item
            title="ادارة الاصناف"
            :route="route('admin.categories.index')"
            icon="bx-home"
            :active="['admin.categories.index']"
        />

        <x-admin.sidenav-item
            title="ادارة المنتجات"
            :route="route('admin.products.index')"
            icon="bx-bar-chart"
            :active="['admin.products.index']"
        />
    </x-admin.sidenav-group>

        {{-- <li class="menu-item {{ isActive('admin/dashboard', 'active open') }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate">لوحة التحكم</div>
            </a>
        </li>

        <!-- الحجوزات -->
        <li class="menu-item {{ isActive(['hotel-manager/bookings/pending', 'hotel-manager/bookings'], 'active open') }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div class="text-truncate">الحجوزات</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ isActive('hotel-manager/bookings/pending') }}">
                    <a href="{{ route('hotel.bookings.pending') }}" class="menu-link">حجوزات قيد المراجعة</a>
                </li>
                <li class="menu-item {{ isActive('hotel-manager/bookings') }}">
                    <a href="{{ route('hotel.bookings.index') }}" class="menu-link">كل الحجوزات</a>
                </li>
            </ul>
        </li>

        <!-- تعديل الغرف والفندق -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">تعديل</span>
        </li>
        <li class="menu-item {{ isActive('hotel-manager/rooms') }}">
            <a href="{{ route('hotel.rooms.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div class="text-truncate">الغرف</div>
            </a>
        </li>
        <li class="menu-item {{ isActive('hotel-manager/hotel') }}">
            <a href="{{ route('hotel.hotel.show') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-table"></i>
                <div class="text-truncate">الفندق</div>
            </a>
        </li> --}}
    </ul>
</aside>
