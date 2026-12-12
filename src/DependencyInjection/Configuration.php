<?php

declare(strict_types=1);

namespace Catlyn\WhiteThemeBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    /** name => [default, what it colours] */
    public const array COLOURS = [
        'accent' => ['#1d4ed8', 'Active tab, selected rows, links and primary buttons'],
        'accent_text' => ['#ffffff', 'Text on the accent colour'],
        'background' => ['#f3f5f8', 'Page background behind the panels'],
        'surface' => ['#ffffff', 'Navigation, toolbars, tab bars and menus'],
        'hover' => ['#eef2f7', 'Hovered buttons, tabs and menu entries'],
        'border' => ['#dde2e8', 'Lines between areas'],
        'text' => ['#1f2937', 'Text and icons'],
        'muted' => ['#6b7280', 'Secondary text'],
    ];

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $tree = new TreeBuilder('catlyn_white_theme');
        $children = $tree->getRootNode()->children();
        foreach (self::COLOURS as $name => [$default, $info]) {
            $children->scalarNode($name)
                ->info($info)
                ->defaultValue($default)
                ->validate()
                    ->ifTrue(static fn ($v): bool => !\is_string($v) || !preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $v))
                    ->thenInvalid('Use a hex colour such as #1d4ed8, got %s.')
                ->end()
            ->end();
        }
        $children->scalarNode('logo')
            ->info('Public path of a logo for the top right corner, for example /bundles/app/logo.svg. Empty keeps the Catlyn logo.')
            ->defaultNull()
            ->validate()
                ->ifTrue(static fn ($v): bool => $v !== null && (!\is_string($v) || !preg_match('#^/[A-Za-z0-9_\-./]+$#', $v)))
                ->thenInvalid('Use a public path that starts with /, got %s.')
            ->end()
        ->end();

        return $tree;
    }
}
