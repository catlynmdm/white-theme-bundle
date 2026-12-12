# Catlyn White Theme

A white theme for the classic Catlyn admin (`/admin`). The navigation, menus, tab bars, toolbars and trees turn light; your data and the forms stay as they are.

![A product open in the classic admin with the white theme](docs/editor.png)

![The settings menu with the white theme](docs/menu.png)

It is a stylesheet and nothing else: no database tables, no JavaScript, no changes to your data. Remove the bundle and the admin looks as before.

## Requirements

- Catlyn 1.0 or later with `catlyn/admin-ui-classic-bundle`
- PHP 8.4 or later

## Install

```bash
composer require catlyn/white-theme-bundle
```

Enable it in `config/bundles.php`:

```php
Catlyn\WhiteThemeBundle\CatlynWhiteThemeBundle::class => ['all' => true],
```

Publish the stylesheet and clear the cache:

```bash
bin/console assets:install public
bin/console cache:clear
```

Reload `/admin`.

## Colours and logo

Every colour has a default. Change the ones you want:

```yaml
# config/packages/catlyn_white_theme.yaml
catlyn_white_theme:
    accent: '#1d4ed8'        # active tab, primary buttons
    accent_text: '#ffffff'   # text on the accent colour
    background: '#f3f5f8'    # page background behind the panels
    surface: '#ffffff'       # navigation, toolbars, tab bars, menus
    hover: '#eef2f7'         # hovered buttons, tabs and menu entries
    border: '#dde2e8'        # lines between areas
    text: '#1f2937'          # text and icons
    muted: '#6b7280'         # secondary text
    logo: ~                  # public path, e.g. /bundles/app/logo.svg; empty keeps the Catlyn logo
```

Colours are hex values. Pick a dark `text` and a light `surface`: the theme turns the white admin icons dark, so it does not suit a dark surface.

## What it does not change

- The login page
- The Catlyn workspace (`/app`), which has its own theme settings
- The green **Save & Publish** button and coloured icons such as flags

## Uninstall

Remove the line from `config/bundles.php`, then:

```bash
composer remove catlyn/white-theme-bundle
bin/console cache:clear
```

## License

GPL-3.0-only. See [LICENSE.md](LICENSE.md).
