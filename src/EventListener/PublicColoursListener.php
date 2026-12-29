<?php

declare(strict_types=1);

namespace Catlyn\WhiteThemeBundle\EventListener;

use Catlyn\WhiteThemeBundle\Controller\ColoursController;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * Answers the colours stylesheet before the admin firewall runs. The admin login page links every bundle stylesheet,
 * but the route sits under /admin, so without this the firewall redirects it to the login form and the browser
 * refuses the HTML as a stylesheet. The colours are CSS variables only, nothing that needs a login.
 */
final class PublicColoursListener
{
    public const PATH = '/admin/catlyn/white-theme/colours.css';

    public function __construct(private readonly ColoursController $colours)
    {
    }

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest() || $request->getPathInfo() !== self::PATH || !\in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return;
        }
        $event->setResponse(($this->colours)());
    }
}
