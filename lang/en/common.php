<?php

return [
    'app_name' => 'JIRI',

    'onboarding' => [
        'page_title' => 'Welcome',
        'heading' => 'Welcome to JIRI!',
        'description' => 'Organise your juries effectively with JIRI. Prepare your exams, create your projects, add contacts, and evaluate your students easily.',
    ],

    'register' => [
        'page_title' => 'Register',
        'heading' => 'Create an account',
        'description' => 'Create your account to start using JIRI.',
        'redirect' => 'Already have an account?',
    ],

    'login' => [
        'page_title' => 'Login',
        'heading' => 'Log in',
        'description' => 'Log in to access your JIRI account.',
        'forgot_password' => 'I forgot my password',
        'redirect' => 'Don’t have an account yet?',
    ],

    'request_password_reset_link' => [
        'page_title' => 'Forgot Password',
        'heading' => 'Forgot your password?',
        'description' => 'Enter your email address to receive a link to reset your password.',
    ],

    'reset_password' => [
        'page_title' => 'Reset password',
        'heading' => 'Reset my password',
        'description' => 'Enter your email address and choose a new password.',
    ],

    'dashboard' => [
        'page_title' => 'Dashboard',
        'greeting' => 'Hi :user_first_name!',
    ],

    'exams' => [
        'page_titles' => [
            'index' => 'Exams',
            'create' => 'New exam',
            'edit' => 'Details of the exam',
        ],
        'headings' => [
            'index' => 'Exams',
            'create' => 'Prepare a new exam',
        ],
        'cards' => [
            'link_title' => 'View exam: :exam_name',
            'empty_text' => 'No :empty_exams exams',
            'empty_status' => [
                'ongoing' => 'ongoing',
                'draft' => 'in preparation',
                'upcoming' => 'upcoming',
                'past' => 'finished',
            ],
            'section_titles' => [
                'ongoing' => 'Ongoing',
                'draft' => 'In preparation',
                'upcoming' => 'Upcoming',
                'past' => 'Finished',
            ],
            'badges' => [
                'ongoing' => 'Ongoing',
                'draft' => 'In preparation',
                'upcoming' => 'Upcoming',
                'past' => 'Finished',
            ],
        ],
    ],

    'projects' => [
        'page_title' => 'Projects',
    ],

    'contacts' => [
        'page_titles' => [
            'index' => 'Contacts',
            'create' => 'New contact',
            'edit' => 'Details of the contact'
        ],
        'headings' => [
            'index' => 'Contacts',
            'create' => 'Create a new contact',
        ],
        'table' => [
            'caption' => 'List of contacts',
            'columns' => [
                'last_name' => 'Last name',
                'first_name' => 'First name',
                'email' => 'Email address',
                'actions' => 'Actions',
            ],
            'aria_labels' => [
                'email' => 'Send an email to :full_name',
                'show' => 'View contact: :full_name',
                'delete' => 'Delete :full_name',
            ],
            'empty_text' => 'No contacts',
        ],
    ],

    'settings' => [
        'page_title' => 'Settings',
    ],

    'sidebar' => [
        'group_titles' => [
            'nav' => 'Navigation',
            'account' => 'Account',
        ],

        'links' => [
            'dashboard' => 'Dashboard',
            'exams' => 'Exams',
            'projects' => 'Projects',
            'contacts' => 'Contacts',
            'settings' => 'Settings',
        ]
    ],

    'actions' => [
        'login' => 'Log in',
        'register' => 'Create an account',
        'send_reset_link' => 'Receive link',
        'reset_password' => 'Reset my password',
        'logout' => 'Log out',

        'create_exam' => 'Prepare a new exam',
        'back_to_exams' => 'All exams',

        'create_contact' => 'Create a new contact',
        'back_to_contacts' => 'All contacts',

        'save' => 'Save',
        'delete' => 'Delete',
        'confirm_delete' => 'Yes, delete',
        'cancel' => 'Cancel',

        'chose_photo' => 'Choose a photo',
        'change_photo' => 'Change photo',
        'delete_photo' => 'Delete photo',
    ],

    'form' => [
        'labels' => [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'email' => 'Email address',
            'password' => 'Password',
            'password_confirmation' => 'Confirm password',
            'new_password' => 'New password',
            'new_password_confirmation' => 'Confirm new password',

            'search_exam' => 'Search for an exam',
            'exam_name' => 'Name',
            'exam_date' => 'Date',
            'start_time' => 'Start time',
            'end_time' => 'End time',

            'search_contact' => 'Search for a contact',
        ],

        'placeholders' => [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'johndoe@gmail.com',
            'password' => 'Password1234',
            'search' => 'Search',
            'exam_name' => 'New exam',
        ]
    ],

    'link_titles' => [
        'back_welcome' => 'Back to the welcome page',
        'back_dashboard' => 'Back to the dashboard',
    ],

    'modal_messages' => [
        'exam_created' => 'Exam prepared successfully.',
        'exam_updated' => 'Exam updated successfully.',
        'exam_deleted' => 'Exam deleted successfully.',
        'delete_exam' => 'Are you sure you want to delete this exam?',

        'contact_created' => 'Contact created successfully.',
        'contact_updated' => 'Contact updated successfully.',
        'contact_deleted' => 'Contact deleted successfully.',
        'delete_contact' => 'Are you sure you want to delete this contact?',
    ],
];
