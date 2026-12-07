<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

/**
 * The element list once more, this time as a plain content element without
 * Extbase plugin registration and without USER: rendering is done by the core
 * processors database-query and record-transformation (Contentelements.typoscript).
 * It uses the same FlexForm as the USER variant.
 */
call_user_func(static function (string $table, string $extensionKey): void {

    ExtensionManagementUtility::addRecordType(
        new SelectItem(
            type: 'select',
            label: 'LLL:EXT:' . $extensionKey . '/Resources/Private/Language/locallang.xlf:tt_content.cozybackend_list_dataprocessing',
            value: 'cozybackend_list_dataprocessing',
            icon: 'cozy-puzzle',
            group: 'cozyBackend',
            description: 'LLL:EXT:' . $extensionKey . '/Resources/Private/Language/locallang.xlf:tt_content.cozybackend_list_dataprocessing.description',
        ),
        '--div--;core.form.tabs:general, --palette--;;general, --palette--;;headers,
         --div--;core.form.tabs:plugin, pi_flexform,
         --div--;core.form.tabs:appearance, --palette--;;frames, --palette--;;appearanceLinks,
         --div--;core.form.tabs:language, --palette--;;language,
         --div--;core.form.tabs:access, --palette--;;hidden, --palette--;;access,
         --div--;core.form.tabs:notes, rowDescription,
         --div--;core.form.tabs:extended,',
        [
            'columnsOverrides' => [
                'pi_flexform' => [
                    'config' => [
                        'ds' => 'FILE:EXT:cozy_backend/Configuration/FlexForms/cozy_backend_list.xml',
                    ],
                ],
            ],
        ]
    );

}, 'tt_content', 'cozy_backend');
