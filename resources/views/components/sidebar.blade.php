<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('admin/images/logo-sm.png') }}" alt="" height="70" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin/images/logo-dark.png') }}" alt="" height="70" />
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('admin/images/logo-sm.png') }}" alt="" height="70" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin/images/logo-light.png') }}" alt="" height="70" />
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title">
                    <span data-key="t-menu">Menu</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                        <i class="ri-dashboard-2-line"></i>
                        <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>


                @canany(['users.view', 'roles.view'])
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'active' : 'collapsed' }}" href="#sidebarLayouts1" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLayouts1">
                            <i class="ri-layout-3-line"></i>
                            <span data-key="t-layouts">User Management</span>
                        </a>
                        <div class="collapse menu-dropdown {{ request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'show' : '' }} " id="sidebarLayouts1">
                            <ul class="nav nav-sm flex-column">
                                @can('users.view')
                                    <li class="nav-item">
                                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" data-key="t-horizontal">Users</a>
                                    </li>
                                @endcan
                                @can('roles.view')
                                    <li class="nav-item">
                                        <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" data-key="t-horizontal">Roles</a>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </li>

                @endcanany

                <li class="nav-item">
                    <a class="nav-link menu-link  {{ request()->routeIs('show-change-password') ? 'active' : 'collapsed' }}" href="{{ route('show-change-password') }}">
                        <i class="ri-lock-password-line"></i>
                        <span data-key="t-dashboards">Change Password</span>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link  {{ request()->routeIs('kbmc-proerty-survey') ? 'active' : 'collapsed' }}" href="{{ route('kbmc-proerty-survey.index') }}">
                        <i class="ri-home-gear-line"></i>
                        <span data-key="t-dashboards">Kbmc Property Survey</span>
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('kbmc-proerty-survey.*') ? 'active' : 'collapsed' }}"
                    href="#sidebarKbmcSurvey" data-bs-toggle="collapse"
                    role="button" aria-expanded="{{ request()->routeIs('kbmc-proerty-survey.*') ? 'true' : 'false' }}"
                    aria-controls="sidebarKbmcSurvey">
                        <i class="ri-home-gear-line"></i>
                        <span>Kbmc Property Survey</span>
                    </a>
                    <div class="collapse {{ request()->routeIs('kbmc-proerty-survey.*') ? 'show' : '' }}" id="sidebarKbmcSurvey">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('kbmc-proerty-survey.index') }}"
                                class="nav-link {{ request()->routeIs('kbmc-proerty-survey.index') ? 'active' : '' }}">
                                    Kbmc Property Survey
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('kbmc-proerty-survey.draft') }}"
                                class="nav-link {{ request()->routeIs('kbmc-proerty-survey.draft') ? 'active' : '' }}">
                                    Draft
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('kbmc-proerty-survey.submmited') }}"
                                class="nav-link {{ request()->routeIs('kbmc-proerty-survey.submmited') ? 'active' : '' }}">
                                    Submitted
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('view-proerty-survey.view') }}"
                                class="nav-link {{ request()->routeIs('view-proerty-survey.view') ? 'active' : '' }}">
                                    View Proerty Survey
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>


<div class="vertical-overlay"></div>
