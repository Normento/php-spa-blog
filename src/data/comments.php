<?php

// Commentaires statiques pour les articles
// Structure: article_id => [commentaires]
return [
    1 => [
        [
            'id' => 1,
            'author' => 'Alexandre Martin',
            'content' => 'Excellent article ! Les nouvelles fonctionnalités de React 19 sont vraiment impressionnantes. J\'ai hâte de les tester dans mes projets.',
            'date' => '2024-01-16',
            'likes' => 12,
            'replies' => [
                [
                    'id' => 2,
                    'author' => 'Sophie Laurent',
                    'content' => 'Je suis d\'accord, surtout les Server Actions qui simplifient beaucoup le code.',
                    'date' => '2024-01-16',
                    'likes' => 5
                ]
            ]
        ],
        [
            'id' => 3,
            'author' => 'Marc Dubois',
            'content' => 'Très bon résumé des nouveautés. Merci pour ce partage !',
            'date' => '2024-01-17',
            'likes' => 8,
            'replies' => []
        ]
    ],
    2 => [
        [
            'id' => 4,
            'author' => 'Julie Bernard',
            'content' => 'L\'App Router change vraiment la donne. La migration peut être complexe mais ça vaut le coup.',
            'date' => '2024-01-13',
            'likes' => 15,
            'replies' => []
        ]
    ],
    30 => [
        [
            'id' => 5,
            'author' => 'Thomas Moreau',
            'content' => 'L\'IA dans le développement est fascinante. GitHub Copilot m\'aide énormément au quotidien.',
            'date' => '2024-01-04',
            'likes' => 23,
            'replies' => [
                [
                    'id' => 6,
                    'author' => 'Emma Rousseau',
                    'content' => 'Oui, mais il faut rester vigilant et toujours revoir le code généré.',
                    'date' => '2024-01-05',
                    'likes' => 10
                ]
            ]
        ],
        [
            'id' => 7,
            'author' => 'Pierre Leroy',
            'content' => 'Article très complet sur un sujet d\'actualité. Merci !',
            'date' => '2024-01-06',
            'likes' => 18,
            'replies' => []
        ]
    ]
];

