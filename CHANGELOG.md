# Changelog

## Unreleased

- The colours stylesheet also loads on the admin login page. It sits under /admin, so the firewall redirected it to the login form and the browser refused the HTML as a stylesheet (console error on the login page). It is now answered before the firewall; it holds CSS variables only.

## 1.0.0 - 2026-12-12

- White theme for the classic admin: navigation, menus, tab bars, element toolbar, trees and buttons
- Colours and logo set in config
