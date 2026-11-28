<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Nunito:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Menu</title>
</head>
<nav>
    <ul>
        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Accueil</a>
        </li>
        <li><a href="{{ route('matieres.index') }}"
                class="{{ request()->routeIs('matieres.*') ? 'active' : '' }}">Matières</a></li>
        <li><a href="{{ route('lecture.index') }}"
                class="{{ request()->routeIs('lecture.*') ? 'active' : '' }}">Fiches</a></li>
        <li><a href="{{ route('annales.index') }}"
                class="{{ request()->routeIs('annales.*') ? 'active' : '' }}">Annales</a></li>
        <li><a href="{{ route('veille') }}" class="{{ request()->routeIs('veille') ? 'active' : '' }}">Veille
                technologique</a></li>
    </ul>
</nav>

<main class="container">
    <div class="breadcrumb">@yield('breadcrumb')</div>
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif
    @yield('content')
</main>

</html>