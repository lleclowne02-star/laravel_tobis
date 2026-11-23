@extends('layouts.app')
@section('title', 'Horaires')
@section('content')
<section class="container page">
    <p class="eyebrow"><span></span> Réseau régional</p>
    <h1>Horaires des départs</h1>
    <p class="lede">Choisissez votre destination et retrouvez les places disponibles.</p>
    <x-recherche :destinations="$destinations"/>
    <div class="section-heading compact">
        <h2>{{ $voyages->total() }} {{ $voyages->total() > 1 ? 'départs' : 'départ' }}</h2>
        @if(request()->hasAny(['depart','destination','date']))
            <a href="{{ route('horaires') }}">Effacer les filtres</a>
        @endif
    </div>
    <x-voyages :voyages="$voyages"/>
    {{ $voyages->links() }}
</section>
@endsection
