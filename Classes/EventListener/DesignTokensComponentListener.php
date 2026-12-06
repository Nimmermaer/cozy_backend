<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Fluid\Core\Component\DeclarativeComponentCollection;
use TYPO3\CMS\Fluid\Event\ProvideStaticVariablesToComponentEvent;

/**
 * Provides the design tokens as {designTokens} to every component of the
 * Cozy Backend collection.
 *
 * Static variables must not depend on runtime information such as the
 * request or the site; they may be used for static analysis. The token file
 * therefore has a fixed path. It is the Figma export and also the source of
 * the SCSS variables (config.js, Style Dictionary). The event is dispatched on every component
 * render, so the file is read once per process.
 */
#[AsEventListener(
    identifier: 'cozy-backend/design-tokens',
)]
final class DesignTokensComponentListener
{
    private const COLLECTION = 'Mblunck\\CozyBackend\\Components';
    private const TOKEN_FILE = 'EXT:cozy_backend/Resources/Private/DesignTokens/designTokens.json';

    /**
     * @var array<string, mixed>|null
     */
    private ?array $designTokens = null;

    public function __invoke(ProvideStaticVariablesToComponentEvent $event): void
    {
        $collection = $event->getComponentCollection();
        if (!$collection instanceof DeclarativeComponentCollection || $collection->getNamespace() !== self::COLLECTION) {
            return;
        }
        $event->setStaticVariables([
            ...$event->getStaticVariables(),
            'designTokens' => $this->designTokens ??= $this->loadDesignTokens(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function loadDesignTokens(): array
    {
        $file = GeneralUtility::getFileAbsFileName(self::TOKEN_FILE);
        if ($file === '' || !is_file($file)) {
            return [];
        }
        $tokens = json_decode((string)file_get_contents($file), true);
        return is_array($tokens) ? $tokens : [];
    }
}
