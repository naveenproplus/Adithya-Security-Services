<aside class="app-sidebar sticky" id="sidebar">
    <div class="main-sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="header-logo">
            <img src="{{ asset('admin_assets/assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo">
            <img src="{{ asset('admin_assets/assets/images/brand-logos/toggle-dark.png') }}" alt="logo" class="toggle-dark">
            <img src="{{ asset('admin_assets/assets/images/brand-logos/desktop-dark.png') }}" alt="logo" class="desktop-dark">
            <img src="{{ asset('admin_assets/assets/images/brand-logos/toggle-logo.png') }}" alt="logo" class="toggle-logo">
        </a>
    </div>

    <div class="main-sidebar" id="sidebar-scroll">
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <li class="slide__category"><span class="category-name">General</span></li>
                <li class="slide">
                    <a href="{{ route('admin.dashboard') }}" class="side-menu__item{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m9 22l-.251-3.509a3.259 3.259 0 1 1 6.501 0L15 22" color="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.352 13.214c-.354-2.298-.53-3.446-.096-4.465s1.398-1.715 3.325-3.108L7.021 4.6C9.418 2.867 10.617 2 12.001 2c1.382 0 2.58.867 4.978 2.6l1.44 1.041c1.927 1.393 2.89 2.09 3.325 3.108c.434 1.019.258 2.167-.095 4.464l-.301 1.96c-.5 3.256-.751 4.884-1.919 5.856S16.554 22 13.14 22h-2.28c-3.415 0-5.122 0-6.29-.971c-1.168-.972-1.418-2.6-1.918-5.857z" color="currentColor"/></svg>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>

                <li class="slide__category"><span class="category-name">Operations</span></li>

                @can('View Agents')
                <li class="slide">
                    <a href="{{ route('admin.agents.index') }}" class="side-menu__item{{ request()->routeIs('admin.agents.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 12a5 5 0 1 0 0-10a5 5 0 0 0 0 10m-7 9a7 7 0 0 1 14 0" color="currentColor"/></svg>
                        <span class="side-menu__label">Agents</span>
                    </a>
                </li>
                @endcan

                @can('View Companies')
                <li class="slide">
                    <a href="{{ route('admin.companies.index') }}" class="side-menu__item{{ request()->routeIs('admin.companies.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7l7-4l7 4v14M9 21v-6h6v6" color="currentColor"/></svg>
                        <span class="side-menu__label">Companies</span>
                    </a>
                </li>
                @endcan

                @can('View Security Employees')
                <li class="slide">
                    <a href="{{ route('admin.security-employees.index') }}" class="side-menu__item{{ request()->routeIs('admin.security-employees.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11c1.5 0 2.5-1 2.5-2.5S17.5 6 16 6m4 13c0-2.5-1.5-4.5-4-4.5M2 19c0-3.3 2.7-6 6-6s6 2.7 6 6M8 13a4 4 0 1 0 0-8a4 4 0 0 0 0 8" color="currentColor"/></svg>
                        <span class="side-menu__label">Security Employees</span>
                    </a>
                </li>
                @endcan

                @can('View Attendance')
                <li class="slide">
                    <a href="{{ route('admin.attendance.index') }}" class="side-menu__item{{ request()->routeIs('admin.attendance.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 2v3m8-3v3M3.5 9h17M3 10.5A2.5 2.5 0 0 1 5.5 8h13A2.5 2.5 0 0 1 21 10.5v9a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 19.5zm5.5 5.5l1.5 1.5L14 14" color="currentColor"/></svg>
                        <span class="side-menu__label">Attendance</span>
                    </a>
                </li>
                @endcan

                @can('View Support Tickets')
                <li class="slide">
                    <a href="{{ route('admin.support-tickets.index') }}" class="side-menu__item{{ request()->routeIs('admin.support-tickets.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.5 14.5h7m-7-5h3.005M8 3.5h8c2.828 0 4.243 0 5.121.879C22 5.257 22 6.672 22 9.5v4c0 2.828 0 4.243-.879 5.121C20.243 19.5 18.828 19.5 16 19.5h-1.086c-.346 0-.519 0-.683.027a1.5 1.5 0 0 0-.44.18c-.144.083-.27.209-.52.46l-1.57 1.57c-.63.63-.944.944-1.306 1.023a1.25 1.25 0 0 1-.79-.043c-.35-.14-.607-.514-1.122-1.262l-.92-1.333c-.221-.32-.332-.48-.475-.594a1.5 1.5 0 0 0-.47-.236C6.39 19.5 6.194 19.5 5.8 19.5c-1.398 0-2.097 0-2.648-.228a3.5 3.5 0 0 1-1.624-1.624C1 16.797 1 16.098 1 14.7V9.5c0-2.828 0-4.243.879-5.121C2.757 3.5 4.172 3.5 7 3.5z" color="currentColor"/></svg>
                        <span class="side-menu__label">Support Tickets</span>
                    </a>
                </li>
                @endcan

                @can('View Salary')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item{{ request()->routeIs('admin.salary.*') || request()->routeIs('admin.advances.*') || request()->routeIs('admin.deductions.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v18M8 7h2.5a2.5 2.5 0 0 1 0 5H8m0 0h2.5a3 3 0 0 1 0 6H8m0-11V6m0 12v1" color="currentColor"/></svg>
                        <span class="side-menu__label">Salary</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide">
                            <a href="{{ route('admin.salary.summaries') }}" class="side-menu__item{{ request()->routeIs('admin.salary.summaries*') ? ' active' : '' }}">Monthly Summaries</a>
                        </li>
                        @can('View Advances')
                        <li class="slide">
                            <a href="{{ route('admin.advances.index') }}" class="side-menu__item{{ request()->routeIs('admin.advances.*') ? ' active' : '' }}">Advances</a>
                        </li>
                        @endcan
                        @can('View Deductions')
                        <li class="slide">
                            <a href="{{ route('admin.deductions.index') }}" class="side-menu__item{{ request()->routeIs('admin.deductions.*') ? ' active' : '' }}">Deductions</a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan

                @can('View Finance')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item{{ request()->routeIs('admin.finance.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9h18M3 15h18M12 3v18M3 3h18v18H3z" color="currentColor"/></svg>
                        <span class="side-menu__label">Finance</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide">
                            <a href="{{ route('admin.finance.revenue.index') }}" class="side-menu__item{{ request()->routeIs('admin.finance.revenue.*') ? ' active' : '' }}">Revenue</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('admin.finance.expenses.index') }}" class="side-menu__item{{ request()->routeIs('admin.finance.expenses.*') ? ' active' : '' }}">Expenses</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('admin.finance.pl') }}" class="side-menu__item{{ request()->routeIs('admin.finance.pl') ? ' active' : '' }}">Profit & Loss</a>
                        </li>
                    </ul>
                </li>
                @endcan

                @can('View Reports')
                <li class="slide">
                    <a href="{{ route('admin.reports.index') }}" class="side-menu__item{{ request()->routeIs('admin.reports.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3M9 17l2 2 4-4m-6 4H3m6 0v4" color="currentColor"/></svg>
                        <span class="side-menu__label">Reports</span>
                    </a>
                </li>
                @endcan

                <li class="slide__category"><span class="category-name">Management</span></li>

                @can('View Roles')
                <li class="slide">
                    <a href="{{ route('admin.roles.index') }}" class="side-menu__item{{ request()->routeIs('admin.roles.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15a3 3 0 1 0 0-6a3 3 0 0 0 0 6" color="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.622 10.395c-.905-3.395-3.562-5.395-7.622-5.395s-6.717 2-7.622 5.395c-.905 3.395.295 8.395 7.622 8.395s8.527-5 7.622-8.395" color="currentColor"/></svg>
                        <span class="side-menu__label">Roles & Permissions</span>
                    </a>
                </li>
                @endcan

                @can('View Users')
                <li class="slide">
                    <a href="{{ route('admin.users.index') }}" class="side-menu__item{{ request()->routeIs('admin.users.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.578 15.482c-1.416 0-2.818.596-3.905 1.645a1 1 0 0 0-.293.707V20a1 1 0 0 0 1 1h17.64a1 1 0 0 0 1-1v-2.166a1 1 0 0 0-.293-.707c-1.087-1.049-2.489-1.645-3.905-1.645z" color="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12.13 15.482h-.26c-2.785 0-5.04-2.255-5.04-5.04V8.52c0-2.785 2.255-5.04 5.04-5.04h.26c2.785 0 5.04 2.255 5.04 5.04v1.922c0 2.785-2.255 5.04-5.04 5.04" color="currentColor"/></svg>
                        <span class="side-menu__label">Admin Users</span>
                    </a>
                </li>
                @endcan

                @can('View Settings')
                <li class="slide">
                    <a href="{{ route('admin.settings.index') }}" class="side-menu__item{{ request()->routeIs('admin.settings.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21.318 7.141l-.494-.856c-.373-.648-.56-.972-.878-1.101c-.317-.13-.676-.027-1.395.176l-1.22.344c-.459.106-.94.046-1.358-.17l-.337-.194a2 2 0 0 1-.788-.967l-.334-.998c-.22-.66-.33-.99-.591-1.178c-.261-.19-.609-.19-1.303-.19h-1.115c-.694 0-1.041 0-1.303.19" color="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.52 12a3.5 3.5 0 1 1-7 0a3.5 3.5 0 0 1 7 0" color="currentColor"/></svg>
                        <span class="side-menu__label">Settings</span>
                    </a>
                </li>
                @endcan

                @can('View App Update')
                <li class="slide">
                    <a href="{{ route('admin.app-update.index') }}" class="side-menu__item{{ request()->routeIs('admin.app-update.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 16V4m0 12l-3.5-3.5M12 16l3.5-3.5M4.5 17v1.5A2.5 2.5 0 0 0 7 21h10a2.5 2.5 0 0 0 2.5-2.5V17" color="currentColor"/></svg>
                        <span class="side-menu__label">App Update</span>
                    </a>
                </li>
                @endcan

                @can('View Backups')
                <li class="slide">
                    <a href="javascript:void(0);" id="backup-download-trigger" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v12m0 0l4-4m-4 4l-4-4M4.5 17v1.5A2.5 2.5 0 0 0 7 21h10a2.5 2.5 0 0 0 2.5-2.5V17" color="currentColor"/></svg>
                        <span class="side-menu__label">Backup</span>
                    </a>
                </li>
                @endcan

                <li class="slide__category"><span class="category-name">Account</span></li>
                <li class="slide">
                    <a href="{{ route('admin.profile.index') }}" class="side-menu__item{{ request()->routeIs('admin.profile.*') ? ' active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 13a3 3 0 1 0 0-6a3 3 0 0 0 0 6" color="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.578 15.482c-1.416 0-2.818.596-3.905 1.645a1 1 0 0 0-.293.707V20a1 1 0 0 0 1 1h17.64a1 1 0 0 0 1-1v-2.166a1 1 0 0 0-.293-.707c-1.087-1.049-2.489-1.645-3.905-1.645z" color="currentColor"/></svg>
                        <span class="side-menu__label">Profile</span>
                    </a>
                </li>

                @can('View Action Logs')
                    @if(auth()->user()->hasRole('Admin Developing-Team'))
                        <li class="slide__category"><span class="category-name">Development</span></li>
                        <li class="slide">
                            <a href="{{ route('admin.action-logs.index') }}" class="side-menu__item{{ request()->routeIs('admin.action-logs.*') ? ' active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0a9 9 0 0 1 18 0" color="currentColor"/></svg>
                                <span class="side-menu__label">Action Logs</span>
                            </a>
                        </li>
                    @endif
                @endcan
            </ul>
            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
    </div>
</aside>
