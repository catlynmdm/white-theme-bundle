<?php

declare(strict_types=1);

namespace Catlyn\WhiteThemeBundle;

use Catlyn\Extension\Bundle\AbstractCatlynBundle;
use Catlyn\Extension\Bundle\CatlynBundleAdminClassicInterface;
use Catlyn\Extension\Bundle\Traits\BundleAdminClassicTrait;
use Catlyn\Extension\Bundle\Traits\PackageVersionTrait;

final class CatlynWhiteThemeBundle extends AbstractCatlynBundle implements CatlynBundleAdminClassicInterface
{
    use BundleAdminClassicTrait;
    use PackageVersionTrait;

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function getNiceName(): string
    {
        return 'Catlyn White Theme';
    }

    public function getDescription(): string
    {
        return 'White theme for the classic admin.';
    }

    protected function getComposerPackageName(): string
    {
        return 'catlyn/white-theme-bundle';
    }

    public function getCssPaths(): array
    {
        // the colours come last so they win over the defaults in the stylesheet
        return ['/bundles/catlynwhitetheme/css/white-theme.css', EventListener\PublicColoursListener::PATH];
    }
}
