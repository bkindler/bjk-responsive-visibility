<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Responsive Visibility',
    'description' => 'Adds a minimum viewport breakpoint selector to all content elements. Elements are hidden below the chosen breakpoint using Bootstrap CSS utility classes.',
    'category' => 'fe',
    'author' => 'Björn Kindler',
    'author_email' => 'info@kindler-webservices.de',
    'state' => 'stable',
    'version' => '1.0.1',
    'constraints' => [
        'depends' => [
            'typo3' => '11.5.0-14.99.99',
            'bootstrap_package' => '13.0.0-16.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
