<?php

declare(strict_types=1);

namespace Catlyn\WhiteThemeBundle\Controller;

use Catlyn\WhiteThemeBundle\DependencyInjection\Configuration;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The configured colours as CSS variables. The stylesheet itself is a static file.
 */
final class ColoursController
{
    /** @param array<string, ?string> $config */
    public function __construct(private readonly array $config)
    {
    }

    #[Route('/colours.css', name: 'catlyn_white_theme_colours', methods: ['GET'])]
    public function __invoke(): Response
    {
        $lines = [];
        foreach (array_keys(Configuration::COLOURS) as $name) {
            $lines[] = sprintf('    --cwt-%s: %s;', str_replace('_', '-', $name), $this->config[$name]);
        }
        if (!empty($this->config['logo'])) {
            $lines[] = sprintf('    --cwt-logo: url("%s");', $this->config['logo']);
        }

        $response = new Response(":root {\n" . implode("\n", $lines) . "\n}\n", 200, ['Content-Type' => 'text/css; charset=UTF-8']);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->setPrivate();
        $response->setMaxAge(300);

        return $response;
    }
}
