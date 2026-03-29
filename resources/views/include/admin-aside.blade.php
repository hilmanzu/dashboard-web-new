<style>
    .menu-link {
        margin-left: 5px !important;
        color: #00CFE8;
        font-weight: 400;
        font-size: 11px !important;
        line-height: 14px;
    }

    .menu-item.active {
        background-color: #00CFE8;
        border-radius: 10px;
        width: 100%;
    }

    .menu-item.active a.menu-link.child {
        color: #242745 !important;
    }

    .menu-link.child {
        color: rgba(255, 255, 255, 0.7);
        font-weight: 400;
        font-size: 15px !important;
        line-height: 22px;
    }
</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu" style="background-color: #242745">
    <div class="app-brand demo">
        <a href="{{ route('dashboard.index') }}" class="app-brand-link">
            <img src="{{ asset('images/logo.png') }}" height="24">
        </a>

        <div href="javascript:void(0);" class="cursor-pointer layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
        </div>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1" style="padding: 0.5rem 1.5rem 0.5rem 0.5rem">
        @if (!auth()->user()->isAdmin())
            <li class="menu-item {{ $activePage == 'dashboard' ? 'active' : '' }}">
                <a href="{{ route('dashboard.index') }}" class="menu-link child px-0">
                    <i class="menu-icon tf-icons ti ti-home"></i>
                    <div>Dashboard</div>
                </a>
            </li>
        @endif
        <?php
        $current_menu_section = '';
        // Sort $userMenu based on the 'order' property
        $sortedMenu = $userMenu->sortBy('menu.order');
        // dd($sortedMenu);
        ?>
        @foreach ($sortedMenu as $row)
            @if ($row->menu->show_status == 0 && $row->menu->id != 1)
                @continue
            @endif
            @if ($row->menu->category_id != 0 && $current_menu_section != $row->menu->category_id)
                <p href="#" class="menu-link my-2">
                    {{ strtoupper($row->menu->category->name) }}
                </p>
                <?php $current_menu_section = $row->menu->category_id; ?>
            @endif
            <li class="menu-item {{ $activePage == $row->menu->routes ? 'active' : '' }}">
                <a href="{{ route($row->menu->routes . '.index') }}" class="menu-link child px-0">
                    <i class="menu-icon tf-icons ti {{ $row->menu->icon }}"></i>
                    <div>
                        {{ $row->menu->name }}
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</aside>
