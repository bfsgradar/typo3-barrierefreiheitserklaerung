<?php

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

(static function (): void {
    $l = 'LLL:EXT:barrierefreiheitserklaerung/Resources/Private/Language/locallang_be.xlf:';
    $typ = 'barrierefreiheitserklaerung';
    $formular = 'FILE:EXT:barrierefreiheitserklaerung/Configuration/FlexForms/Erklaerung.xml';

    ExtensionManagementUtility::addTcaSelectItem('tt_content', 'CType', [
        'label' => $l . 'element',
        'description' => $l . 'element_beschreibung',
        'value' => $typ,
        'icon' => $typ,
        'group' => 'special',
    ]);
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$typ] = $typ;
    $GLOBALS['TCA']['tt_content']['types'][$typ] = [
        'showitem' => '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,--palette--;;general,--palette--;;headers,pi_flexform,'
            . '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,--palette--;;language,'
            . '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,--palette--;;hidden,--palette--;;access',
        'columnsOverrides' => ['pi_flexform' => ['label' => $l . 'angaben']],
    ];
    // TYPO3 14 kennt je Inhaltstyp genau eine Datenstruktur, TYPO3 13 sucht sie über den Schlüssel „*,CType“.
    if ((new Typo3Version())->getMajorVersion() >= 14) {
        $GLOBALS['TCA']['tt_content']['types'][$typ]['columnsOverrides']['pi_flexform']['config']['ds'] = $formular;
    } else {
        $GLOBALS['TCA']['tt_content']['columns']['pi_flexform']['config']['ds']['*,' . $typ] = $formular;
    }
})();
