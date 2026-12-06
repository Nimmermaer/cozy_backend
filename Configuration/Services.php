<?php

declare(strict_types=1);

use Hn\McpServer\MCP\Tool\ToolInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Translation\Command\XliffLintCommand;
use Symfony\Component\Yaml\Command\LintCommand;
use TYPO3\CMS\Core\Core\Environment;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();
    if (class_exists(XliffLintCommand::class)) {
        $services->set(XliffLintCommand::class)
            ->public()
            ->tag('console.command', [
                'command' => 'lint:xliff',
                'description' => 'Lints language files ',
            ]);
    }
    if (class_exists(LintCommand::class)) {
        $services->set(LintCommand::class)
            ->public()
            ->tag('console.command', [
                'command' => 'lint:yaml',
                'description' => 'Lints a file and outputs encountered errors',
            ]);
    }

    // Developer tools for hn/typo3-mcp-server: only if it is installed and only in Development context,
    // because every registered tool is visible to the AI of every MCP user.
    if (interface_exists(ToolInterface::class) && Environment::getContext()->isDevelopment()) {
        $services->defaults()->autowire()->autoconfigure()
            ->load('Mblunck\\CozyBackend\\Mcp\\', __DIR__ . '/../Classes/Mcp/');
    }
};
