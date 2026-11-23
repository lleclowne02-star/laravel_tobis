@extends('layouts.espace')
@section('title', 'Réservations des clients')
@section('espace')
<h1>Réservations des clients</h1>
<div class="mt-4">
    <x-reservations :reservations="$reservations" :admin="true"/>
</div>
@endsection
