<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="cfKEsMIfxwFRVAhQXaVEJ1udj4SKWM_vhURBP6Qeb_E" />
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="description" content="Doc Tracker is a comprehensive Document Tracking System designed for secure product management and stage tracking.">
    
    <title>@yield('title', 'Doc Tracker - Document Tracking System')</title>
    
    <link rel="icon" href="{{ asset('Dashboard/assets/img/favicon.svg') }}" type="image/svg+xml" />

    <!-- Fonts and icons: direct stylesheet so icons render on first paint -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="{{ asset('Dashboard/assets/css/bootstrap.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/bootstrap.min.css')) }}-20261224m5">
    <link rel="preload" as="style" href="{{ asset('Dashboard/assets/css/kaiadmin.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/kaiadmin.min.css')) }}-20261224m5">
    <link rel="preload" as="style" href="{{ asset('Dashboard/assets/css/fonts.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/fonts.min.css')) }}-20261224m5">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('Dashboard/assets/css/fonts.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/fonts.min.css')) }}-20261224m5" />

    <!-- CSS Files (versioned for long cache) -->
    <link rel="stylesheet" href="{{ asset('Dashboard/assets/css/bootstrap.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/bootstrap.min.css')) }}-20261224m5" />
    <link rel="stylesheet" href="{{ asset('Dashboard/assets/css/plugins.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/plugins.min.css')) }}-20261224m5" />
    <link rel="stylesheet" href="{{ asset('Dashboard/assets/css/kaiadmin.min.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/kaiadmin.min.css')) }}-20261224m5" />
    <link rel="stylesheet" href="{{ asset('Dashboard/assets/css/custom.css') }}?v={{ @filemtime(public_path('Dashboard/assets/css/custom.css')) }}-20261224m5" />
    
    @stack('styles')
<style>
/* Critical CSS: avoid unstyled flash + profile dropdown above chat card */
body{background:#f5f7fb;margin:0;font-family:'Public Sans',system-ui,sans-serif}
#page-loader{position:fixed;inset:0;background:#f5f7fb;z-index:9999;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:14px;transition:opacity .25s}
#page-loader.done{opacity:0;pointer-events:none}
.loading-dots{display:inline-flex;align-items:center;justify-content:center;gap:12%;color:#1572e8;--duration:1.4s;--delay:.2s}.loading-dot{aspect-ratio:1;flex-grow:1;border-radius:9999px;background:currentColor;animation:loadingDotsBlink var(--duration) infinite both}.loading-dot:nth-child(2){animation-delay:calc(var(--delay)*1)}.loading-dot:nth-child(3){animation-delay:calc(var(--delay)*2)}@keyframes loadingDotsBlink{0%,100%{opacity:.2}20%{opacity:1}}
#page-loader .pl-txt{color:#5a6b84;font-size:14px}
@keyframes plspin{to{transform:rotate(360deg)}}
.main-header{z-index:1040 !important}
.topbar-user{position:relative}
.topbar-user .dropdown-menu{z-index:3000 !important;position:absolute}
.sidebar-wrapper{padding-bottom:24px}
</style></head>
<body>
<div id="page-loader" aria-label="Loading"><span class="loading-dots" role="status" style="width:72px"><span class="loading-dot"></span><span class="loading-dot"></span><span class="loading-dot"></span></span><div class="pl-txt">Loading…</div></div>
<noscript><style>#page-loader{display:none}</style></noscript>
<script>(function(){var hide=function(){var l=document.getElementById('page-loader');if(l){l.classList.add('done');setTimeout(function(){l.remove()},300)}};window.addEventListener('load',hide);setTimeout(hide,4000);})();</script>
    <div class="wrapper">
        <div class="sidebar-overlay-backdrop"></div>
        <script>
            // Apply sidebar state immediately to prevent flicker
            if (localStorage.getItem('sidebar_collapsed') === 'true') {
                document.querySelector('.wrapper').classList.add('sidebar_minimize');
            }
        </script>
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                    <a href="{{ route('products.index') }}" class="logo">
                        <span class="navbar-brand text-white fw-bold" style="font-size: 1.2rem;">
                            Doc Tracker
                        </span>
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar" aria-label="Toggle Sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler" aria-label="Toggle Sidenav">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more" aria-label="More Options">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
                <!-- End Logo Header -->
            </div>
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        
                        <!-- Document Management Section -->
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Document Management</h4>
                        </li>
                        <li class="nav-item {{ request()->routeIs('products.daily') ? 'active' : '' }}">
                            <a href="{{ route('products.daily') }}">
                                <i class="fas fa-inbox"></i>
                                <p>Daily Documents</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('products.pending') ? 'active' : '' }}">
                            <a href="{{ route('products.pending') }}">
                                <i class="fas fa-tasks"></i>
                                <p>Pending Documents</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('products.submitted') ? 'active' : '' }}">
                            <a href="{{ route('products.submitted') }}">
                                <i class="fas fa-check-circle"></i>
                                <p>Submitted Documents</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
                            <a href="{{ route('products.index') }}">
                                <i class="fas fa-folder-open"></i>
                                <p>All Documents</p>
                            </a>
                        </li>

                        <!-- Vials & Injections Section -->
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Vials Management</h4>
                        </li>
                        <li class="nav-item {{ request()->routeIs('injection_details.daily') ? 'active' : '' }}">
                            <a href="{{ route('injection_details.daily') }}">
                                <i class="fas fa-stream"></i>
                                <p>Daily Vials Data</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('injection_details.index') ? 'active' : '' }}">
                            <a href="{{ route('injection_details.index') }}">
                                <i class="fas fa-database"></i>
                                <p>All Vials Data</p>
                            </a>
                        </li>
                        
                        <!-- Operations & Actions Section -->
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Operations & Actions</h4>
                        </li>
                        @php
                            $isAddNewActive = request()->routeIs('products.create') || request()->routeIs('injection_details.create');
                        @endphp
                        <li class="nav-item {{ $isAddNewActive ? 'active' : '' }}">
                            <a data-bs-toggle="collapse" href="#addNewNav" class="{{ $isAddNewActive ? '' : 'collapsed' }}" aria-expanded="{{ $isAddNewActive ? 'true' : 'false' }}">
                                <i class="fas fa-plus-circle"></i>
                                <p>Add New</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse {{ $isAddNewActive ? 'show' : '' }}" id="addNewNav">
                                <ul class="nav nav-collapse">
                                    <li class="{{ request()->routeIs('products.create') ? 'active' : '' }}">
                                        <a href="{{ route('products.create') }}">
                                            <span class="sub-item">Add New Document</span>
                                        </a>
                                    </li>
                                    <li class="{{ request()->routeIs('injection_details.create') ? 'active' : '' }}">
                                        <a href="{{ route('injection_details.create') }}">
                                            <span class="sub-item">Add Manual Vial</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item {{ request()->routeIs('sap-errors.*') ? 'active' : '' }}">
                            <a href="{{ route('sap-errors.index') }}">
                                <i class="fas fa-shield-alt"></i>
                                <p>SAP Errors</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                            <a href="{{ route('chat.index') }}">
                                <i class="fas fa-comments"></i>
                                <p>Work Notes</p>
                                <span id="chatSidebarUnreadBadge" class="sidebar-unread-pill d-none" style="min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; background-color: #3b82f6; color: #ffffff; font-size: 11px; font-weight: 600; display: none; align-items: center; justify-content: center; line-height: 1; margin-left: auto;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#exportNav" class="collapsed" aria-expanded="false">
                                <i class="fas fa-cloud-download-alt"></i>
                                <p>Export Data</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="exportNav">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="{{ route('products.export') }}">
                                            <span class="sub-item">Document Data (Excel)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('injection_details.export') }}">
                                            <span class="sub-item">Vials Data (Excel)</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                        <li class="nav-item {{ request()->routeIs('products.trash') ? 'active' : '' }}">
                            <a href="{{ route('products.trash') }}">
                                <i class="fas fa-trash-alt"></i>
                                <p>Recycle Bin</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="{{ route('products.index') }}" class="logo">
                            <span class="navbar-brand text-white fw-bold">
                                Doc Tracker
                            </span>
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                    <!-- End Logo Header -->
                </div>
                
                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <!-- Useful Topbar Elements (Mobile & Desktop) -->
                        @php
                            $visibleIds = auth()->user()?->getVisibleUserIds() ?? [];
                            $pendingCount = !empty($visibleIds) ? \App\Models\Product::whereIn('user_id', $visibleIds)->where('status', 'pending')->count() : 0;
                            $submittedCount = !empty($visibleIds) ? \App\Models\Product::whereIn('user_id', $visibleIds)->where('status', 'submitted')->count() : 0;
                            $activeSessionsCount = 0;
                            if (auth()->check() && config('session.driver') === 'database' && \Illuminate\Support\Facades\Schema::hasTable('sessions')) {
                                $activeSessionsCount = \Illuminate\Support\Facades\DB::table('sessions')
                                    ->where('user_id', auth()->id())
                                    ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime', 120))->timestamp)
                                    ->count();
                            }
                        @endphp
                        <div class="d-flex align-items-center gap-2 ms-1 ms-md-3">
                            <a href="{{ route('products.pending') }}" class="topbar-stat-pill bg-warning text-dark shadow-sm" title="{{ $pendingCount }} Pending Documents">
                                <i class="fas fa-hourglass-half me-1"></i> 
                                <span>{{ $pendingCount }}</span>
                                <span class="d-none d-sm-inline ms-1">Pending</span>
                            </a>
                            <a href="{{ route('products.submitted') }}" class="topbar-stat-pill bg-success text-white shadow-sm" title="{{ $submittedCount }} Submitted Documents">
                                <i class="fas fa-check-double me-1"></i> 
                                <span>{{ $submittedCount }}</span>
                                <span class="d-none d-sm-inline ms-1">Submitted</span>
                            </a>
                        </div>

                        <ul class="navbar-nav topbar-nav ms-auto align-items-center">
                            <li class="nav-item me-2">
                                <a href="{{ route('profile.edit') }}#active-sessions" class="topbar-stat-pill bg-primary text-white shadow-sm" title="{{ $activeSessionsCount }} Active Sessions — systems currently logged in">
                                    <i class="fas fa-desktop me-1"></i>
                                    <span>{{ $activeSessionsCount }}</span>
                                    <span class="d-none d-md-inline ms-1">Devices</span>
                                </a>
                            </li>
                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                    <div class="avatar-sm">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Profile" class="avatar-img rounded-circle border border-2 border-white" width="40" height="40">
                                        @elseif(Auth::user()->email === 'admin@hamzaka.me')
                                            <img src="{{ asset('Dashboard/assets/img/profile_img/admin.png') }}" alt="Profile" class="avatar-img rounded-circle" width="40" height="40">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="Profile" class="avatar-img rounded-circle" width="40" height="40">
                                        @endif
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7">Hi,</span>
                                        <span class="fw-bold">{{ Auth::user()->name }}</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user dropdown-menu-end animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    @if(Auth::user()->avatar)
                                                        <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Profile" class="avatar-img rounded" style="width: 50px; height: 50px; object-fit: cover;" width="50" height="50">
                                                    @elseif(Auth::user()->email === 'admin@hamzaka.me')
                                                        <img src="{{ asset('Dashboard/assets/img/profile_img/admin.png') }}" alt="Profile" class="avatar-img rounded" style="width: 50px; height: 50px; object-fit: cover;" width="50" height="50">
                                                    @else
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="Profile" class="avatar-img rounded" style="width: 50px; height: 50px; object-fit: cover;" width="50" height="50">
                                                    @endif
                                                </div>
                                                <div class="u-text">
                                                    <h4>{{ Auth::user()->name }}</h4>
                                                    <p class="text-muted">{{ Auth::user()->email }}</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                <i class="fas fa-cog me-2"></i>Profile Settings
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                                </button>
                                            </form>
                                        </li>
                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- End Navbar -->
            </div>

            <div class="container">
                <div class="page-inner">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Validation Errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            @yield('modals')

            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <div class="copyright">
                        {{ date('Y') }} © Doc Tracker - Document Tracking System
                    </div>
                    <div>
                        Powered by <a href="https://dezignwise.com" target="_blank" class="text-decoration-none">Dezignwise</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Core JS Files -->
    <script src="{{ asset('Dashboard/assets/js/core/jquery-3.7.1.min.js') }}?v=20261224m5"></script>
    <script src="{{ asset('Dashboard/assets/js/core/popper.min.js') }}?v=20261224m5"></script>
    <script src="{{ asset('Dashboard/assets/js/core/bootstrap.min.js') }}?v=20261224m5"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('Dashboard/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}?v=20261224m5"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('Dashboard/assets/js/kaiadmin.min.js') }}?v=20261224m5"></script>

    <!-- jQuery Datatables -->
    <script src="{{ asset('Dashboard/assets/js/plugin/datatables/datatables.min.js') }}?v=20261224m5"></script>

    <script>
        $(document).ready(function() {
            // Prevent sidebar from auto-expanding on hover when collapsed
            $('.sidebar').off('mouseenter mouseleave');

            // Force correct toggle icon on initial load if collapsed
            if ($('.wrapper').hasClass('sidebar_minimize')) {
                $('.toggle-sidebar').html('<i class="gg-menu-right"></i>');
                $('.toggle-sidebar').addClass('toggled');
            }

            // Add tooltips to sidebar items
            $('.sidebar .nav-item a').each(function() {
                var title = $(this).find('p').text().trim();
                if (title) {
                    $(this).attr('title', title);
                    new bootstrap.Tooltip(this, {
                        placement: 'right',
                        trigger: 'hover'
                    });
                }
            });

            // Only show tooltips if sidebar is collapsed
            $('.sidebar .nav-item a').on('show.bs.tooltip', function (e) {
                if (!$('.wrapper').hasClass('sidebar_minimize')) {
                    e.preventDefault();
                }
            });

            // Keep the same toggle icon for collapse/expand and save state
            $('.toggle-sidebar').on('click', function() {
                setTimeout(function() {
                    $('.toggle-sidebar').html('<i class="gg-menu-right"></i>');
                    
                    if ($('.wrapper').hasClass('sidebar_minimize')) {
                        localStorage.setItem('sidebar_collapsed', 'true');
                        $('.toggle-sidebar').addClass('toggled');
                    } else {
                        localStorage.setItem('sidebar_collapsed', 'false');
                        $('.toggle-sidebar').removeClass('toggled');
                    }
                }, 10);
            });

            // Close mobile sidebar when backdrop is tapped
            $('.sidebar-overlay-backdrop').on('click', function() {
                $('html').removeClass('nav_open');
                $('.sidebar').removeClass('active');
            });

            // Real-Time Chat Unread Count in Sidebar
            window.updateChatSidebarBadge = function(count) {
                const badge = document.getElementById('chatSidebarUnreadBadge');
                if (!badge) return;
                const num = parseInt(count, 10) || 0;
                if (num <= 0) {
                    badge.style.display = 'none';
                    badge.classList.add('d-none');
                    badge.textContent = '';
                } else {
                    badge.textContent = num > 99 ? '99+' : num;
                    badge.style.display = 'inline-flex';
                    badge.classList.remove('d-none');
                }
            };

            window.pollSidebarUnreadCount = function() {
                if (document.getElementById('chatMainCard') || window.isChatOpenAndActive) {
                    window.updateChatSidebarBadge(0);
                    return;
                }
                const persona = localStorage.getItem('chat_active_persona') || '';
                fetch('{{ route("chat.unreadCount") }}?user=' + encodeURIComponent(persona), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data && typeof data.unread_count === 'number') {
                        window.updateChatSidebarBadge(data.unread_count);
                    }
                })
                .catch(function() {});
            };

            setInterval(window.pollSidebarUnreadCount, 4000);
            window.pollSidebarUnreadCount();
        });
    </script>

    @stack('scripts')
</body>
</html>
