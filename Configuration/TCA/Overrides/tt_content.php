<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') or die();

$typo3Version = GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion();

// Select items: v11 positional arrays | v12+ named arrays
if ($typo3Version >= 12) {
    $breakpointItems = [
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.always', 'value' => ''],
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.sm', 'value' => 'sm'],
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.md', 'value' => 'md'],
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.lg', 'value' => 'lg'],
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.xl', 'value' => 'xl'],
        ['label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.xxl', 'value' => 'xxl'],
    ];
} else {
    $breakpointItems = [
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.always', ''],
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.sm', 'sm'],
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.md', 'md'],
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.lg', 'lg'],
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.xl', 'xl'],
        ['LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint.xxl', 'xxl'],
    ];
}

// Add column to tt_content
ExtensionManagementUtility::addTCAcolumns('tt_content', [
    'tx_bjkresponsive_minbreakpoint' => [
        'label' => 'LLL:EXT:bjk_responsive_visibility/Resources/Private/Language/locallang.xlf:field.minbreakpoint',
        'l10n_mode' => 'exclude',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => $breakpointItems,
            'default' => '',
        ],
    ],
]);

// Append field to the frames palette (Appearance tab, global for all CTypes)
ExtensionManagementUtility::addFieldsToPalette(
    'tt_content',
    'frames',
    'tx_bjkresponsive_minbreakpoint',
    'after:space_after_class'
);
