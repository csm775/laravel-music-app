<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'array' => 'Le champ :attribute doit être une liste.',
    'distinct' => 'Le champ :attribute contient un doublon.',
    'in' => 'La valeur choisie pour le champ :attribute est invalide.',
    'file' => 'Le champ :attribute doit être un fichier.',
    'image' => 'Le champ :attribute doit être une image.',
    'mimes' => 'Le champ :attribute doit être un fichier de type : :values.',
    'uploaded' => "L'envoi du fichier :attribute a échoué. Il est peut-être trop lourd.",
    'max' => [
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
    ],

    'attributes' => [
        'title' => 'titre',
        'artist' => 'artiste',
        'genre' => 'genre',
        'country' => 'pays',
        'image' => 'pochette',
        'audio' => 'audio',
        'name' => 'nom',
        'tracks' => 'morceaux',
        'tracks.*' => 'morceaux',
    ],
];
