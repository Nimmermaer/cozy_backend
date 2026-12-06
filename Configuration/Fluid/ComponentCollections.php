<?php

declare(strict_types=1);

/**
 * Fluid component collections (TYPO3 >= 14.1, Feature #108508).
 *
 * The key is the namespace of the collection. It is registered globally as
 * prefix "cozybackend" in Configuration/Fluid/Namespaces.php, so templates
 * call components without an xmlns declaration: <cozybackend:atoms.button />
 *
 * Design tokens are provided by DesignTokensComponentListener.
 */
return [
    'Mblunck\\CozyBackend\\Components' => [
        'templatePaths' => [
            10 => 'EXT:cozy_backend/Resources/Private/Components',
        ],
        'additionalArgumentsAllowed' => true,
    ],
];
