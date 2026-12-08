<?php

/*
 * Editable public texts ("Textes du site" in the admin).
 *
 * pages → sections → keys. Each key: [type, label, default].
 * Types: oui_non (switch), texte, texte_long (blank line = new paragraph), liste (one line per item),
 *        chiffres (value + label), cartes (title + text), image, images (several photos).
 * Defaults are the texts the committee already wrote for the site.
 */

return [
    'accueil' => [
        'libelle' => 'Accueil',
        'sections' => [
            'Bandeau (hors événement)' => [
                'accueil.hero_surtitre' => ['texte', 'Surtitre', "Foulées des Forces Armées de Côte d'Ivoire"],
                'accueil.hero_titre' => ['texte', 'Grand titre', "Faire du sport un terrain commun entre l'Armée et la Nation"],
                'accueil.hero_texte' => ['texte_long', 'Texte', "Organisation à but non lucratif composée de bénévoles issus des Forces de Défense et de Sécurité et de la société civile, le COFFACI conçoit, organise et promeut des initiatives renforçant durablement le lien Armée-Nation à travers le sport."],
                'accueil.hero_bouton' => ['texte', 'Texte du bouton', 'Découvrir le COFFACI'],
            ],
            'Bandeau défilant (sous le bandeau principal)' => [
                'accueil.defilant_actif' => ['oui_non', 'Afficher le bandeau défilant', true],
                'accueil.defilant' => ['liste', "Textes qui défilent, un par ligne (une phrase d'annonce, des mots clés…). Vide : les noms des parcours de l'édition.", []],
                'accueil.defilant_etoiles' => ['oui_non', 'Mettre une étoile entre les textes', true],
            ],
            'Pendant une édition' => [
                'accueil.chiffres_titre' => ['texte', 'Titre du bloc chiffres', "L'édition en un coup d'œil"],
                'accueil.chiffres' => ['chiffres', 'Chiffres (en plus du nombre de parcours, calculé automatiquement)', [
                    ['valeur' => '1', 'libelle' => 'Journée sportive'],
                    ['valeur' => '100 %', 'libelle' => 'Ouvert à tous'],
                    ['valeur' => '2022', 'libelle' => 'Depuis'],
                ]],
                'accueil.organisateur' => ['texte_long', "Texte « Organisateur »", "COFFACI, Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire, en partenariat avec la League Athlétisme Abidjan Nord."],
                'accueil.parcours_titre' => ['texte', 'Titre du bloc parcours', 'Choisissez votre parcours'],
            ],
            'Présentation (hors événement)' => [
                'accueil.presentation_surtitre' => ['texte', 'Surtitre', 'Qui sommes-nous'],
                'accueil.presentation_titre' => ['texte', 'Titre', 'Depuis 2022, au service du lien Armée-Nation'],
                'accueil.presentation_texte' => ['texte_long', 'Texte', "Convaincu que la cohésion nationale constitue un levier essentiel de paix, de stabilité et de développement, le COFFACI œuvre à rapprocher les Forces Armées et les populations civiles autour d'activités fédératrices favorisant le dialogue, la confiance mutuelle et le vivre-ensemble.\n\nChaque édition des Foulées des Forces Armées de Côte d'Ivoire rassemble plusieurs milliers de participants issus des Forces de Défense et de Sécurité, des administrations publiques, du secteur privé, des organisations de la société civile et de la population ivoirienne."],
                'accueil.missions' => ['liste', 'Mission (extrait)', [
                    "Organiser chaque année les Foulées des Forces Armées de Côte d'Ivoire",
                    'Renforcer les liens entre les Forces Armées et les populations civiles',
                    'Promouvoir la diplomatie sportive comme vecteur de paix et de rayonnement',
                ]],
            ],
            'Actualités et fin de page' => [
                'accueil.actualites_titre' => ['texte', 'Titre du bloc actualités', 'À la une'],
                'accueil.partenaires_titre' => ['texte', 'Titre du bloc partenaires', 'Ils nous accompagnent'],
            ],
        ],
    ],

    'a_propos' => [
        'libelle' => 'À propos',
        'sections' => [
            'Bandeau' => [
                'apropos.badge' => ['texte', 'Badge', 'Depuis 2022'],
                'apropos.titre' => ['texte', 'Grand titre', 'À propos du COFFACI'],
                'apropos.intro' => ['texte_long', 'Texte', "Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire : une organisation à but non lucratif au service du lien Armée-Nation."],
            ],
            'Qui sommes-nous' => [
                'apropos.qui_titre' => ['texte', 'Titre', 'Des bénévoles des Forces de Défense et de Sécurité et de la société civile, unis pour le lien Armée-Nation.'],
                'apropos.qui_texte' => ['texte_long', 'Texte', "Le Comité d'Organisation des Foulées des Forces Armées de Côte d'Ivoire (COFFACI) est une organisation à but non lucratif, composée de bénévoles issus des Forces de Défense et de Sécurité ainsi que de la société civile. Il a été créé pour concevoir, organiser et promouvoir des initiatives contribuant au renforcement durable du lien Armée-Nation à travers le sport, la citoyenneté, la solidarité et l'engagement communautaire.\n\nConvaincu que la cohésion nationale constitue un levier essentiel de paix, de stabilité et de développement, le COFFACI œuvre à rapprocher les Forces Armées et les populations civiles autour d'activités fédératrices favorisant le dialogue, la confiance mutuelle et le vivre-ensemble.\n\nDans cette dynamique, le COFFACI organise depuis 2022 les Foulées des Forces Armées de Côte d'Ivoire, un événement sportif, civique et institutionnel devenu l'une des plus importantes manifestations de rapprochement civilo-militaire du pays. Chaque édition rassemble plusieurs milliers de participants issus des Forces de Défense et de Sécurité, des administrations publiques, du secteur privé, des organisations de la société civile et de la population ivoirienne.\n\nAu fil des éditions, les Foulées se sont imposées comme un symbole de cohésion, de fraternité, de patriotisme et de solidarité nationale, conduisant à la mise en place d'une structure permanente capable d'assurer leur organisation, leur professionnalisation et leur pérennité."],
                'apropos.chiffres' => ['chiffres', 'Faits marquants', [
                    ['valeur' => '2022', 'libelle' => 'Année de création'],
                    ['valeur' => 'Milliers', 'libelle' => 'De participants par édition'],
                    ['valeur' => 'FDS +', 'libelle' => 'Société civile'],
                    ['valeur' => '4', 'libelle' => 'Valeurs fondamentales'],
                ]],
            ],
            'Mission et initiatives' => [
                'apropos.mission_titre' => ['texte', 'Titre de la mission', 'Le COFFACI a pour mission de'],
                'apropos.missions' => ['liste', 'Mission', [
                    "Organiser chaque année les Foulées des Forces Armées de Côte d'Ivoire",
                    'Faire des Foulées un symbole national du rapprochement Armée-Nation',
                    'Promouvoir le sport comme levier de santé, de cohésion sociale et de citoyenneté',
                    'Renforcer les liens entre les Forces Armées et les populations civiles',
                    'Mobiliser les partenaires publics et privés autour de la cohésion Armée-Nation',
                    'Concevoir et conduire des actions sociales, communautaires et solidaires',
                    "Valoriser l'image institutionnelle des Forces de Défense et de Sécurité",
                    'Promouvoir la diplomatie sportive comme vecteur de paix, de coopération et de rayonnement',
                ]],
                'apropos.initiatives_titre' => ['texte', 'Titre des initiatives', 'Nos autres initiatives'],
                'apropos.initiatives_intro' => ['texte_long', 'Introduction', "Faire du sport un véritable outil de rapprochement entre les Forces Armées et les citoyens, au-delà d'un seul événement annuel."],
                'apropos.initiatives' => ['cartes', 'Initiatives', [
                    ['titre' => 'Randonnées civilo-militaires', 'texte' => 'Des sorties qui prolongent la rencontre entre militaires et civils au-delà du jour de course.'],
                    ['titre' => 'Forums et ateliers', 'texte' => 'Des espaces de sensibilisation autour de la citoyenneté et de la cohésion nationale.'],
                    ['titre' => 'Actions sociales et humanitaires', 'texte' => 'Des initiatives solidaires portées par le Comité au service des communautés.'],
                    ['titre' => 'Diplomatie sportive', 'texte' => 'Le sport comme vecteur de paix, de coopération et de rayonnement international.'],
                ]],
            ],
            'Vision, valeurs, engagement' => [
                'coffaci.vision' => ['texte_long', 'Vision (accueil et À propos)', "Être la référence nationale et africaine de la promotion de la cohésion Armée-Nation par le sport, en faisant du COFFACI un acteur majeur du vivre-ensemble, de la citoyenneté et de la paix."],
                'coffaci.valeurs' => ['liste', 'Valeurs (accueil et À propos)', ['Patriotisme', 'Discipline', 'Civisme', 'Solidarité']],
                'apropos.engagement' => ['texte_long', 'Engagement', "Le COFFACI s'engage à faire du sport un puissant levier de cohésion sociale, de dialogue civilo-militaire et de promotion des valeurs républicaines. À travers chacune de ses initiatives, il œuvre à renforcer la confiance entre les Forces Armées et les populations, à encourager l'engagement citoyen et à contribuer au rayonnement de la Côte d'Ivoire sur les plans national et international."],
                'coffaci.slogan' => ['texte', 'Slogan (3 parties séparées par des virgules)', 'Une Nation, une Armée, un même élan.'],
            ],
        ],
    ],

    'programme' => [
        'libelle' => 'Programme',
        'sections' => [
            'Hors édition' => [
                'programme.hors_titre' => ['texte', 'Titre', "Les parcours des Foulées des Forces Armées de Côte d'Ivoire"],
                'programme.hors_texte' => ['texte_long', 'Texte', "Les dates et le lieu de la prochaine édition seront annoncés ici. Découvrez dès maintenant les parcours habituellement proposés : chaque édition retient ceux qui lui conviennent."],
            ],
            'Comment participer' => [
                'programme.etapes_titre' => ['texte', 'Titre', 'Comment participer'],
                'programme.etapes' => ['cartes', 'Étapes', [
                    ['titre' => 'Je m\'inscris en ligne', 'texte' => 'Le formulaire prend moins d\'une minute. Vous recevez aussitôt votre numéro d\'inscription.'],
                    ['titre' => 'Je garde mon reçu', 'texte' => 'Votre reçu vous est envoyé par e-mail si vous en indiquez un. Conservez votre numéro.'],
                    ['titre' => 'Je retire ma languette', 'texte' => 'Les dates et lieux de retrait sont annoncés sur notre page Facebook et dans les actualités.'],
                    ['titre' => 'Je prends le départ', 'texte' => 'Rendez-vous le jour J, à l\'heure indiquée, pour vivre ensemble un moment fort du lien Armée-Nation.'],
                ]],
            ],
        ],
    ],

    'contact' => [
        'libelle' => 'Contact',
        'sections' => [
            'Page contact' => [
                'contact.titre' => ['texte', 'Titre', 'Contactez-nous'],
                'contact.intro' => ['texte_long', 'Texte', "Une question sur les inscriptions, un partenariat, une demande de la presse ? Écrivez-nous, nous vous répondons par e-mail."],
                'contact.sujets' => ['liste', 'Sujets proposés dans la liste', [
                    'Inscription et participation',
                    'Retrait des languettes',
                    'Partenariat et sponsoring',
                    'Presse et médias',
                    'Bénévolat',
                    'Autre demande',
                ]],
            ],
        ],
    ],

    // Every picture of the fixed pages, in one admin screen ("Photos du site").
    'photos' => [
        'libelle' => 'Photos du site',
        'descriptions' => [
            "Accueil : grand bandeau" => "Ces photos défilent en fond du grand bandeau, en haut de l'accueil (qu'il y ait une édition ou non). Elles servent aussi pour la bande « En images » et le petit diaporama de la page d'inscription. Photos en largeur (paysage) conseillées.",
            'À propos' => "Le bandeau du haut de la page À propos, et la roue de photos à côté de « Qui sommes-nous ».",
        ],
        'sections' => [
            "Accueil : grand bandeau" => [
                'accueil.photos' => ['images', 'Photos du bandeau (la première s’affiche en premier)', []],
            ],
            'À propos' => [
                'apropos.image' => ['image', "Image du bandeau (vide : image de couverture du site)", null],
                'apropos.photos' => ['images', 'Photos de la roue (3 ou plus conseillées, carrées de préférence)', []],
            ],
        ],
    ],
];
