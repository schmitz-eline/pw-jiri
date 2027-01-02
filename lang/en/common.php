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
        'participants' => [
            'student'   => '{0} Student|{1} Student|[2,*] Students',
            'evaluator' => '{0} Evaluator|{1} Evaluator|[2,*] Evaluators',
            'lead_teacher' => 'Lead teacher',
            'empty_text' => 'No contacts found based on your search.',
            'validate_role' => 'A contact can’t be both a student and an evaluator for the same exam.',
        ],
        'assignments' => [
            'assignment' => '{0} Assignment|{1} Assignment|[2,*] Assignments',
            'empty_text' => 'No projects found based on your search.',
            'coeff' => [
                'increase' => 'Increase coefficient',
                'decrease' => 'Decrease coefficient',
                'explain' => 'By default, each assignment has a coefficient of 1. You can enter values up to 10 to give them higher importance.',
            ],
        ],
        'requirements' => [
            'requirements' => 'Requirements',
            'invalid_id' => 'Invalid requirement id.',
            'already_used' => 'This requirement name is already used in this assignment.',
        ],
        'actions' => [
            'create_contact' => 'Create the contact',
            'remove_contact' => 'Remove :full_name from the list of :role',
            'add_participant' => 'Add :full_name to :role',

            'create_project' => 'Create the project',
            'show_project' => 'View project “:name”',
            'remove_project' => 'Remove project “:name” from the list of assignments',
            'add_assignment' => 'Add project “:name” to assignments',

            'add_requirement' => 'Add a requirement',
            'remove_requirement' => 'Remove this requirement',
        ],
        'aria_results' => 'result(s)',

        'lifecycle' => [
            'invalid_status' => 'This action is no longer available for the current status of the exam.',
            'readiness' => [
                'no_students' => 'Add at least one student before proceeding.',
                'no_assignments' => 'Add at least one assignment before proceeding.',
            ],
            'ongoing' => [
                'cannot_remove_participant' => 'Participants cannot be removed while an exam is ongoing.',
                'cannot_change_role' => 'Participant roles cannot be changed while an exam is ongoing.',
            ],
        ],
    ],

    'projects' => [
        'page_titles' => [
            'index' => 'Projects',
            'create' => 'New project',
            'edit' => 'Details of the project'
        ],
        'headings' => [
            'index' => 'Projects',
            'create' => 'Create a new project',
        ],
        'cards' => [
            'link_title' => 'View project: :project_name',
            'empty_text' => 'No projects',
            'exams_count' => '{0} Exam|{1} Exam|[2,*] Exams',
        ],
        'assignment' => [
            'section_title' => 'Assignment to exams',
            'no_assignment' => 'No exam uses this project as an assignment',
            'show_assignment' => 'View project “:project_name” usage in exam “:exam_name”',
        ],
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
                'participation' => 'Participation',
                'actions' => 'Actions',
            ],
            'aria_labels' => [
                'email' => 'Send an email to :full_name',
                'show' => 'View contact: :full_name',
                'delete' => 'Delete :full_name',
            ],
            'empty_text' => 'No contacts',
        ],
        'participation' => [
            'student'   => 'student',
            'evaluator' => 'evaluator',
            'none' => 'None',
            'no_participation' => 'No participation in exams',
            'section_title' => 'Participation in exams',
            'show_participation' => 'View :contact_name’s participation in exam “:exam_name”',
        ],
    ],

    'resources' => [
        'section_title' => 'Resources (:total)',
        'url_link_title' => 'Access resource',
        'download' => 'Download',
        'selected_file' => 'Selected file',
        'already_used' => 'This resource name is already used in this project.',
        'invalid_id' => 'Invalide resource id.',
        'unable_save' => 'Unable to save this file.',
    ],

    'evaluation' => [
        'page_title' => 'Evaluation',
        'show_contact' => 'Show contact',
        'show_exam' => 'Show exam',
        'exempt' => 'Exempt',
        'exempted' => 'Exempted',
        'missing' => 'Declare not handed in',
        'missing_submission' => 'Not handed in',
        'implementations' => [
            'belongs_to' => 'Participation must belong to a student.',
            'same_exam' => 'Participation and assignment must belong to the same exam.',
        ],
        'score' => [
            'title' => 'Evaluation',
            'grade' => 'Grade',
            'comment' => 'Comment',
            'do_not_evaluate' => 'Do not evaluate this assignment',
            'not_evaluated' => 'Not evaluated',
            'do_not_evaluate_student' => 'Do not evaluate this student',
            'exempt' => 'Impossible to rate an assignment from which the student is exempt.',
            'increase' => 'Increase grade',
            'decrease' => 'Decrease grade',
        ],
        'impression' => [
            'title' => 'General evaluation',
            'grade' => 'General grade',
            'comment' => 'General comment',
            'all_exempt' => 'Exempt from all assignments',
            'all_not_evaluated' => 'No assignments evaluated',
        ],
        'completion' => [
            'missing_submission' => 'This requirement must be filled in or declared as not handed in.',
            'missing_score' => 'This assignment must be given a grade or declared as not evaluated.',
            'missing_general_grade' => 'The general grade is required to complete the evaluation.',
            'missing_general_comment' => 'The general comment is required to complete the evaluation.',
            'submissions_incomplete' => 'All requirements must be filled in or declared as not handed in before they can be validated.',
            'submissions_not_validated' => 'The requirements must be validated before completing the evaluation.',
        ],
        'explain' => [
            'validate_submissions' => 'Validating requirements also saves your changes.',
            'complete_evaluation' => 'Completing the evaluation saves your changes and confirms that the evaluation is complete.',
            'completed' => 'The evaluation is complete. You can still make changes until deliberation.',
        ],
        'progress' => [
            'title' => 'Evaluation progress',
            'lead_teacher' => 'Me',
            'coeff' => 'Coeff.',
            'assignment_average' => 'Average',
            'weighted_average' => 'Provisional weighted average',
            'incomplete' => 'Incomplete provisional result: some assignments do not have any grade.',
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

        'complete_preparation' => 'Complete preparation',

        'create_project' => 'Create a new project',
        'back_to_projects' => 'All projects',

        'create_contact' => 'Create a new contact',
        'back_to_contacts' => 'All contacts',

        'save' => 'Save',
        'save_changes' => 'Save changes',
        'delete' => 'Delete',
        'confirm_delete' => 'Yes, delete',
        'cancel' => 'Cancel',

        'chose_photo' => 'Choose a photo',
        'change_photo' => 'Change photo',
        'delete_photo' => 'Delete photo',

        'add' => 'Add',
        'add_resource' => 'Add resource',
        'remove_resource' => 'Remove this resource',
        'remove_contact' => 'Remove this contact',

        'close_drawer' => 'Close creation form',
        'expand_acc' => 'Expand accordion',
        'collapse_acc' => 'Collapse accordion',
        'expand_select' => 'Show options',
        'collapse_select' => 'Hide options',

        'chose_file' => 'Chose a file',
        'chose_other_file' => 'Chose another file',
        'remove_file' => 'Remove this file',

        'validate_submissions' => 'Validate requirements',
        'complete_evaluation' => 'Complete evaluation'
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

            'search_project' => 'Search for a project',
            'project_name' => 'Name',
            'project_desc' => 'Description',

            'resource_name' => 'Name',
            'resource_type' => 'Type',
            'resource_url' => 'URL',
            'resource_file' => 'File',

            'search_contact' => 'Search for a contact',

            'coefficient' => 'Coefficient',
            'coeff_of' => 'Coefficient of :assignment_name',
        ],

        'placeholders' => [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'johndoe@gmail.com',
            'password' => 'Password1234',
            'search_exam' => 'Name of an exam…',
            'search_project' => 'Name of a project…',
            'search_contact' => 'Last name or first name…',
            'search_participant' => 'Last name, first name or email address…',
            'exam_name' => 'New exam',
            'project_name' => 'New project',
            'project_desc' => 'A short description of the project.',
            'resource_name' => 'GitHub repository',
            'resource_url' => 'https://laravel.com/php/docs',
            'evaluation_comment' => 'A short comment on this assignment.',
            'impression_comment' => 'Your general impression of the student.',
        ]
    ],

    'link_titles' => [
        'back_welcome' => 'Back to the welcome page',
        'back_dashboard' => 'Back to the dashboard',
    ],

    'modal_messages' => [
        'exam_created' => 'Exam created successfully.',
        'exam_updated' => 'Exam updated successfully.',
        'exam_deleted' => 'Exam deleted successfully.',
        'delete_exam' => 'Are you sure you want to delete this exam?',

        'complete_preparation' => 'Please confirm that the preparation for this exam is complete.',
        'exam_preparation_completed' => 'Exam preparation is complete.',

        'project_created' => 'Project created successfully.',
        'project_updated' => 'Project updated successfully.',
        'project_deleted' => 'Project deleted successfully.',
        'delete_project' => 'Are you sure you want to delete this project?',

        'contact_created' => 'Contact created successfully.',
        'contact_updated' => 'Contact updated successfully.',
        'contact_deleted' => 'Contact deleted successfully.',
        'delete_contact' => 'Are you sure you want to delete this contact?',

        'evaluation_saved' => 'Evaluation saved successfully.',
        'evaluation_completed' => 'Evaluation completed successfully.',

        'submissions_validated' => 'Requirements validated successfully.',
    ],

    'loading' => 'Loading…',
];
