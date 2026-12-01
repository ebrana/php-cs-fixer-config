<?php

declare(strict_types=1);

namespace Ebrana\CsFixerConfig;

use PhpCsFixer\Config as FixerConfig;
use PhpCsFixer\Finder;

/**
 * The eBRANA coding standard for PHP-CS-Fixer.
 *
 * A project's .php-cs-fixer.dist.php declares only what to check:
 *
 *     return Config::create($finder)->setCacheFile(__DIR__.'/.php-cs-fixer.cache');
 */
final class Config
{
    /**
     * A ready-to-use fixer config: the rule set of {@see self::rules()} plus the switches the
     * rule set needs. The returned object is a regular PhpCsFixer\Config, so a project can still
     * call setCacheFile(), or setRules() with its own additions on top of self::rules().
     */
    public static function create(Finder $finder): FixerConfig
    {
        return (new FixerConfig())
            // PHP-CS-Fixer 3.95 knows the syntax only up to PHP 8.5 and refuses to run on a newer
            // PHP (PHP-CS-Fixer/PHP-CS-Fixer#9954). Dropped once the required release supports 8.6.
            ->setUnsupportedPhpVersionAllowed(true)
            ->setRiskyAllowed(true)
            ->setRules(self::rules())
            ->setFinder($finder);
    }

    /**
     * @return array<string, array<string, mixed>|bool>
     */
    public static function rules(): array
    {
        return [
            '@Symfony' => true,
            '@Symfony:risky' => true,

            // Disable the leading-backslash micro-optimisation that @Symfony:risky turns on
            // (\sprintf, \count, \PHP_URL_PATH, ...): too noisy for little gain.
            'native_function_invocation' => false,
            'native_constant_invocation' => false,

            // --- Documented Symfony standards that @Symfony / @Symfony:risky do not enable ---
            // https://symfony.com/doc/current/contributing/code/standards.html

            // "Always use identical comparison unless you need type juggling" (=== / !==).
            // RISKY: rewrites == to ===.
            'strict_comparison' => true,
            // "Declare class properties before methods" and "public methods first, then
            // protected, then private" (constructor and PHPUnit setUp/tearDown kept first).
            'ordered_class_elements' => [
                'order' => [
                    'use_trait',
                    'case',
                    'constant_public', 'constant_protected', 'constant_private',
                    'property_public', 'property_protected', 'property_private',
                    'construct',
                    'destruct',
                    'magic',
                    'phpunit',
                    'method_public', 'method_protected', 'method_private',
                ],
            ],

            // --- eBRANA rules on top of the Symfony standard ---

            // Keep inline `/** @var */` narrowing hints as real PHPDoc (PHPStan relies on them);
            // @Symfony's phpdoc_to_comment would otherwise demote them to plain comments.
            'phpdoc_to_comment' => ['ignored_tags' => ['var']],
            // declare(strict_types=1) in every file.
            'declare_strict_types' => true,
            // null last in native unions: `string|null`, not `null|string`.
            'ordered_types' => ['null_adjustment' => 'always_last', 'sort_algorithm' => 'none'],
            // `?Foo $x = null` when the default value is null.
            'nullable_type_declaration_for_default_null_value' => true,
            // Short list syntax: `[$a, $b] = ...`.
            'list_syntax' => ['syntax' => 'short'],
            // `static function () {}` for closures that do not use $this.
            'static_lambda' => true,
            // Strip bookkeeping annotations.
            'general_phpdoc_annotation_remove' => [
                'annotations' => ['author', 'created', 'version', 'copyright', 'license', 'package'],
            ],
        ];
    }
}
