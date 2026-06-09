<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evento - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- ─── Mobile top bar (< 768px) ─────────────────────────── -->
<header class="mobile-top-bar d-flex d-md-none align-items-center justify-content-between px-4"
        style="height:56px; background:var(--bg-card); border-bottom:1px solid var(--border-color); position:sticky; top:0; z-index:1040;">
    <a href="/" class="navbar-brand" style="font-family:'Instrument Serif',serif; font-size:1.25rem; color:var(--text-dark); text-decoration:none;">Evento</a>
    <button class="btn-ghost d-flex align-items-center justify-content-center"
            style="width:36px;height:36px;"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#sidebarMenu"
            aria-controls="sidebarMenu">
        <i class="bi bi-list" style="font-size:1.2rem;"></i>
    </button>
</header>

<!-- ─── Page wrapper ──────────────────────────────────────── -->
<div class="evento-layout">

    <!-- SIDEBAR -->
    <nav class="evento-sidebar offcanvas-md offcanvas-start" id="sidebarMenu" tabindex="-1" aria-labelledby="sidebarMenuLabel">

        <!-- Offcanvas header (mobile only) -->
        <div class="offcanvas-header d-md-none px-4 pt-4 pb-2">
            <span class="offcanvas-title navbar-brand" id="sidebarMenuLabel"
                  style="font-family:'Instrument Serif',serif; font-size:1.25rem; color:var(--text-dark);">Evento</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"></button>
        </div>

        <!-- Desktop logo -->
        <a href="/" class="sidebar-desktop-logo d-none d-md-block">Evento</a>

        <!-- Nav items -->
        <ul class="sidebar-nav-list">
            <li>
                <a class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>
            </li>
            <li>
                <a class="sidebar-link {{ request()->is('events*') && !request()->is('events/create') ? 'active' : '' }}" href="/events">
                    <i class="bi bi-calendar-event"></i><span>Événements</span>
                </a>
            </li>
            <li>
                <a class="sidebar-link {{ request()->is('calendar') ? 'active' : '' }}" href="/calendar">
                    <i class="bi bi-calendar3"></i><span>Calendrier</span>
                </a>
            </li>

            @if(auth()->user()->isAdmin())
            <li class="sidebar-section-label">Administration</li>
            <li>
                <a class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                    <i class="bi bi-speedometer2"></i><span>Admin Dash</span>
                </a>
            </li>
            <li>
                <a class="sidebar-link {{ request()->is('admin/users') ? 'active' : '' }}" href="/admin/users">
                    <i class="bi bi-people"></i><span>Utilisateurs</span>
                </a>
            </li>
            <li>
                <a class="sidebar-link {{ request()->is('admin/reports') ? 'active' : '' }}" href="/admin/reports">
                    <i class="bi bi-bar-chart"></i><span>Rapports</span>
                </a>
            </li>
            <li>
                <a class="sidebar-link {{ request()->is('admin/events/create') ? 'active' : '' }}" href="/admin/events/create">
                    <i class="bi bi-plus-circle"></i><span>Nouvel Événement</span>
                </a>
            </li>
            @endif
        </ul>

        <!-- Logout -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <i class="bi bi-box-arrow-right"></i><span>Déconnexion</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="evento-main">

        <!-- Page header bar -->
        <div class="evento-page-header">
            <h1 class="evento-page-title">@yield('title')</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="evento-greeting">Bonjour, <strong>{{ auth()->user()->nom }}</strong></span>
                @if(auth()->user()->isAdmin())
                    <a href="/admin/events/create" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Nouvel événement
                    </a>
                @endif
            </div>
        </div>

        <!-- Flash messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page content -->
        @yield('content')

    </main>
</div><!-- /.evento-layout -->

<!-- Cancel event modal (global, reused by all admin pages) -->
<div class="modal fade" id="cancelEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <div class="modal-warning-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="modal-body pt-2">
                <h5 class="fw-700 mb-2" style="color:var(--text-dark);font-size:1.05rem;">Annuler cet événement ?</h5>
                <p class="mb-0" style="font-size:.9rem;color:var(--text-secondary);">
                    Cette action est irréversible. L'événement
                    <strong class="modal-event-name"></strong>
                    sera marqué comme annulé et les participants seront notifiés.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmCancelBtn">
                    Oui, annuler l'événement
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>