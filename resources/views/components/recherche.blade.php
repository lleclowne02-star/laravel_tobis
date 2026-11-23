@props(['destinations', 'accueil' => false])
<form class="search-card {{ $accueil ? 'home-search' : '' }}" action="{{ route('horaires') }}" method="get" aria-label="Rechercher un voyage">
    @if($accueil)<h2><span class="square-icon"><x-icon name="ticket" :size="19"/></span> Rechercher un trajet</h2>
    @endif
    <div class="search-grid">
        @if($accueil)
            <div>
                <span class="field-label">Départ</span>
                <div class="field-with-icon fixed-field">
                    <x-icon name="origin"/><span>Essaouira</span>
                </div>
                <input type="hidden" name="depart" value="Essaouira">
            </div>
        @endif
        <div>
            <label for="destination">Destination</label>
            <div class="field-with-icon">
                <x-icon name="pin"/>
                <select class="form-select" id="destination" name="destination">
                    <option value="">{{ $accueil ? 'Choisir une destination' : 'Toutes les destinations' }}</option>
                    @foreach($destinations as $destination)
                        <option value="{{ $destination }}" @selected(request('destination') === $destination)>{{ $destination }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="date">Date de départ</label>
            <div class="field-with-icon date-field">
                <x-icon name="calendar"/>
                <input class="form-control" id="date" type="date" name="date" value="{{ request('date') }}" min="{{ today()->toDateString() }}">
            </div>
        </div>
        @if(!$accueil && request('depart') === 'Essaouira')
            <input type="hidden" name="depart" value="Essaouira">
        @endif
        <button class="btn btn-primary search-button"><x-icon name="search" :size="18"/> Rechercher</button>
    </div>
</form>
