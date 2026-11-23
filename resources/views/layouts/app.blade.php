<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#102f50">
        <title>@yield('title', 'Transport régional à Essaouira') · LimaBus</title>
        <link rel="icon" href="{{ asset('images/limabus.svg') }}" type="image/svg+xml">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/limabus.css') }}">
        <script defer src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
        <script defer src="{{ asset('js/limabus.js') }}"></script>
    </head>
    <body>
        <a class="visually-hidden-focusable" href="#contenu">Aller au contenu</a>
        <header class="site-header">
            <nav class="container navbar navbar-expand-lg" aria-label="Navigation principale">
                <x-brand/>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-expanded="false" aria-controls="navigation" aria-label="Ouvrir le menu"><x-icon name="menu"/></button>
                <div class="collapse navbar-collapse" id="navigation">
                    <div class="navbar-nav main-links">
                        <a class="nav-link @if(request()->routeIs('accueil')) active @endif" href="{{ route('accueil') }}">Accueil</a>
                        <a class="nav-link @if(request()->routeIs('horaires')) active @endif" href="{{ route('horaires') }}">Horaires</a>
                        <a class="nav-link" href="{{ route('accueil') }}#destinations">Destinations</a>
                    </div>
                    <div class="account-links">
                        @guest
                            <a class="login-link" href="{{ route('login') }}"><x-icon name="user" :size="16"/> Connexion</a>
                            <a class="btn btn-primary" href="{{ route('register') }}">Inscription</a>
                        @else
                            <a class="login-link" href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'client.dashboard') }}">
                                <x-icon name="user" :size="16"/> Mon espace</a>
                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-primary">Déconnexion</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </nav>
        </header>
        <main id="contenu">
            @if(session('succes'))
                <div class="container mt-3">
                    <div class="alert alert-success" role="status">{{ session('succes') }}</div>
                </div>
            @endif
            @if($errors->any())
                <div class="container mt-3">
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erreur)
                                <li>{{ $erreur }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="site-footer">
            <div class="container footer-inner">
                <x-brand/>
                <span>Projet universitaire · Horaires et tarifs de démonstration</span>
                <a href="{{ route('horaires') }}">Consulter les horaires</a>
            </div>
        </footer>
    </body>
</html>
