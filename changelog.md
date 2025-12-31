# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-12-22

### Added
- Initial release of List Post Tags Shortcode
- `[list_post_tags]` shortcode with multiple display formats (ul, inline, comma)
- Flexible sorting options (by name, count, slug, term_group)
- Optional post count display with `show_count` attribute
- Tag exclusion capability via `exclude` attribute
- Smart transient caching system with automatic invalidation
- Custom CSS class support via `class` attribute
- Hide empty tags option with `hide_empty` attribute
- Cache control with configurable duration
- Admin review notice system (appears after 2 days)
- Full internationalization (i18n) support
- Comprehensive documentation and usage examples
- Security features: proper output escaping and input sanitization
- Performance optimization: transient caching with automatic clearing on tag changes

### Security
- All output properly escaped using `esc_html()`, `esc_url()`, and `esc_attr()`
- Input sanitization using `sanitize_text_field()` and `intval()`
- Nonce verification for admin notice actions
- Permission checks using `current_user_can('manage_options')`

### Performance
- Transient caching reduces database queries
- Cache automatically invalidated on tag create/edit/delete
- Configurable cache duration (default 1 hour)
- Option to disable caching when needed

---

## Future Plans

### [1.1.0] - Planned
- Custom taxonomy support
- More display format options
- Tag filtering by minimum post count
- AJAX-based tag filtering

### [1.2.0] - Planned
- Gutenberg block version
- Visual customization options in admin
- Tag cloud style display option

---

## Links

- [Plugin Homepage](https://wordpress.andremoura.com)
- [WordPress.org Plugin Page](https://wordpress.org/plugins/list-post-tags-shortcode/)
- [Support Forum](https://wordpress.org/support/plugin/list-post-tags-shortcode/)
- [GitHub Repository](#) (if applicable)
