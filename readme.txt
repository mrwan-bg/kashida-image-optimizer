=== Kashida Image Optimizer ===
Contributors: mrwanbg
Tags: image optimization, webp, avif, images, performance
Requires at least: 5.5
Requires PHP: 8.0
Tested up to: 7.2
Stable tag: 5.1.36
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight WordPress image optimization with WebP and AVIF, while preserving original JPG, JPEG and PNG files.

== Description ==

Kashida Image Optimizer creates optimized WebP and AVIF versions of supported images while preserving original JPG, JPEG and PNG files. Image processing runs locally on the WordPress server.

== Key Features ==

* Automatic optimization for eligible new uploads.
* WebP and AVIF generation when supported by the server.
* Independent WebP and AVIF quality settings and quality presets.
* Smart PNG handling for transparency and graphics.
* Smart Content Detection with separate quality settings for photos and graphics.
* Batch conversion and regeneration for existing Media Library images.
* Resumable batch processing using the available saved checkpoint.
* Server-block guidance for HTTP 403 and temporary request failures.
* Media Library optimization status and per-image actions.
* Optimization statistics and eligible orphan-file cleanup.
* Optional uninstall cleanup for generated WebP/AVIF derivatives. Original images are preserved.
* Arabic translation resources and a POT template.

== Requirements ==

* WordPress 5.5 or later.
* PHP 8.0 or later.
* Compatible Imagick and/or GD image-processing capabilities.
* AVIF output requires compatible server-side image-processing support.

== Compatibility Verification ==

Version 5.1.36 was tested in WordPress Playground with WordPress 7.2-RC2 and PHP 8.6.0-dev. WordPress Plugin Check completed with no errors.

WordPress 7.2-RC2 is a release candidate; this records the tested environment and does not claim verification against a later final release.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/kashida-image-optimizer` directory, or install the ZIP through Plugins > Add New Plugin > Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Open Kashida Image Optimizer settings and configure the available options.

== Privacy ==

Image processing is performed locally on the WordPress server. The plugin does not require an external image optimization service.

== Changelog ==

= 5.1.36 =
* Verified in WordPress Playground with WordPress 7.2-RC2 and PHP 8.6.0-dev.
* Passed WordPress Plugin Check with no errors.
* Minimum requirements remain WordPress 5.5 and PHP 8.0.

= 5.1.35 =
* Added Arabic translations for additional administration interface strings, batch-processing notices, and Help content.
* Added the default translation template.
* Expanded Help guidance for workflows, server compatibility, interrupted batches, and troubleshooting.

== Upgrade Notice ==

= 5.1.36 =
Compatibility verification and documentation updates. Minimum WordPress and PHP requirements are unchanged.
