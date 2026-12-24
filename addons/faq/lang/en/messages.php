<?php

return [
    'permissions' => [
        'manage_faqs' => 'Manage the FAQ',
    ],
    'settings' => [
        'title' => 'FAQ',
        'description' => 'Manage your FAQs.',
        'usefulness_label' => 'Enable usefulness votes',
        'usefulness_help' => 'Uncheck to hide Yes/No buttons and disable vote collection.',
    ],
    'index' => [
        'title' => 'FAQ Management',
        'description' => 'List of system questions and answers.',
    ],
    'faq' => [
        'create' => 'Your FAQ has been successfully created.',
        'update' => 'Your FAQ has been successfully updated.',
        'delete' => 'Your FAQ has been successfully deleted.'
    ],
    'create' => [
        'title' => 'Create FAQ',
        'description' => 'Create a new FAQ.',
    ],
    'update' => [
        'title' => 'Edit FAQ',
        'description' => 'Update your FAQ.',
    ],
    'formulaire' => [
        'title' => 'Title',
        'group' => 'Group',
        'product' => 'Product',
        'category' => 'Category',
        'none' => 'None',
        'group_help' => 'Leave empty to display the FAQ globally or for a product.',
        'product_help' => 'Optional: target a specific product. The FAQ will appear on the product configuration page during checkout.',
        'category_help' => 'Thematic category to organize your FAQs on the main page.',
        'answer' => 'Your answer',
        'display_sections' => 'Display sections',
        'display_sections_help' => 'Select the site sections where this FAQ should be displayed.',
    ],
    'stats' => [
        'title' => 'Question usefulness',
        'disabled_title' => 'Usefulness votes disabled',
        'disabled_description' => 'Usefulness votes for this FAQ are currently disabled. Enable them in the settings to start collecting feedback.',
        'description' => 'Summary of yes / no votes left by customers.',
    ],
    'bouton' => [
        'update' => 'Update',
    ],
    'client' => [
        'title' => 'FAQ',
        'description' => 'Answers to the most frequently asked questions.',
        'general_title' => 'General FAQ',
        'general_description' => 'Find answers to the recurring questions we receive most often.',
        'group_title' => 'FAQ - :name',
        'group_description' => 'All the answers related to the :name group.',
        'product_title' => 'FAQ for :name',
        'product_description' => 'Everything you need to know before ordering :name.',
        'cta_text' => 'Still looking for help? Our support team is here for you.',
        'cta_button' => 'Contact support',
        'useful_prompt' => 'Was this answer helpful?',
        'useful_yes' => 'Yes',
        'useful_no' => 'No',
        'useful_stats_template' => ':percent% of customers found this answer helpful (:yes/:total).',
        'useful_stats_template_raw' => ':percent% of customers found this answer helpful (:yes/:total).',
        'feedback_positive' => 'Thanks for your feedback!',
        'feedback_negative' => 'Thanks! We will use your feedback to improve this answer.',
        'feedback_error' => 'Unable to save your feedback, please try again later.',
        'empty' => 'No FAQ available for the moment.',
        'search_placeholder' => 'Search FAQ...',
        'empty_search' => 'No results found',
        'empty_search_description' => 'Your search returned no results. Try different terms.',
        'reset_search' => 'Clear search',
        'questions_count' => 'question|questions',
        'support_badge' => '24/7 Support',
        'response_badge' => '5min Response',
        'expert_badge' => 'Expert Team',
    ],
    'categories' => [
        'label' => 'Category',
        'index' => [
            'title' => 'FAQ Categories',
            'description' => 'Management of question and answer categories.',
        ],
        'create' => [
            'title' => 'Create Category',
            'description' => 'Create a new FAQ category.',
        ],
        'show' => [
            'title' => 'Edit :name',
            'description' => 'Edit the FAQ category.',
        ],
        'formulaire' => [
            'name' => 'Category name',
            'slug' => 'URL identifier',
            'slug_help' => 'Leave empty to generate automatically from name.',
            'icon' => 'Icon',
            'icon_help' => 'Bootstrap Icons class (e.g.: bi-server, bi-shield-lock).',
        ],
        'icon' => 'Icon',
        'faqs_count' => 'FAQ Count',
        'stats' => [
            'faqs_count' => '{0} No FAQs|{1} 1 associated FAQ|[2,*] :count associated FAQs',
        ],
    ],
];
