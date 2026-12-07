<?php

use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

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

$extension = 'eventplanner';
$plugin = 'register';

$signature = "{$extension}_{$plugin}";
$translationPath = "LLL:EXT:{$extension}/Resources/Private/Language/locallang_be_{$plugin}.xlf:";

// Register the plugin as content type (CType). No FlexForm argument here:
// the FlexForm is shown in an own "Settings" tab instead of the core "Plugin" tab.
ExtensionManagementUtility::addPlugin(
    new SelectItem(
        'select',
        "{$translationPath}plugin.name",
        $signature,
        "{$extension}-{$plugin}",
        $extension,
        "{$translationPath}plugin.description",
    )
);

$GLOBALS['TCA']['tt_content']['types'][$signature]['columnsOverrides']['pi_flexform']['config']['ds'] =
    "FILE:EXT:{$extension}/Configuration/Flexforms/{$plugin}.xml";

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    "--div--;{$translationPath}flexforms_general.title,pi_flexform,pages",
    $signature,
    'after:palette:headers'
);
