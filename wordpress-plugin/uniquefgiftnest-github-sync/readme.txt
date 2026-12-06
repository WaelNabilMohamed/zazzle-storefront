=== UniqueGiftNest GitHub Sync ===
Contributors: uniquefgiftnest
Tags: backup, github, elementor, sync
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later

Creates versioned JSON snapshots of selected WordPress content and settings in a configured GitHub repository branch.

== Included in v0.1.0 ==
* Pages, posts and public custom post types (including the theme's product post type).
* Elementor page data and page settings metadata.
* Public terms and taxonomies.
* WordPress navigation menu structure and menu location assignments.
* Selected site options, theme modifications and sidebar widget assignments.
* Attachment metadata and media URLs.

== Not yet included ==
* Binary media files. Attachment metadata/URLs are recorded, but the image/file bytes are not copied in this version.
* Automated restore/import. Restore tooling must be completed and tested before deleting existing site content.
* All plugin-specific settings. Only an explicit safe allowlist of core options is exported.

== Setup ==
1. Install and activate the plugin.
2. Open Tools > GitHub Sync.
3. Enter owner, repository, branch and snapshot path.
4. Add a fine-grained GitHub token restricted to the target repository with Contents: Read and write.
5. Save settings and click Backup Now.
6. Confirm the resulting commit and JSON file in the configured branch.

Automatic sync is debounced and runs through WP-Cron after content/menu/term changes. On low-traffic sites WP-Cron may run late; a reliable server cron can be configured later.

== Security ==
The GitHub token is stored in the WordPress options table and is not exported. Never grant this plugin access to unrelated repositories. Snapshots exclude user passwords, API secrets and private messages. Use a private GitHub repository.

== Important ==
This is an initial snapshot writer, not a complete disaster-recovery system. Do not delete site content or rely on this as the only backup until binary media backup and a verified restore process are implemented.
