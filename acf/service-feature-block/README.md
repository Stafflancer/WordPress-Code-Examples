# ACF Service Feature Block

**Tested: all 22 isolated PHP checks passed, including rendering behavior and ACF version handling.** PHP syntax and JSON validation also passed in [GitHub Actions](https://github.com/Stafflancer/WordPress-Code-Examples/actions/runs/49410279034).

Requires compatible WordPress and licensed ACF PRO 6.6 or later. No WordPress core or commercial plugin is included.

## Installation in an isolated test site

1. Copy `service-feature/` into the active child theme's `blocks/` directory. Do not edit a third-party parent theme.
2. Add this line once inside the PHP section of the child theme's existing `functions.php`:

   ```php
   require_once get_stylesheet_directory() . '/blocks/service-feature/loader.php';
   ```
3. Activate ACF PRO, check the field group and insert Service Feature beneath an H2. Fill in the heading and optional fields. Provide attachment alt text and descriptive link text.
4. The JSON load filter adds a directory but does not redirect dashboard saves. Use unique field keys in your project. ACF may offer to synchronize the field group.
5. The example uses an H3, same-tab links, scoped CSS and no alignment controls. Verify custom classes and unique anchors on the frontend. Switching themes may leave the block unregistered; its saved data remains in post content. Use a plugin when registration must persist across themes.

## Run isolated tests

```sh
php -l service-feature/loader.php
php -l service-feature/render.php
php tests/render-test.php
php tests/loader-test.php missing
php tests/loader-test.php 6.5
php tests/loader-test.php 6.6
```

**Test results:** 19 rendering checks and 3 dependency/version checks passed using WordPress and ACF test doubles. See [the full test report](TEST-RESULTS.txt) for the scope. These are isolated tests, not WordPress/ACF PRO integration tests. Before deployment, verify insertion, field loading, save/reload, repeated instances, classes/anchors, responsive images, accessibility and PHP debug output on your staging installation.

Related reading: [ACF WordPress development guide](https://stafflancer.com/acf-wordpress-development-guide/). The dedicated ACF Blocks tutorial is awaiting publication.
