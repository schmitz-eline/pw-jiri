<?php

return [
    'app_name' => 'JIRI',

    'onboarding' => [
        'page_title' => 'Bienvenue',
        'heading' => 'Bienvenue chez JIRI !',
        'description' => 'Organisez efficacement vos jurys grâce à JIRI. Préparez vos épreuves, créez vos projets, ajoutez des contacts, et évaluez vos étudiants très simplement.',
    ],

    'register' => [
        'page_title' => 'Créer un compte',
        'heading' => 'Me créer un compte',
        'description' => 'Créez votre compte pour commencer à utiliser JIRI.',
        'redirect' => 'Vous avez déjà un compte ?',
    ],

    'login' => [
        'page_title' => 'Connexion',
        'heading' => 'Me connecter',
        'description' => 'Connectez-vous pour accéder à votre compte JIRI.',
        'forgot_password' => 'J’ai oublié mon mot de passe',
        'redirect' => 'Vous n’avez pas encore de compte ?',
    ],

    'request_password_reset_link' => [
        'page_title' => 'Mot de passe oublié',
        'heading' => 'Mot de passe oublié ?',
        'description' => 'Entrez votre adresse email afin de recevoir un lien de réinitialisation de votre mot de passe.',
    ],

    'reset_password' => [
        'page_title' => 'Réinitialisation du mot de passe',
        'heading' => 'Réinitialiser mon mot de passe',
        'description' => 'Entrez votre adresse email et choisissez votre nouveau mot de passe.',
    ],

    'dashboard' => [
        'page_title' => 'Dashboard',
        'greeting' => 'Bonjour :user_first_name !',
    ],

    'exams' => [
        'page_titles' => [
            'index' => 'Épreuves',
            'create' => 'Nouvelle épreuve',
            'edit' => 'Détails de l’épreuve'
        ],
        'headings' => [
            'index' => 'Épreuves',
            'create' => 'Préparer une nouvelle épreuve',
        ],
        'cards' => [
            'link_title' => 'Voir l’épreuve : :exam_name',
            'empty_text' => 'Aucune épreuve :empty_exams',
            'empty_status' => [
                'ongoing' => 'en cours',
                'draft' => 'en cours de préparation',
                'upcoming' => 'à venir',
                'past' => 'terminée',
            ],
            'section_titles' => [
                'ongoing' => 'En cours',
                'draft' => 'En cours de préparation',
                'upcoming' => 'Prochainement',
                'past' => 'Terminées',
            ],
            'badges' => [
                'ongoing' => 'En cours',
                'draft' => 'En cours de préparation',
                'upcoming' => 'Prochainement',
                'past' => 'Terminée',
            ],
        ],
    ],

    'projects' => [
        'page_title' => 'Projets',
    ],

    'contacts' => [
        'page_titles' => [
            'index' => 'Contacts',
            'create' => 'Nouveau contact',
            'edit' => 'Détails du contact'
        ],
        'headings' => [
            'index' => 'Contacts',
            'create' => 'Créer un nouveau contact',
        ],
        'table' => [
            'caption' => 'Liste de contacts',
            'columns' => [
                'last_name' => 'Nom',
                'first_name' => 'Prénom',
                'email' => 'Adresse email',
                'actions' => 'Actions',
            ],
            'aria_labels' => [
                'email' => 'Envoyer un email à :full_name',
                'show' => 'Voir le contact : :full_name',
                'delete' => 'Supprimer :full_name',
            ],
            'empty_text' => 'Aucun contact',
        ],
    ],

    'settings' => [
        'page_title' => 'Réglages',
    ],

    'sidebar' => [
        'group_titles' => [
            'nav' => 'Navigation',
            'account' => 'Compte',
        ],

        'links' => [
            'dashboard' => 'Dashboard',
            'exams' => 'Épreuves',
            'projects' => 'Projets',
            'contacts' => 'Contacts',
            'settings' => 'Réglages',
        ]
    ],

    'actions' => [
        'login' => 'Me connecter',
        'register' => 'Me créer un compte',
        'send_reset_link' => 'Recevoir le lien',
        'reset_password' => 'Réinitialiser mon mot de passe',
        'logout' => 'Me déconnecter',

        'create_exam' => 'Préparer une nouvelle épreuve',
        'back_to_exams' => 'Toutes les épreuves',

        'create_contact' => 'Créer un nouveau contact',
        'back_to_contacts' => 'Tous les contacts',

        'save' => 'Enregistrer',
        'delete' => 'Supprimer',
        'confirm_delete' => 'Oui, supprimer',
        'cancel' => 'Annuler',

        'chose_photo' => 'Choisir une photo',
        'change_photo' => 'Changer la photo',
        'delete_photo' => 'Supprimer la photo',
    ],

    'form' => [
        'labels' => [
            'first_name' => 'Prénom',
            'last_name' => 'Nom',
            'email' => 'Adresse email',
            'password' => 'Mot de passe',
            'password_confirmation' => 'Confirmer le mot de passe',
            'new_password' => 'Nouveau mot de passe',
            'new_password_confirmation' => 'Confirmer le nouveau mot de passe',

            'search_exam' => 'Rechercher une épreuve',
            'exam_name' => 'Nom',
            'exam_date' => 'Date',
            'start_time' => 'Début',
            'end_time' => 'Fin',

            'search_contact' => 'Rechercher un contact',
        ],

        'placeholders' => [
            'first_name' => 'Jean',
            'last_name' => 'Valjean',
            'email' => 'jeanvaljean@gmail.com',
            'password' => 'Motdepasse1234',
            'search' => 'Rechercher',
            'exam_name' => 'Nouvelle épreuve',
        ]
    ],

    'link_titles' => [
        'back_welcome' => 'Retourner à la page de bienvenue',
        'back_dashboard' => 'Retourner au dashboard',
    ],

    'modal_messages' => [
        'exam_created' => 'Épreuve préparée avec succès.',
        'exam_updated' => 'Épreuve mise à jour avec succès.',
        'exam_deleted' => 'Épreuve supprimée avec succès.',
        'delete_exam' => 'Voulez-vous vraiment supprimer cette épreuve ?',

        'contact_created' => 'Contact créé avec succès.',
        'contact_updated' => 'Contact mis à jour avec succès.',
        'contact_deleted' => 'Contact supprimé avec succès.',
        'delete_contact' => 'Voulez-vous vraiment supprimer ce contact ?',
    ],
];
