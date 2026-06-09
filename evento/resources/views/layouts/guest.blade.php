<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evento - Bienvenue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-prestige sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fs-3" href="/">
                <span>E</span>vento
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="/events">Explorer</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link px-3" href="/dashboard">Dashboard</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link px-3" href="/login">Connexion</a></li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary px-4 py-2" href="/register">Nous rejoindre</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(Request::is('/') || Request::is('welcome'))
        @yield('content')
    @else
        <div class="container py-4">
            @yield('content')
        </div>
    @endif

    <footer class="footer-prestige mt-5">
        <div class="container text-center">
            <div class="mb-4">
                <a href="#" class="footer-social-icon"><i class="bi bi-facebook"></i></a>
                <a href="#" class="footer-social-icon"><i class="bi bi-twitter-x"></i></a>
                <a href="#" class="footer-social-icon"><i class="bi bi-instagram"></i></a>
                <a href="#" class="footer-social-icon"><i class="bi bi-linkedin"></i></a>
            </div>
            <p class="text-muted small mb-0">&copy;
                <script>
                    document.write(new Date().getFullYear());
                </script>
                Evento - Plateforme intelligente de gestion d’événements et de participation. Tous droits réservés.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
