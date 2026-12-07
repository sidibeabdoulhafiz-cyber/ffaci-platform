<?php

// Lean French validation messages for the rules used on the public site.
// Anything missing falls back to English (APP_FALLBACK_LOCALE).
return [
    'accepted' => 'Le champ :attribute doit être accepté.',
    'before' => 'Le champ :attribute doit être une date antérieure au :date.',
    'date' => "Le champ :attribute n'est pas une date valide.",
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'enum' => "La valeur sélectionnée pour :attribute n'est pas valide.",
    'exists' => "La valeur sélectionnée pour :attribute n'est pas valide.",
    'image' => 'Le champ :attribute doit être une image.',
    'max' => [
        'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'numeric' => 'Le champ :attribute ne doit pas être supérieur à :max.',
        'array' => 'Le champ :attribute ne doit pas contenir plus de :max éléments.',
    ],
    'regex' => "Le format du champ :attribute n'est pas valide.",
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être une chaîne de caractères.',

    'attributes' => [
        'nom' => 'nom',
        'prenom' => 'prénom',
        'email' => 'e-mail',
        'message' => 'message',
        'whatsapp' => 'WhatsApp',
        'sexe' => 'sexe',
        'parcours_id' => 'parcours',
        'pays_id' => 'nationalité',
        'date_naissance' => 'date de naissance',
        'consentement' => 'consentement',
        'photoCni' => 'photo de la CNI',
        'today' => "aujourd'hui",
    ],
];
