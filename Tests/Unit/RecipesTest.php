<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * Keeps the AI recipes in Resources/Private/Ai/cozy-backend/recipes consistent
 * with the extension: valid frontmatter, known mechanisms and TYPO3 versions,
 * existing example paths and a decision tree that references every recipe.
 *
 * It checks structure and references, not whether the content is correct.
 */
final class RecipesTest extends TestCase
{
    private const RECIPE_DIRECTORY = __DIR__ . '/../../Resources/Private/Ai/cozy-backend/recipes';
    private const DECISION_TREE = self::RECIPE_DIRECTORY . '/_decision-tree.md';
    private const REQUIRED_KEYS = ['id', 'title', 'editor_need', 'mechanism', 'typo3', 'version_notes', 'examples', 'anti_pattern'];
    private const MECHANISMS = ['page-tsconfig', 'user-tsconfig', 'tca-override', 'site-set', 'event', 'typoscript', 'fluid', 'system-config'];
    private const TYPO3_VERSIONS = [13, 14];

    /**
     * @return iterable<string, array{string}>
     */
    public static function recipeFiles(): iterable
    {
        foreach (glob(self::RECIPE_DIRECTORY . '/*.md') ?: [] as $file) {
            if (!str_starts_with(basename($file), '_')) {
                yield basename($file) => [$file];
            }
        }
    }

    #[Test]
    #[DataProvider('recipeFiles')]
    public function recipeHasValidFrontmatter(string $file): void
    {
        $meta = self::frontmatter($file);

        foreach (self::REQUIRED_KEYS as $key) {
            self::assertNotEmpty($meta[$key] ?? null, sprintf('Key "%s" is missing or empty', $key));
        }
        self::assertSame(basename($file, '.md'), $meta['id'], 'id must match the file name');
        self::assertContains($meta['mechanism'], self::MECHANISMS, 'Unknown mechanism');
        foreach ((array)$meta['typo3'] as $version) {
            self::assertContains((int)$version, self::TYPO3_VERSIONS, 'Unsupported TYPO3 version');
        }
    }

    #[Test]
    #[DataProvider('recipeFiles')]
    public function recipeExamplesExist(string $file): void
    {
        foreach ((array)(self::frontmatter($file)['examples'] ?? []) as $path) {
            self::assertFileExists(dirname(__DIR__, 2) . '/' . $path, 'Example path does not exist');
        }
    }

    #[Test]
    public function decisionTreeReferencesExactlyTheExistingRecipes(): void
    {
        $tree = (string)file_get_contents(self::DECISION_TREE);
        preg_match_all('/`([a-z0-9-]+)`/', $tree, $matches);
        $referenced = array_values(array_unique($matches[1]));
        $existing = array_map(static fn(array $args): string => basename($args[0], '.md'), iterator_to_array(self::recipeFiles(), false));

        sort($referenced);
        sort($existing);
        self::assertSame($existing, $referenced);
    }

    /**
     * @return array<string, mixed>
     */
    private static function frontmatter(string $file): array
    {
        $content = (string)file_get_contents($file);
        self::assertMatchesRegularExpression('/\A---\n.*?\n---\n/s', $content, 'Frontmatter is missing');
        preg_match('/\A---\n(.*?)\n---\n/s', $content, $match);
        $meta = Yaml::parse($match[1]);
        self::assertIsArray($meta);
        return $meta;
    }
}
