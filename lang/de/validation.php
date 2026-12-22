<?php

// Minimal German messages for the rules this API uses. Extend as needed.
return [
    'required' => ':attribute ist ein Pflichtfeld.',
    'string' => ':attribute muss ein Text sein.',
    'integer' => ':attribute muss eine ganze Zahl sein.',
    'numeric' => ':attribute muss eine Zahl sein.',
    'boolean' => ':attribute muss wahr oder falsch sein.',
    'in' => 'Der gewählte Wert für :attribute ist ungültig.',
    'prohibited' => ':attribute darf nicht ausgefüllt werden.',
    'between' => [
        'numeric' => ':attribute muss zwischen :min und :max liegen.',
        'string' => ':attribute muss zwischen :min und :max Zeichen lang sein.',
    ],
    'min' => [
        'numeric' => ':attribute muss mindestens :min sein.',
        'string' => ':attribute muss mindestens :min Zeichen lang sein.',
    ],
    'max' => [
        'numeric' => ':attribute darf höchstens :max sein.',
        'string' => ':attribute darf höchstens :max Zeichen lang sein.',
    ],
    'attributes' => [
        'name' => 'Name',
        'kommentar' => 'Kommentar',
        'sterne' => 'Kundenbewertung',
        'halal_sterne' => 'Halal-Bewertung',
    ],
];
