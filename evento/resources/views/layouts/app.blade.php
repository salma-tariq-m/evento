<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evento - Smart Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="px-4 mb-4">
                        <h3 class="fw-bold" style="color: var(--orange);">Evento</h3>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('events*') && !request()->is('events/create') ? 'active' : '' }}" href="/events">
                                <i class="bi bi-calendar-event me-2"></i> Événements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('calendar') ? 'active' : '' }}" href="/calendar">
                                <i class="bi bi-calendar3 me-2"></i> Calendrier
                            </a>
                        </li>
                        
                        @if(auth()->user()->isAdmin())
                        <li class="nav-item mt-4 px-3 mb-2">
                            <span class="text-uppercase small fw-bold text-muted">Administration</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                                <i class="bi bi-grid-1x2-fill me-2"></i> Admin Dash
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}" href="/admin/users">
                                <i class="bi bi-people me-2"></i> Utilisateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/reports') ? 'active' : '' }}" href="/admin/reports">
                                <i class="bi bi-bar-chart me-2"></i> Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/events/create') ? 'active' : '' }}" href="/admin/events/create">
                                <i class="bi bi-plus-circle me-2"></i> Nouvel Événement
                            </a>
                        </li>
                        @endif
                    </ul>
                    
                    <div class="mt-5 px-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                                <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2 text-navy">@yield('title')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="me-2 d-flex align-items-center">
                            <span class="me-3 text-muted">Bonjour, <strong>{{ auth()->user()->nom }}</strong></span>
                            @if(auth()->user()->isAdmin())
                                <a href="/admin/events/create" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Nouvel événement
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
