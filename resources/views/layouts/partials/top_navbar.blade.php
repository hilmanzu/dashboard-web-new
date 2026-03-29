@php use App\Http\Helper\TimeHelper; @endphp
<nav class="layout-navbar navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
      <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="ti ti-menu-2 ti-sm"></i>
      </a>
    </div>
    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <div class="navbar-nav align-items-center">
            <div class="nav-item navbar-search-wrapper mb-0">
                <a class="nav-item nav-link d-flex align-items-center px-0" href="javascript:void(0);">
                    <h4 class="m-0 d-none d-md-block">{{$module}}</h4>
                    <h6 class="m-0 d-block d-md-none">{{$module}}</h6>
                </a>
            </div>
        </div>
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Notification -->
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
                   data-bs-auto-close="outside" aria-expanded="false">
                    <i class="ti ti-bell ti-md"></i>
                    <span
                        class="badge bg-danger rounded-pill badge-notifications">{{count(auth()->user()->unreadNotifications)}}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h5 class="text-body mb-0 me-auto">Notification</h5>
                            <a href="javascript:void(0)" class="btn-read-all text-body"
                               data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Mark all as read"
                               data-bs-original-title="Mark all as read"><i class="ti ti-mail-opened fs-4"></i></a>
                        </div>
                    </li>
                    <li class="navbar-dropdown dropdown-notifications-list scrollable-container overflow-auto">
                        <ul class="list-group list-group-flush ">
                            @foreach(auth()->user()->notifications()->take(10)->get() as $notification)
                                <li class="list-group-item list-group-item-action dropdown-notifications-item" data-id='{{$notification->id}}' style="{{is_null($notification->read_at) ? 'background: #CCF5FA' : ''}}">
                                    <a href="{{route('notification.openLink', ['id' => $notification->id])}}">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-3">{{isset($notification->data['module']) ? $notification->data['module'] : ""}}</h6>
                                                <div class="d-flex align-items-center justify-content-between">
                                                  <small class="text-muted">{{isset($notification->data['by']) ? $notification->data['by'] : ''}}</small>
                                                  <small class="text-muted">{{$notification->created_at ? TimeHelper::time_elapsed($notification->created_at) : ''}}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                        </div>
                        <div class="ps__rail-y" style="top: 0px; right: 0px;">
                            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
                        </div>
                    </li>
                    <li class="dropdown-menu-footer border-top">
                        <a href="{{route('notification.index')}}"
                           class="dropdown-item d-flex justify-content-center text-primary p-2 h-px-40 mb-1 align-items-center">
                            Lihat semua notifikasi
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ Notification -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img
                        src="{{auth()->user()->profile_picture != null ? asset('storage/profile/'.auth()->user()->profile_picture) : asset('images/user-placeholder.png') }}" 
                            alt="" class="rounded-circle">
                    </div>

                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{route('account.index')}}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        <img
                                        src="{{auth()->user()->profile_picture != null ? asset('storage/profile/'.auth()->user()->profile_picture) : asset('images/user-placeholder.png') }}" 
                                            alt="" class="rounded-circle">
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block">{{auth()->user()->first_name}}</span>
                                    <small class="text-muted">
                                        @if(auth()->user()->userInfo->type == 1)
                                            Internal
                                        @elseif(auth()->user()->userInfo->type == 2)
                                            Eksternal
                                        @else
                                            Admin
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </a>
                    </li>
                    {{-- <li>
                        <div class="dropdown-divider"></div>
                    </li> --}}
                    
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>

                    <li>
                        <a class="dropdown-item" href="{{route('logout.perform')}}">
                            <i class="ti ti-logout me-2 ti-sm"></i>
                            <span class="align-middle">Log Out</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <div>
                    {{auth()->user()->name}}
                </div>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>