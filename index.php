<?php

$words1 = [
    'vostro',
    67,
    'essere',
    'colle',
    'mi',
    'sempre',
    [
        'oscura',
        'era',
        89,
        [
            'mezzo',
            'E'
        ],
        'ritrovai',
        'per'
    ],
    'diritta'
];

$words2 = [
    'elemento1' => 25.89,
    'elemento2' => 'possa',
    'elemento3' => [
        'Virgilio',
        'Favore',
        'favore',
        ['fortuna']
    ],
    'fine' => '!'
];

$mancanti = [
    'Nel',
    'di',
    'cammin',
    'di',
    'nostra',
    'vita',
    'una',
    'selva',
    "che'",
    'la',
    'via',
    'smarrita'
];

$results = $mancanti[0] . " " . 
           $words1[6][3][0] . " " . 
           $mancanti[1] . " " . 
           $mancanti[2] . " " . 
           $mancanti[3] . " " . 
           $mancanti[4] . " " . 
           $mancanti[5] . " " . 
           $words1[4] . " " . 
           $words1[6][4] . " " . 
           $words1[6][5] . " " . 
           $mancanti[6] . " " . 
           $mancanti[7] . " " . 
           $words1[6][0] . ", " . 
           $mancanti[8] . " " . 
           $mancanti[9] . " " . 
           $words1[7] . " " . 
           $mancanti[10] . " " . 
           $words1[6][1] . " " . 
           $mancanti[11] . ".";

echo $results;

?>