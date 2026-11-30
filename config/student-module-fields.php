<?php

// Form field schemas for each Students dropdown module content editor.
// Types: text, textarea, lines (one item per line -> array), repeater (list of items with sub-fields)

return [
    'student-payment' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'poster_badge', 'type' => 'text', 'label' => 'Poster badge'],
        ['name' => 'poster_title', 'type' => 'textarea', 'label' => 'Poster title (one line per row)'],
        ['name' => 'poster_text', 'type' => 'textarea', 'label' => 'Poster description'],
        ['name' => 'methods_label', 'type' => 'text', 'label' => 'Payment methods label'],
        [
            'name' => 'methods', 'type' => 'repeater', 'label' => 'Payment methods', 'item_label' => 'Method',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon (Font Awesome class, e.g. fa-mobile-alt)'],
                ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
            ],
        ],
        ['name' => 'steps_label', 'type' => 'text', 'label' => 'Steps label'],
        ['name' => 'steps_title', 'type' => 'text', 'label' => 'Steps title'],
        [
            'name' => 'steps', 'type' => 'repeater', 'label' => 'Process steps', 'item_label' => 'Step',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
            ],
        ],
        ['name' => 'note_text', 'type' => 'textarea', 'label' => 'Note text'],
    ],

    'office-of-student-affairs' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'about_label', 'type' => 'text', 'label' => 'About label'],
        ['name' => 'about_title', 'type' => 'text', 'label' => 'About title'],
        ['name' => 'about_text', 'type' => 'textarea', 'label' => 'About text (separate paragraphs with a blank line)'],
        ['name' => 'office_location', 'type' => 'text', 'label' => 'Office location'],
        ['name' => 'office_hours', 'type' => 'text', 'label' => 'Office hours'],
        ['name' => 'office_phone', 'type' => 'text', 'label' => 'Office phone'],
        ['name' => 'tip_text', 'type' => 'textarea', 'label' => 'Tip text'],
        ['name' => 'services_label', 'type' => 'text', 'label' => 'Services label'],
        ['name' => 'services_title', 'type' => 'text', 'label' => 'Services title'],
        [
            'name' => 'services', 'type' => 'repeater', 'label' => 'Service cards', 'item_label' => 'Service',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
                ['name' => 'url', 'type' => 'text', 'label' => 'Link URL'],
            ],
        ],
    ],

    'student-organizations' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'section_label', 'type' => 'text', 'label' => 'Section label'],
        ['name' => 'section_title', 'type' => 'text', 'label' => 'Section title'],
        ['name' => 'section_intro', 'type' => 'textarea', 'label' => 'Section intro'],
        [
            'name' => 'organizations', 'type' => 'repeater', 'label' => 'Organization cards', 'item_label' => 'Organization',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
            ],
        ],
        ['name' => 'recog_label', 'type' => 'text', 'label' => 'Recognition label'],
        ['name' => 'recog_title', 'type' => 'text', 'label' => 'Recognition title'],
        ['name' => 'recog_text', 'type' => 'textarea', 'label' => 'Recognition text'],
        ['name' => 'recog_button', 'type' => 'text', 'label' => 'Button text'],
        ['name' => 'recog_url', 'type' => 'text', 'label' => 'Button URL'],
        ['name' => 'requirements_label', 'type' => 'text', 'label' => 'Requirements label'],
        ['name' => 'requirements', 'type' => 'lines', 'label' => 'Requirements (one per line)'],
    ],

    'bcc-chronicle' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'section_label', 'type' => 'text', 'label' => 'Section label'],
        ['name' => 'section_title', 'type' => 'text', 'label' => 'Section title'],
        ['name' => 'empty_title', 'type' => 'text', 'label' => 'Empty state title'],
        ['name' => 'empty_text', 'type' => 'textarea', 'label' => 'Empty state text'],
    ],

    'college-yearbook' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
        ['name' => 'text', 'type' => 'textarea', 'label' => 'Content (separate paragraphs with a blank line)'],
        ['name' => 'note_text', 'type' => 'textarea', 'label' => 'Note text'],
    ],

    'community-extension-services' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'about_label', 'type' => 'text', 'label' => 'About label'],
        ['name' => 'about_title', 'type' => 'text', 'label' => 'About title'],
        ['name' => 'about_text', 'type' => 'textarea', 'label' => 'About text (separate paragraphs with a blank line)'],
        ['name' => 'office_location', 'type' => 'text', 'label' => 'Office location'],
        ['name' => 'office_hours', 'type' => 'text', 'label' => 'Office hours'],
        ['name' => 'office_phone', 'type' => 'text', 'label' => 'Office phone'],
        ['name' => 'tip_text', 'type' => 'textarea', 'label' => 'Tip text'],
        ['name' => 'services_label', 'type' => 'text', 'label' => 'Programs label'],
        ['name' => 'services_title', 'type' => 'text', 'label' => 'Programs title'],
        [
            'name' => 'services', 'type' => 'repeater', 'label' => 'Extension programs', 'item_label' => 'Program',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon (Font Awesome class)'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
                ['name' => 'url', 'type' => 'text', 'label' => 'Link URL'],
            ],
        ],
        ['name' => 'programs_label', 'type' => 'text', 'label' => 'Process label'],
        ['name' => 'programs_title', 'type' => 'text', 'label' => 'Process title'],
        [
            'name' => 'programs', 'type' => 'repeater', 'label' => 'Process steps', 'item_label' => 'Step',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
            ],
        ],
        ['name' => 'note_text', 'type' => 'textarea', 'label' => 'Note text'],
    ],

    'local-government-linkages' => [
        ['name' => 'banner_subtitle', 'type' => 'text', 'label' => 'Banner subtitle'],
        ['name' => 'about_label', 'type' => 'text', 'label' => 'About label'],
        ['name' => 'about_title', 'type' => 'text', 'label' => 'About title'],
        ['name' => 'about_text', 'type' => 'textarea', 'label' => 'About text (separate paragraphs with a blank line)'],
        ['name' => 'office_location', 'type' => 'text', 'label' => 'Office location'],
        ['name' => 'office_hours', 'type' => 'text', 'label' => 'Office hours'],
        ['name' => 'office_phone', 'type' => 'text', 'label' => 'Office phone'],
        ['name' => 'tip_text', 'type' => 'textarea', 'label' => 'Tip text'],
        ['name' => 'services_label', 'type' => 'text', 'label' => 'Partners label'],
        ['name' => 'services_title', 'type' => 'text', 'label' => 'Partners title'],
        [
            'name' => 'services', 'type' => 'repeater', 'label' => 'Linkage partners', 'item_label' => 'Partner',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon (Font Awesome class)'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
                ['name' => 'url', 'type' => 'text', 'label' => 'Link URL'],
            ],
        ],
        ['name' => 'programs_label', 'type' => 'text', 'label' => 'Benefits label'],
        ['name' => 'programs_title', 'type' => 'text', 'label' => 'Benefits title'],
        [
            'name' => 'programs', 'type' => 'repeater', 'label' => 'Benefit items', 'item_label' => 'Benefit',
            'fields' => [
                ['name' => 'icon', 'type' => 'text', 'label' => 'Icon'],
                ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                ['name' => 'text', 'type' => 'textarea', 'label' => 'Description'],
            ],
        ],
        ['name' => 'note_text', 'type' => 'textarea', 'label' => 'Note text'],
    ],
];
