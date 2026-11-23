@extends('layouts.espace')
@section('title', 'Mes réservations')
@section('espace')
<h1>Mes réservations</h1>
<div class="mt-4">
    <x-reservations :reservations="$reservations"/>
</div>
@endsection
