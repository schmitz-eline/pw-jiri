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
        'participants' => [
            'student' => '{0} Étudiant|{1} Étudiant|[2,*] Étudiants',
            'evaluator' => '{0} Évaluateur|{1} Évaluateur|[2,*] Évaluateurs',
            'lead_teacher' => 'Professeur responsable',
            'empty_text' => 'Aucun contact ne correspond à votre recherche.',
            'validate_role' => 'Un contact ne peut pas être étudiant et évaluateur à la même épreuve.',
        ],
        'assignments' => [
            'assignment' => '{0} Projet à évaluer|{1} Projet à évaluer|[2,*] Projets à évaluer',
            'empty_text' => 'Aucun projet ne correspond à votre recherche.',
            'coeff' => [
                'increase' => 'Augmenter le coefficient',
                'decrease' => 'Diminuer le coefficient',
                'explain' => 'Par défaut, chaque projet a un coefficient de 1. Vous pouvez entrer des valeurs jusqu’à 10 pour leur donner plus d’importance.',
            ],
        ],
        'requirements' => [
            'requirements' => 'Livrables',
            'invalid_id' => 'Identifiant de livrable invalide.',
            'already_used' => 'Ce nom de livrable est déjà utilisé dans ce devoir.',
        ],
        'actions' => [
            'create_contact' => 'Créer le contact',
            'remove_contact' => 'Retirer :full_name de la liste d’:role',
            'add_participant' => 'Ajouter :full_name aux :role',

            'create_project' => 'Créer le projet',
            'show_project' => 'Voir le projet « :name »',
            'remove_project' => 'Retirer le projet « :name » de la liste de devoirs',
            'add_assignment' => 'Ajouter le projet « :name » aux devoirs',

            'add_requirement' => 'Ajouter un livrable',
            'remove_requirement' => 'Retirer ce livrable',
        ],
        'aria_results' => 'résultat(s)',

        'lifecycle' => [
            'invalid_status' => 'Cette action n’est plus disponible pour le statut actuel de l’épreuve.',
            'readiness' => [
                'no_students' => 'Ajoutez au moins un étudiant avant de poursuivre.',
                'no_assignments' => 'Ajoutez au moins un projet avant de poursuivre.',
            ],
            'ongoing' => [
                'cannot_remove_participant' => 'Impossible de retirer un participant pendant une épreuve en cours.',
                'cannot_change_role' => 'Impossible de modifier le rôle d’un participant pendant une épreuve en cours.',
            ],
        ],
    ],

    'projects' => [
        'page_titles' => [
            'index' => 'Projets',
            'create' => 'Nouveau projet',
            'edit' => 'Détails du projet'
        ],
        'headings' => [
            'index' => 'Projets',
            'create' => 'Créer un nouveau projet',
        ],
        'cards' => [
            'link_title' => 'Voir le projet : :project_name',
            'empty_text' => 'Aucun projet',
            'exams_count' => '{0} Épreuve|{1} Épreuve|[2,*] Épreuves',
        ],
        'assignment' => [
            'section_title' => 'Affectation aux épreuves',
            'no_assignment' => 'Aucune épreuve n’utilise ce projet comme devoir',
            'show_assignment' => 'Voir l’affectation du projet « :project_name » à l’épreuve « :exam_name »',
        ],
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
                'participation' => 'Participation',
                'actions' => 'Actions',
            ],
            'aria_labels' => [
                'email' => 'Envoyer un email à :full_name',
                'show' => 'Voir le contact : :full_name',
                'delete' => 'Supprimer :full_name',
            ],
            'empty_text' => 'Aucun contact',
        ],
        'participation' => [
            'student' => 'étudiant·e',
            'evaluator' => 'évaluateur·ice',
            'none' => 'Aucune',
            'no_participation' => 'Aucune participation à des épreuves',
            'section_title' => 'Participation aux épreuves',
            'show_participation' => 'Voir la participation de :contact_name à l’épreuve « :exam_name »',
        ],
    ],

    'resources' => [
        'section_title' => 'Ressources (:total)',
        'url_link_title' => 'Accéder à la ressource',
        'download' => 'Télécharger',
        'selected_file' => 'Fichier sélectionné',
        'already_used' => 'Ce nom de ressource est déjà utilisé dans ce projet.',
        'invalid_id' => 'Identifiant de ressource invalide.',
        'unable_save' => 'Impossible de stocker le fichier.',
    ],

    'evaluation' => [
        'page_title' => 'Évaluation',
        'show_contact' => 'Voir le contact',
        'show_exam' => 'Voir l’épreuve',
        'exempt' => 'Dispenser',
        'exempted' => 'Dispensé·e',
        'missing' => 'Déclarer non remis',
        'missing_submission' => 'Non remis',
        'implementations' => [
            'belongs_to' => 'La participation doit appartenir à un étudiant.',
            'same_exam' => 'La participation et le devoir doivent concerner le même examen.',
        ],
        'score' => [
            'title' => 'Évaluation',
            'grade' => 'Note',
            'comment' => 'Commentaire',
            'do_not_evaluate' => 'Ne pas évaluer ce projet',
            'not_evaluated' => 'Non évalué',
            'do_not_evaluate_student' => 'Ne pas évaluer cet·te étudiant·e',
            'exempt' => 'Impossible de noter un devoir dont l’étudiant·e est dispensé.',
            'increase' => 'Augmenter la note',
            'decrease' => 'Diminuer la note',
        ],
        'impression' => [
            'title' => 'Évaluation générale',
            'grade' => 'Note générale',
            'comment' => 'Commentaire général',
            'all_exempt' => 'Dispensé·e de tous les projets',
            'all_not_evaluated' => 'Aucun projet évalué',
        ],
        'completion' => [
            'missing_submission' => 'Ce livrable doit être renseigné ou déclaré non remis.',
            'missing_score' => 'Ce projet doit être noté ou déclaré non évalué.',
            'missing_general_grade' => 'La note générale est obligatoire pour terminer l’évaluation.',
            'missing_general_comment' => 'Le commentaire général est obligatoire pour terminer l’évaluation.',
            'submissions_incomplete' => 'Tous les livrables doivent être renseignés ou déclarés comme non remis avant de pouvoir être validés.',
            'submissions_not_validated' => 'Les livrables doivent être validés avant de terminer l’évaluation.',
        ],
        'explain' => [
            'validate_submissions' => 'Valider les livrables enregistre également vos modifications.',
            'complete_evaluation' => 'Terminer l’évaluation enregistre vos modifications et confirme que l’évaluation est complète.',
            'completed' => 'L’évaluation est terminée. Vous pouvez encore la modifier jusqu’à la délibération.',
        ],
        'progress' => [
            'title' => 'Suivi de l’évaluation',
            'lead_teacher' => 'Moi',
            'coeff' => 'Coeff.',
            'assignment_average' => 'Moyenne',
            'weighted_average' => 'Moyenne pondérée provisoire',
            'incomplete' => 'Résultat provisoire incomplet : certains projets ne possèdent aucune note.',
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

        'complete_preparation' => 'Terminer la préparation',

        'create_project' => 'Créer un nouveau projet',
        'back_to_projects' => 'Tous les projets',

        'create_contact' => 'Créer un nouveau contact',
        'back_to_contacts' => 'Tous les contacts',

        'save' => 'Enregistrer',
        'save_changes' => 'Enregistrer les modifications',
        'delete' => 'Supprimer',
        'confirm_delete' => 'Oui, supprimer',
        'cancel' => 'Annuler',

        'chose_photo' => 'Choisir une photo',
        'change_photo' => 'Changer la photo',
        'delete_photo' => 'Supprimer la photo',

        'add' => 'Ajouter',
        'add_resource' => 'Ajouter une ressource',
        'remove_resource' => 'Retirer cette ressource',
        'remove_contact' => 'Retirer ce contact',

        'close_drawer' => 'Fermer le formulaire de création',
        'expand_acc' => 'Déplier l’accordéon',
        'collapse_acc' => 'Replier l’accordéon',
        'expand_select' => 'Voir les options',
        'collapse_select' => 'Cacher les options',

        'chose_file' => 'Choisir un fichier',
        'chose_other_file' => 'Choisir un autre fichier',
        'remove_file' => 'Retirer ce fichier',

        'validate_submissions' => 'Valider les livrables',
        'complete_evaluation' => 'Terminer l’évaluation',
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

            'search_project' => 'Rechercher un projet',
            'project_name' => 'Nom',
            'project_desc' => 'Description',

            'resource_name' => 'Nom',
            'resource_type' => 'Type',
            'resource_url' => 'URL',
            'resource_file' => 'Fichier',

            'search_contact' => 'Rechercher un contact',

            'coefficient' => 'Coefficient',
            'coeff_of' => 'Coefficient de :assignment_name',
        ],

        'placeholders' => [
            'first_name' => 'Jean',
            'last_name' => 'Valjean',
            'email' => 'jeanvaljean@gmail.com',
            'password' => 'Motdepasse1234',
            'search_exam' => 'Nom d’une épreuve…',
            'search_project' => 'Nom d’un projet…',
            'search_contact' => 'Nom ou prénom…',
            'search_participant' => 'Nom, prénom ou adresse email…',
            'exam_name' => 'Nouvelle épreuve',
            'project_name' => 'Nouveau projet',
            'project_desc' => 'Une courte description du projet.',
            'resource_name' => 'Dépôt GitHub',
            'resource_url' => 'https://laravel.com/php/docs',
            'evaluation_comment' => 'Un petit commentaire sur ce projet.',
            'impression_comment' => 'Votre impression générale de l’étudiant·e.',
        ]
    ],

    'link_titles' => [
        'back_welcome' => 'Retourner à la page de bienvenue',
        'back_dashboard' => 'Retourner au dashboard',
    ],

    'modal_messages' => [
        'exam_created' => 'Épreuve créée avec succès.',
        'exam_updated' => 'Épreuve mise à jour avec succès.',
        'exam_deleted' => 'Épreuve supprimée avec succès.',
        'delete_exam' => 'Voulez-vous vraiment supprimer cette épreuve ?',

        'complete_preparation' => 'Confirmez-vous que la préparation de cette épreuve est terminée ?',
        'exam_preparation_completed' => 'La préparation de l’épreuve est terminée.',

        'project_created' => 'Projet créé avec succès.',
        'project_updated' => 'Projet mis à jour avec succès.',
        'project_deleted' => 'Projet supprimé avec succès.',
        'delete_project' => 'Voulez-vous vraiment supprimer ce projet ?',

        'contact_created' => 'Contact créé avec succès.',
        'contact_updated' => 'Contact mis à jour avec succès.',
        'contact_deleted' => 'Contact supprimé avec succès.',
        'delete_contact' => 'Voulez-vous vraiment supprimer ce contact ?',

        'evaluation_saved' => 'Évaluation enregistrée avec succès.',
        'evaluation_completed' => 'Évaluation terminée avec succès.',

        'submissions_validated' => 'Livrables validés avec succès.',
    ],

    'loading' => 'Chargement…',
];
