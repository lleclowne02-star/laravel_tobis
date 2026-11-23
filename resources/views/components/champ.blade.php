@props(['nom', 'label', 'valeur' => '', 'type' => 'text'])
<div>
    <label for="{{ $nom }}">{{ $label }}</label>
    <input id="{{ $nom }}" name="{{ $nom }}" type="{{ $type }}" class="form-control" value="{{ old($nom, $valeur) }}" required {{ $attributes }}>
</div>
