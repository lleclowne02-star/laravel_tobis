<?php

return [
    'required' => 'Le champ « :attribute » est obligatoire.',
    'string' => 'Le champ « :attribute » doit contenir du texte.',
    'email' => 'Veuillez saisir une adresse e-mail valide.',
    'unique' => 'Cette valeur est déjà utilisée pour le champ « :attribute ».',
    'confirmed' => 'Les deux mots de passe doivent être identiques.',
    'integer' => 'Le champ « :attribute » doit être un nombre entier.',
    'numeric' => 'Le champ « :attribute » doit être un nombre.',
    'decimal' => 'Le prix doit avoir au maximum deux décimales.',
    'min' => ['string' => 'Le champ « :attribute » doit contenir au moins :min caractères.', 'numeric' => 'Le champ « :attribute » doit être au moins égal à :min.'],
    'max' => ['string' => 'Le champ « :attribute » ne peut dépasser :max caractères.'],
    'between' => ['numeric' => 'Le champ « :attribute » doit être compris entre :min et :max.'],
    'different' => 'La ville de départ et la destination doivent être différentes.',
    'date_format' => 'Le format du champ « :attribute » est incorrect.',
    'after' => 'Le départ doit avoir lieu dans le futur.',
    'exists' => 'L’élément choisi pour « :attribute » est introuvable.',
    'in' => 'La valeur choisie pour « :attribute » est incorrecte.',
    'uuid' => 'La référence est incorrecte. Rechargez le formulaire.',
    'attributes' => [
        'name' => 'nom', 'email' => 'adresse e-mail', 'password' => 'mot de passe', 'capacite' => 'capacité',
        'categorie' => 'catégorie', 'nombre_places' => 'nombre de places', 'ville_depart' => 'ville de départ',
        'distance_km' => 'distance', 'trajet_id' => 'trajet', 'bus_id' => 'bus', 'date_depart' => 'date de départ',
        'reference' => 'référence',
    ],
];
