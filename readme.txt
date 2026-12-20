=== List Post Tags Shortcode ===
Contributors: andremoura
Donate link: https://ko-fi.com/andremouradev
Tags: tags, shortcode, list tags, post tags, taxonomy
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display all post tags on your site using a simple shortcode with customizable format, sorting, and caching options.

== Description ==

List Post Tags Shortcode provides a simple way to display all post tags on your WordPress site using the `[list_post_tags]` shortcode.

**Key Features:**

* **Multiple display formats**: unordered list (ul), inline, or comma-separated
* **Flexible sorting**: sort tags by name, count, slug, or term group, ascending or descending
* **Post count**: optionally display the number of posts for each tag
* **Exclude tags**: exclude tags by ID
* **Smart caching**: built-in transient caching, cleared automatically when tags or tag counts change
* **Custom CSS classes**: add your own class for styling
* **Hide empty tags**: show or hide tags with no posts

**Basic usage:**

`[list_post_tags]`

**Advanced examples:**

Inline tags with post counts, sorted by popularity:
`[list_post_tags format="inline" show_count="true" orderby="count" order="DESC"]`

Unordered list without caching and with a custom class:
`[list_post_tags format="ul" cache="0" class="my-custom-class"]`

Exclude specific tags (IDs 1 and 5):
`[list_post_tags exclude="1,5"]`

**Perfect for:** tag cloud pages, sidebar widgets, footer tag lists and taxonomy overview pages.

== Installation ==

**Automatic installation:**

1. Log in to your WordPress admin panel
2. Go to Plugins → Add New
3. Search for "List Post Tags Shortcode"
4. Click "Install Now" and then "Activate"

**Manual installation:**

1. Download the plugin ZIP file
2. Go to Plugins → Add New → Upload Plugin
3. Choose the ZIP file and click "Install Now"
4. Activate the plugin

**Usage:**

1. Edit a page or post
2. Add the shortcode `[list_post_tags]` where you want the tag list to appear
3. Customize it with attributes if needed (see the FAQ or Tools → List Post Tags)
4. Publish or update

== Frequently Asked Questions ==

= What shortcode attributes are available? =

* **format**: `ul` (default), `inline`, or `comma`
* **orderby**: `name` (default), `count`, `slug`, or `term_group`
* **order**: `ASC` (default) or `DESC`
* **show_count**: `true` or `false` (default)
* **exclude**: comma-separated tag IDs to exclude, e.g. `1,5,12`
* **hide_empty**: `true` (default) or `false`
* **cache**: cache time in seconds, default `3600`; use `0` to disable
* **class**: additional CSS class for the container

= How do I style the tag list? =

The output uses these CSS classes: `.wlpt-tags` (container), `.wlpt-count` (post count), plus any class set through the `class` attribute. Example:

`.wlpt-tags a { color: #0073aa; }`

= Does this plugin use caching? =

Yes. The rendered list is stored in a transient (1 hour by default). The cache is invalidated automatically when tags are created, edited or deleted, and when the number of posts of a tag changes. Use `cache="0"` to disable it.

= Can I exclude certain tags? =

Yes: `[list_post_tags exclude="1,5,12"]`. To find a tag ID, go to Posts → Tags, hover over a tag and look at the `tag_ID` value in the link.

= Does it work with custom taxonomies? =

No. Only the default `post_tag` taxonomy is supported.

= Can I use it in a widget? =

Yes, with the Shortcode block, or in any widget area that supports shortcodes.

= How do I translate this plugin? =

Translations are provided through translate.wordpress.org. You can contribute at https://translate.wordpress.org/projects/wp-plugins/list-post-tags-shortcode/.

== Changelog ==

= 1.0.2 =
* Fix: removed references to missing admin asset files; admin CSS/JS now ship as real files and load only on the plugin page
* Fix: invalid tag links (WP_Error) no longer cause a fatal error on PHP 8
* Improvement: shortcode attributes `format`, `orderby` and `order` are now whitelisted
* Improvement: cache is now invalidated by a version key (works with external object caches) instead of direct database queries, and also when tag post counts change
* Improvement: cache key now takes the site locale into account
* Improvement: admin tabs are keyboard accessible; strings in the admin page are fully translatable
* Added `uninstall.php` to remove cached data on uninstall
* Removed `load_plugin_textdomain()` (not needed since WordPress 4.6) and invalid placeholder translation files
* Requires WordPress 6.0+; tested up to WordPress 7.2

= 1.0.1 =
* Maintenance release

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.2 =
Compatibility with WordPress 7.2, more robust caching and sanitization, and fixes for missing admin assets.

== Privacy ==

This plugin does not collect, store, or transmit any personal data. It stores a single option (`wlpt_cache_version`) and temporary cached tag lists (transients) in your database; both are removed when the plugin is uninstalled.
