## USAGE

1. **Installation**

   * Create the folder: `wp-content/plugins/wp-list-post-tags`
   * Save this file as: `wp-list-post-tags-shortcode.php`
   * Activate the plugin in **Plugins → Installed Plugins**

2. **Basic Shortcode**

   * `[list_post_tags]`

3. **Examples with Attributes**

   * Inline list, shows post count, and orders by count:
     `[list_post_tags format="inline" show_count="true" orderby="count" order="DESC"]`

   * List as `<ul>` without cache and with a custom class:
     `[list_post_tags format="ul" cache="0" class="my-class"]`

   * Exclude tags by IDs (1 and 5):
     `[list_post_tags exclude="1,5"]`

## Available Attributes

* **format**: `'ul'` (default), `'inline'`, or `'comma'`
* **orderby**: `'name'` (default), `'count'`, `'slug'`, `'term_group'`
* **order**: `'ASC'` (default) or `'DESC'`
* **show_count**: `'true'` or `'false'` (default)
* **exclude**: Comma-separated list of tag IDs to exclude
* **hide_empty**: `'true'` (default) or `'false'`
* **cache**: Time in seconds for transient cache (default `3600`). Set to `0` to disable caching.
* **class**: Extra CSS class to apply to the container

## Technical Notes

* The plugin uses transients to speed up rendering; cache is automatically cleared whenever tags are created, edited, or deleted.
* Output is properly escaped (`esc_html` / `esc_url`) for XSS security.
* Works with the default `post_tag` taxonomy.

**License:** GPLv2 or later
