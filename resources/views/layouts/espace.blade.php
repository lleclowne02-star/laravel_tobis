@extends('layouts.app')
@section('content')
<section class="container page">
    <p class="eyebrow"><span></span> {{ auth()->user()->role === 'admin' ? 'Administration LimaBus' : 'Espace voyageur' }}</p>
    <nav class="workspace-nav" aria-label="Navigation de l’espace personnel">
        @php
            $liens = auth()->user()->role === 'admin'
                ? ['admin.dashboard' => 'Vue d’ensemble', 'admin.bus.index' => 'Bus', 'admin.trajets.index' => 'Trajets', 'admin.voyages.index' => 'Départs', 'admin.reservations' => 'Réservations']
                : ['client.dashboard' => 'Vue d’ensemble', 'client.reservations.index' => 'Mes réservations', 'client.billets' => 'Mes billets', 'horaires' => 'Horaires'];
        @endphp
        @foreach($liens as $route => $texte)
            <a href="{{ route($route) }}" @class(['active' => request()->routeIs(str_replace('.index', '.*', $route))])>{{ $texte }}</a>
        @endforeach
    </nav>
    @yield('espace')
</section>
@endsection
