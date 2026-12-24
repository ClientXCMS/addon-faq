<?php

return [
    'permissions' => [
        'manage_faqs' => 'Gérer la FAQ',
    ],
    'settings' => [
        'title' => 'FAQ',
        'description' => 'Permet de gérer vos FAQ.',
        'usefulness_label' => 'Activer les votes d’utilité',
        'usefulness_help' => 'Décochez pour masquer les boutons Oui/Non et désactiver la collecte des votes.',
    ],
    'index' => [
        'title' => 'Gestion des FAQ',
        'description' => 'Liste des questions / réponses du système.',
    ],
    'faq' => [
        'create' => 'Vous avez bien créer votre FAQ.',
        'update' => 'Vous avez bien mis à jour votre FAQ.',
        'delete' => 'Vous avez bien supprimer votre FAQ.'
    ],
    'create' => [
        'title' => 'Créer votre FAQ',
        'description' => 'Permet de créer votre FAQ.',
    ],
    'update' => [
        'title' => 'Modification d\'une FAQ',
        'description' => 'Modifie votre FAQ.',
    ],
    'formulaire' => [
        'title' => 'Titre',
        'group' => 'Groupe',
        'product' => 'Produit',
        'category' => 'Catégorie',
        'none' => 'Aucun',
        'group_help' => 'Laissez vide pour rendre la FAQ générale ou ciblée sur un produit.',
        'product_help' => 'Optionnel : ciblez un produit précis. La FAQ sera affichée dans la page de configuration du produit lors de la commande.',
        'category_help' => 'Catégorie thématique pour organiser vos FAQ sur la page principale.',
        'answer' => 'Votre réponse',
        'display_sections' => 'Sections d\'affichage',
        'display_sections_help' => 'Sélectionnez les sections du site où cette FAQ doit être affichée.',
    ],
    'stats' => [
        'title' => 'Utilité de la question',
        'disabled_title' => 'Votes d\'utilité désactivés',
        'disabled_description' => 'Les votes d\'utilité pour cette FAQ sont actuellement désactivés. Activez-les dans les paramètres pour commencer à collecter des avis.',
        'description' => 'Synthèse des votes oui / non laissés par les clients.',
    ],
    'bouton' => [
        'update' => 'Mettre à jour',
    ],
    'client' => [
        'title' => 'FAQ',
        'description' => 'Réponses aux questions les plus fréquemment posées.',
        'general_title' => 'FAQ générale',
        'general_description' => 'Retrouvez les réponses aux questions que l\'on nous pose le plus souvent.',
        'group_title' => 'FAQ - :name',
        'group_description' => 'Toutes les réponses liées au groupe :name.',
        'product_title' => 'FAQ pour :name',
        'product_description' => 'Tout ce qu\'il faut savoir avant de commander :name.',
        'cta_text' => 'Toujours besoin d\'aide ? Notre support est là pour vous.',
        'cta_button' => 'Contacter le support',
        'useful_prompt' => 'Cette réponse vous a-t-elle été utile ?',
        'useful_yes' => 'Oui',
        'useful_no' => 'Non',
        'useful_stats_template' => ':percent% des clients ont trouvé cette réponse utile (:yes/:total).',
        'useful_stats_template_raw' => ':percent% des clients ont trouvé cette réponse utile (:yes/:total).',
        'feedback_positive' => 'Merci pour votre retour !',
        'feedback_negative' => 'Merci ! Nous allons améliorer cette réponse.',
        'feedback_error' => 'Impossible d\'enregistrer votre avis, veuillez réessayer plus tard.',
        'empty' => 'Aucune FAQ disponible pour le moment.',
        'search_placeholder' => 'Rechercher dans les FAQ...',
        'empty_search' => 'Aucun résultat trouvé',
        'empty_search_description' => 'Votre recherche n\'a donné aucun résultat. Essayez avec des termes différents.',
        'reset_search' => 'Effacer la recherche',
        'questions_count' => 'question|questions',
        'support_badge' => 'Support 24/7',
        'response_badge' => 'Réponse en 5min',
        'expert_badge' => 'Équipe experte',
    ],
    'categories' => [
        'label' => 'Catégorie',
        'index' => [
            'title' => 'Catégories FAQ',
            'description' => 'Gestion des catégories de questions / réponses.',
        ],
        'create' => [
            'title' => 'Créer une catégorie',
            'description' => 'Créer une nouvelle catégorie de FAQ.',
        ],
        'show' => [
            'title' => 'Modifier :name',
            'description' => 'Modifier la catégorie de FAQ.',
        ],
        'formulaire' => [
            'name' => 'Nom de la catégorie',
            'slug' => 'Identifiant URL',
            'slug_help' => 'Laisser vide pour générer automatiquement depuis le nom.',
            'icon' => 'Icône',
            'icon_help' => 'Classe Bootstrap Icons (ex: bi-server, bi-shield-lock).',
        ],
        'icon' => 'Icône',
        'faqs_count' => 'Nombre de FAQ',
        'stats' => [
            'faqs_count' => '{0} Aucune FAQ|{1} 1 FAQ associée|[2,*] :count FAQ associées',
        ],
    ],
];
