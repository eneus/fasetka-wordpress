# Fasetka 3D Viewer for WordPress

Shows STL, STEP, OBJ, GLB, FBX and other 3D files on pages and in WooCommerce products. WordPress 6.3 or later.

- Block "3D model", shortcode `[fasetka src="…"]`, a "3D model" tab on WooCommerce products.
- `readme.txt` is the page of the WordPress catalogue: description, the service it uses, questions.
- The viewer itself is a service at embed.fasetka.com; its guide is at https://fasetka.com/embed. This plugin only prints its tag.

Install: put the files into `wp-content/plugins/fasetka-3d-viewer` and switch the plugin on.

Translations: `languages/`. After changing texts update the `.po` and run `msgfmt -c -o languages/fasetka-3d-viewer-uk.mo languages/fasetka-3d-viewer-uk.po`.

GPL-2.0-or-later.
