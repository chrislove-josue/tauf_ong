<?php

return [
    'title' => 'Test de connaissances ONG TAUF',
    'intro' => 'Vous pensez connaître l’ONG TAUF et ses programmes ? Répondez à ces quelques questions et découvrez votre résultat. Vos réponses sont enregistrées pour nous aider à mieux faire connaître nos actions.',
    'questions' => [
        [
            'question' => 'Quelle est la mission principale de l’ONG TAUF ?',
            'options' => [
                'Organiser des tournois sportifs',
                'Promouvoir l’éducation et la francophonie au Bénin',
                'Commercialiser des livres',
            ],
            'answer' => 1,
            'explanation' => 'L’ONG TAUF œuvre pour l’éducation, la langue française et la culture au Bénin.',
        ],
        [
            'question' => 'Quel est le programme phare de l’ONG TAUF ?',
            'options' => [
                'La Dictée PGL Bénin',
                'Le Concours d’idées entrepreneuriales',
                'Les bibliothèques solidaires',
            ],
            'answer' => 0,
            'explanation' => 'La Dictée PGL Bénin rassemble chaque année des milliers d’élèves autour de la langue française.',
        ],
        [
            'question' => 'À quoi sert le programme « Éveil à la lecture » ?',
            'options' => [
                'À former des enseignants à la dictée',
                'À donner le goût de la lecture aux plus jeunes',
                'À distribuer des ordinateurs',
            ],
            'answer' => 1,
            'explanation' => 'Ce programme propose des ateliers de lecture dans les écoles et les bibliothèques.',
        ],
        [
            'question' => 'Le Concours d’idées entrepreneuriales valorise surtout :',
            'options' => [
                'L’art oratoire',
                'La créativité et l’esprit d’initiative',
                'La mémorisation',
            ],
            'answer' => 1,
            'explanation' => 'Le concours accompagne les jeunes qui imaginent des solutions concrètes aux défis de leur communauté.',
        ],
        [
            'question' => 'Où l’ONG TAUF est-elle basée ?',
            'options' => [
                'Cotonou, Bénin',
                'Paris, France',
                'Abidjan, Côte d’Ivoire',
            ],
            'answer' => 0,
            'explanation' => 'L’ONG TAUF est une organisation béninoise basée à Cotonou.',
        ],
    ],
    'levels' => [
        ['min' => 80, 'label' => 'Excellent !', 'message' => 'Vous connaissez très bien l’ONG TAUF et ses programmes. Merci de soutenir notre mission !', 'color' => 'text-tauf-green'],
        ['min' => 50, 'label' => 'Bon résultat !', 'message' => 'Vous avez de bonnes connaissances. Explorez nos programmes pour en découvrir davantage.', 'color' => 'text-tauf-gold-dark'],
        ['min' => 0, 'label' => 'À découvrir', 'message' => 'Ne vous inquiétez pas : parcourez nos programmes et nos réalisations pour en savoir plus.', 'color' => 'text-tauf-red'],
    ],
];
