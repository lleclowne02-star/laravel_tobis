@props(['ressource', 'element'])
<div class="action-group">
    <a class="btn btn-sm btn-outline-primary" href="{{ route("admin.$ressource.edit", $element) }}">Modifier</a>
    <form method="post" action="{{ route("admin.$ressource.destroy", $element) }}" data-confirmation="Supprimer cet élément ?">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
    </form>
</div>
