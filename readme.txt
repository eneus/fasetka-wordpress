=== Fasetka 3D Viewer ===
Contributors: fasetka
Tags: 3d viewer, stl, step, glb, woocommerce
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows STL, STEP, OBJ, GLB, FBX and other 3D files on your pages and in WooCommerce products. No code.

== Description ==

Upload a 3D file to the media library, add the "3D model" block, and visitors can turn, zoom and open it full screen, on a computer or a phone.

* Formats: STL, STEP, IGES, OBJ, GLB, 3MF, FBX, PLY, 3DS and Fasetka scenes.
* A view on the page, or a link that opens the model over it.
* WooCommerce: choose a file in the product's data and the product gets a "3D model" tab.
* Choose the buttons visitors get: sides, wireframe and X-ray, colour, material, section, taking apart, measuring, grid, turning, zoom, screenshot, download.
* Theme, colours, a transparent background, height, slow turning, a grid with sizes: one, two or three planes.
* The shortcode `[fasetka src="https://example.com/part.stl"]` for classic themes and page builders.

The viewer is free, for shops and companies too. It shows a small Fasetka mark in the corner of the view.

== External services ==

The plugin shows models with the Fasetka viewer, a service at embed.fasetka.com. A page with a 3D model loads the viewer's script and its frame from there, so that server (run on Cloudflare) sees the visitor's IP address and browser, as with any embedded video or map. The viewer sets no cookies and has no visitor counters. The 3D file goes from your site to the visitor's browser and is not sent to us.

Pages without a 3D model load nothing from there. In the editor the viewer loads for its preview.

* Terms: https://fasetka.com/terms
* Privacy: https://fasetka.com/embed#privacy

== Frequently Asked Questions ==

= My file is on another site or a CDN =

The visitor's browser reads it only if that server allows it with the header `Access-Control-Allow-Origin`. A file in your own media library needs nothing.

= The upload says "Sorry, you are not allowed to upload this file type" =

On a network of sites (multisite) the network administrator adds the extension under Settings, "Upload file types".

= An OBJ came without colours =

Its .mtl file and pictures must have the same names and lie in the same folder. The media library puts files into folders by month and renames repeated names, so a single GLB file is easier.

== Changelog ==

= 1.0.3 =
* AR on a phone: visitors put the model in their room through the camera.

= 1.0.2 =
* A transparent view: the page shows through.

= 1.0.1 =
* Choose the planes of the grid: X, Y, Z.

= 1.0.0 =
* First version.
