<?php

/**
 *
 * This file is part of the "Event Planner" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

return [
    'ctrl' => [
        'title' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event',
        'label' => 'name',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'iconfile' => 'EXT:eventplanner/Resources/Public/Icons/tx_eventplanner_domain_model_event.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'hidden, name, description, register_end, event_coordinator,  max_votes, display_names, place_of_work'],
    ],
    'columns' => [
        'name' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.name',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'max_votes' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.max_votes',
            'description' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.max_votes.description',
            'config' => [
                'type' => 'number',
                'size' => 4,
                'required' => true,
                'range' => [
                    'lower' => 0
                ],
                'default' => 0
            ]
        ],
        'display_names' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.display_names',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.display_names'
                    ]
                ],
                'default' => 1
            ]
        ],
        'description' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
                'fieldControl' => [
                    'fullScreenRichtext' => [
                        'disabled' => false,
                    ],
                ],
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'required' => true,
            ],

        ],
        'register_end' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.register_end',
            'config' => [
                'dbType' => 'date',
                'type' => 'datetime',
                'format' => 'date',
                'required' => true,
                'default' => null,
            ],
        ],
        'event_coordinator' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.event_coordinator',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'minitems' => 0,
                'maxitems' => 1,
            ],
        ],
        'place_of_work' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_event.place_of_work',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_eventplanner_domain_model_placeofwork',
                'foreign_field' => 'event',
                'foreign_sortby' => 'sorting',
                'maxitems' => 9999,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'useSortable' => 1
                ],
            ],

        ],

    ],
];
