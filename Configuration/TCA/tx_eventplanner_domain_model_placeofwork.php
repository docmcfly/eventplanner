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
        'title' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_placeofwork',
        'label' => 'name',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'sortby' => 'sorting',
        'delete' => 'deleted',
        'hideTable' => true,
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'iconfile' => 'EXT:eventplanner/Resources/Public/Icons/tx_eventplanner_domain_model_placeofwork.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'name, max_members, members'],
    ],
    'columns' => [
        'name' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_placeofwork.name',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim'
            ],
        ],
        'max_members' => [
            'exclude' => false,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_placeofwork.max_members',
            'config' => [
                'type' => 'number',
                'size' => 4,
                'required' => true,
                'range' => [
                    'lower' => 0
                ],
                'default' => 0,
            ],
            
        ],
        'members' => [
            'exclude' => true,
            'label' => 'LLL:EXT:eventplanner/Resources/Private/Language/locallang_db.xlf:tx_eventplanner_domain_model_placeofwork.members',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'fe_users',
                'MM' => 'tx_eventplanner_placeofwork_frontenduser_mm',
            ],
            
        ],
    
        'event' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
