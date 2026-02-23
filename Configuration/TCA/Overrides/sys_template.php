<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

ExtensionManagementUtility::addStaticFile(
    'bjk_responsive_visibility',
    'Configuration/TypoScript/',
    'Responsive Visibility (bjk_responsive_visibility)'
);
