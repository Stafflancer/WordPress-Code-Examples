# Stafflancer Code Presentation

Version **0.1.2**. An optional WordPress plugin for highlighting explicitly marked native Code blocks and adding accessible copy controls. The 0.1.1 baseline was deployed on Stafflancer on 14 December 2026; 0.1.2 is its scoped readability update. Deployment smoke testing was limited to the pages and preview described below.

## Features

- Local PrismJS 1.30.0 highlighting for PHP, JSON, CSS, JavaScript and HTML; plain text is also supported.
- Copy the original code text, not highlighting markup. Manual selection fallback when clipboard access fails.
- Keyboard-focusable scrollable code frames and accessible feedback.
- Load assets only on singular posts that contain an explicitly marked native Code block, including nested blocks.
- Keep existing post content and an existing global Prism library unchanged. No external CDN, public API or admin settings.

The plugin does not execute code examples. It skips code that already contains child elements, and skips highlighting (not copying) for source longer than 50,000 characters. Unmarked blocks remain native Code blocks.

## Install and use

PHP 7.4 or newer is required by the plugin header. Use a supported WordPress release with the block editor. The exact minimum WordPress version has not been established by integration tests.

1. Download or clone this repository. Package only the `stafflancer-code-presentation` directory into a ZIP, with that directory at the ZIP root. Do not upload the entire repository as a plugin.
2. On a test site, install via Plugins > Add New > Upload Plugin and activate.
3. Insert a native Code block in a post. In the Advanced panel, set **Additional CSS class(es)** to `sl-tutorial-code language-php` for PHP. Other supported language classes are `language-json`, `language-css`, `language-javascript`, `language-html` and `language-text`. Use ordinary escaped text in the Code block.
4. Preview the post. Check the highlighting, original copied text, keyboard controls and mobile scrolling.
5. Deactivate the plugin to remove its presentation enhancements without editing the saved article code.

Filename labels and GitHub source links can remain separate native blocks in the article. The plugin supplies language labels, not automatic filenames or repository links.

## Test suite

Run from this directory:

```sh
php -l stafflancer-code-presentation.php
php -l tests/enqueue-test.php
php tests/enqueue-test.php
node --check assets/prism-bundle.js
node --check assets/code.js
python -m pip install playwright==1.57.0
python tests/browser-test.py
```

The original browser fixture expects Chromium at `/usr/bin/chromium`. The repository workflow installs Playwright Chromium and creates that path when necessary. See [TEST-RESULTS.txt](TEST-RESULTS.txt) for the isolated checks and their limitations. The fixture uses WordPress API doubles, simulated clipboard access and synthetic data.

## Deployment evidence and limits

The 0.1.1 package passed 17 local checks on PHP 8.4.24 and Chromium, including marked-block detection, five-language highlighting, source preservation, no page overflow at a 390px fixture width and clipboard failure handling. On Stafflancer, the activated plugin displayed seven highlighted/plain-text code frames and copy buttons in the authenticated tutorial preview. The copy button reported success; actual system clipboard contents could not be independently read. The homepage and the unmarked ACF pillar loaded without the new assets. Live mobile viewport, console inspection and a comprehensive WordPress compatibility matrix remain unverified.

The 0.1.1 baseline matched its reviewed installation ZIP. Version 0.1.2 changes the CSS palette, cache version and documentation, and adds a regression test; JavaScript and vendor library are unchanged. This README is updated to reflect the deployment. Original ZIP SHA-256: `74dd697482fd3c0ac2931f7071310bcea8fb81808bef059c3f75333492d08fae`.

## Licensing

Stafflancer code: GPL-2.0-only. PrismJS 1.30.0: MIT, with its [original license notice](PRISM-LICENSE.txt). The bundled minified source is derived from the official [PrismJS v1.30.0 components](https://github.com/PrismJS/prism/tree/v1.30.0/components), wrapped in an isolated namespace with manual highlighting enabled. No commercial plugins, client code or credentials are included.

## Readability update 0.1.2

The approved light code panel remains light in either site color mode. Dark syntax colors are applied only inside enhanced, explicitly marked code frames. The toolbar, JavaScript behavior and conditional asset loading are unchanged. The CSS asset version is bumped for cache invalidation. Run `python tests/contrast-test.py` for four local contrast and isolation regression cases. Minimum observed contrast in the simulated theme fixture: 6.70:1. This is not a site-wide accessibility audit.
