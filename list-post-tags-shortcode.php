<?php
/**
 * Plugin Name: List Post Tags Shortcode
 * Plugin URI: https://wordpress.andremoura.com
 * Description: Shortcode [list_post_tags] to list all post tags on the site with options for format, sorting, exclusion, and caching.
 * Version: 1.0.1
 * Author: Andre Moura
 * Author URI: https://www.andremoura.com/
 * License: GPLv2 or later
 * Requires PHP: 7.4
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: list-post-tags-shortcode
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Load plugin text domain for translations
 */
function wlpt_load_textdomain() {
    load_plugin_textdomain( 'list-post-tags-shortcode', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'wlpt_load_textdomain' );

/**
 * Main shortcode function
 */
function wlpt_list_post_tags_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'format'     => 'ul',
            'orderby'    => 'name',
            'order'      => 'ASC',
            'show_count' => 'false',
            'exclude'    => '',
            'hide_empty' => 'true',
            'cache'      => '3600',
            'class'      => '',
        ),
        $atts,
        'list_post_tags'
    );

    // Sanitize attributes
    $format     = sanitize_text_field( $atts['format'] );
    $orderby    = sanitize_text_field( $atts['orderby'] );
    $order      = strtoupper( sanitize_text_field( $atts['order'] ) );
    $show_count = filter_var( $atts['show_count'], FILTER_VALIDATE_BOOLEAN );
    $hide_empty = filter_var( $atts['hide_empty'], FILTER_VALIDATE_BOOLEAN );
    $cache_time = intval( $atts['cache'] );
    $class      = sanitize_html_class( $atts['class'] );
    
    // Process exclude parameter
    $exclude = array();
    if ( ! empty( $atts['exclude'] ) ) {
        $exclude = array_map( 'intval', explode( ',', $atts['exclude'] ) );
    }

    // Generate cache key
    $cache_key = 'wlpt_tags_' . md5( serialize( $atts ) );

    // Try to get cached result
    if ( $cache_time > 0 ) {
        $cached = get_transient( $cache_key );
        if ( false !== $cached ) {
            return $cached;
        }
    }

    // Get tags
    $args = array(
        'taxonomy'   => 'post_tag',
        'orderby'    => $orderby,
        'order'      => $order,
        'hide_empty' => $hide_empty,
        'exclude'    => $exclude,
    );

    $tags = get_terms( $args );

    if ( is_wp_error( $tags ) || empty( $tags ) ) {
        return '';
    }

    // Build output
    $output = '';
    $container_class = 'wlpt-tags' . ( $class ? ' ' . esc_attr( $class ) : '' );

    switch ( $format ) {
        case 'inline':
            $output .= '<div class="' . esc_attr( $container_class ) . '">';
            $tag_links = array();
            foreach ( $tags as $tag ) {
                $tag_link = '<a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a>';
                if ( $show_count ) {
                    $tag_link .= ' <span class="wlpt-count">(' . esc_html( $tag->count ) . ')</span>';
                }
                $tag_links[] = $tag_link;
            }
            $output .= implode( ' ', $tag_links );
            $output .= '</div>';
            break;

        case 'comma':
            $output .= '<div class="' . esc_attr( $container_class ) . '">';
            $tag_links = array();
            foreach ( $tags as $tag ) {
                $tag_link = '<a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a>';
                if ( $show_count ) {
                    $tag_link .= ' <span class="wlpt-count">(' . esc_html( $tag->count ) . ')</span>';
                }
                $tag_links[] = $tag_link;
            }
            $output .= implode( ', ', $tag_links );
            $output .= '</div>';
            break;

        case 'ul':
        default:
            $output .= '<ul class="' . esc_attr( $container_class ) . '">';
            foreach ( $tags as $tag ) {
                $output .= '<li>';
                $output .= '<a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a>';
                if ( $show_count ) {
                    $output .= ' <span class="wlpt-count">(' . esc_html( $tag->count ) . ')</span>';
                }
                $output .= '</li>';
            }
            $output .= '</ul>';
            break;
    }

    // Cache the result
    if ( $cache_time > 0 ) {
        set_transient( $cache_key, $output, $cache_time );
    }

    return $output;
}
add_shortcode( 'list_post_tags', 'wlpt_list_post_tags_shortcode' );

/**
 * Clear cache when tags are modified
 */
function wlpt_clear_cache() {
    global $wpdb;
    $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_wlpt_tags_%' OR option_name LIKE '_transient_timeout_wlpt_tags_%'" );
}
add_action( 'create_post_tag', 'wlpt_clear_cache' );
add_action( 'edited_post_tag', 'wlpt_clear_cache' );
add_action( 'delete_post_tag', 'wlpt_clear_cache' );

/**
 * Admin Settings Class
 */
class WLPT_Admin_Settings {
    
    private static function get_developer_plugins() {
        return array(
            array(
                'name'        => 'List Post Tags Shortcode',
                'slug'        => 'list-post-tags-shortcode',
                'description' => 'Display all post tags on your site using a simple shortcode with customizable format, sorting, and caching options.',
                'current'     => true,
            ),
            array(
                'name'        => 'Easy Bulk Date Editor',
                'slug'        => 'easy-bulk-date-editor',
                'description' => 'Easy Bulk Date Editor is a lightweight WordPress admin plugin that allows editors and administrators to bulk edit post publication dates with precision and control.',
                'current'     => false,
            ),
            array(
                'name'        => 'Easy XML Sitemap',
                'slug'        => 'easy-xml-sitemap',
                'description' => 'Easy XML Sitemap is a lightweight and extensible XML sitemap plugin for WordPress.',
                'current'     => false,
            ),
        );
    }
    
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }
    
    public function add_admin_menu() {
        add_management_page(
            __( 'List Post Tags', 'list-post-tags-shortcode' ),
            __( 'List Post Tags', 'list-post-tags-shortcode' ),
            'manage_options',
            'list-post-tags-settings',
            array( $this, 'render_settings_page' )
        );
    }
    
    public function enqueue_admin_assets( $hook ) {
        if ( 'tools_page_list-post-tags-settings' !== $hook ) {
            return;
        }
        
        wp_enqueue_style(
            'wlpt-admin-style',
            plugin_dir_url( __FILE__ ) . 'assets/admin-style.css',
            array(),
            '1.0.1'
        );
        
        $custom_css = "
            .wlpt-admin-wrap { max-width: 1200px; margin: 20px 0; }
            .wlpt-admin-wrap h1 { margin-bottom: 20px; }
            .wlpt-tabs { margin: 20px 0 0 0; padding: 0; border-bottom: 1px solid #ccc; list-style: none; }
            .wlpt-tabs li { display: inline-block; margin: 0 5px -1px 0; }
            .wlpt-tabs a { display: block; padding: 10px 20px; text-decoration: none; color: #555; border: 1px solid transparent; border-bottom: none; background: #f1f1f1; transition: all 0.2s; }
            .wlpt-tabs a:hover { background: #e8e8e8; }
            .wlpt-tabs a.active { background: #fff; color: #000; border-color: #ccc; border-bottom-color: #fff; font-weight: 600; }
            .wlpt-tab-content { display: none; padding: 30px; background: #fff; border: 1px solid #ccc; border-top: none; }
            .wlpt-tab-content.active { display: block; }
            .wlpt-attribute-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .wlpt-attribute-table th, .wlpt-attribute-table td { padding: 12px; text-align: left; border: 1px solid #ddd; }
            .wlpt-attribute-table th { background: #f5f5f5; font-weight: 600; }
            .wlpt-attribute-table code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-size: 0.9em; }
            .wlpt-example-box { background: #f9f9f9; border-left: 4px solid #2271b1; padding: 15px 20px; margin: 15px 0; }
            .wlpt-example-box h4 { margin-top: 0; color: #2271b1; }
            .wlpt-example-box code { display: block; background: #fff; padding: 10px; border: 1px solid #ddd; border-radius: 3px; margin: 10px 0; word-wrap: break-word; }
            .wlpt-plugin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin: 20px 0; }
            .wlpt-plugin-card { background: #fff; border: 1px solid #ddd; border-radius: 4px; padding: 20px; transition: all 0.3s; }
            .wlpt-plugin-card:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-color: #2271b1; }
            .wlpt-plugin-card h3 { margin: 0 0 10px 0; font-size: 18px; }
            .wlpt-plugin-card h3 a { text-decoration: none; color: #2271b1; }
            .wlpt-plugin-card h3 a:hover { text-decoration: underline; }
            .wlpt-plugin-card p { margin: 0; color: #666; line-height: 1.6; }
            .wlpt-plugin-card.current { border-color: #00a32a; background: #f0f6f0; }
            .wlpt-plugin-card.current h3::after { content: 'Current Plugin'; display: inline-block; margin-left: 10px; padding: 2px 8px; background: #00a32a; color: #fff; font-size: 11px; font-weight: normal; border-radius: 3px; vertical-align: middle; }
            .wlpt-info-box { background: #e7f5fe; border-left: 4px solid #2271b1; padding: 15px 20px; margin: 20px 0; }
            .wlpt-info-box p { margin: 0; }
        ";
        
        wp_add_inline_style( 'wlpt-admin-style', $custom_css );
        
        wp_enqueue_script(
            'wlpt-admin-script',
            plugin_dir_url( __FILE__ ) . 'assets/admin-script.js',
            array(),
            '1.0.1',
            true
        );
        
        $inline_js = "
            function wlptSwitchTab(event, tabId) {
                event.preventDefault();
                var contents = document.querySelectorAll('.wlpt-tab-content');
                contents.forEach(function(content) { content.classList.remove('active'); });
                var tabs = document.querySelectorAll('.wlpt-tabs a');
                tabs.forEach(function(tab) { tab.classList.remove('active'); });
                document.getElementById(tabId).classList.add('active');
                event.target.classList.add('active');
            }
        ";
        
        wp_add_inline_script( 'wlpt-admin-script', $inline_js );
    }
    
    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap wlpt-admin-wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            
            <ul class="wlpt-tabs">
                <li>
                    <a href="#usage" class="active" onclick="wlptSwitchTab(event, 'usage')">
                        <?php esc_html_e( 'Usage & Documentation', 'list-post-tags-shortcode' ); ?>
                    </a>
                </li>
                <li>
                    <a href="#plugins" onclick="wlptSwitchTab(event, 'plugins')">
                        <?php esc_html_e( 'Our Plugins', 'list-post-tags-shortcode' ); ?>
                    </a>
                </li>
            </ul>
            
            <div id="usage" class="wlpt-tab-content active">
                <h2><?php esc_html_e( 'How to Use the Shortcode', 'list-post-tags-shortcode' ); ?></h2>
                
                <div class="wlpt-info-box">
                    <p>
                        <strong><?php esc_html_e( 'Basic Usage:', 'list-post-tags-shortcode' ); ?></strong>
                        <?php esc_html_e( 'Simply add the shortcode to any page, post, or widget where you want to display your tags.', 'list-post-tags-shortcode' ); ?>
                    </p>
                </div>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Basic Shortcode', 'list-post-tags-shortcode' ); ?></h4>
                    <code>[list_post_tags]</code>
                </div>
                
                <h3><?php esc_html_e( 'Advanced Examples', 'list-post-tags-shortcode' ); ?></h3>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Inline list with post counts, sorted by popularity', 'list-post-tags-shortcode' ); ?></h4>
                    <code>[list_post_tags format="inline" show_count="true" orderby="count" order="DESC"]</code>
                </div>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Comma-separated with custom class', 'list-post-tags-shortcode' ); ?></h4>
                    <code>[list_post_tags format="comma" class="my-custom-tags"]</code>
                </div>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Exclude specific tags and disable caching', 'list-post-tags-shortcode' ); ?></h4>
                    <code>[list_post_tags exclude="1,5,12" cache="0"]</code>
                </div>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Show all tags including empty ones', 'list-post-tags-shortcode' ); ?></h4>
                    <code>[list_post_tags hide_empty="false"]</code>
                </div>
                
                <h3><?php esc_html_e( 'Available Attributes', 'list-post-tags-shortcode' ); ?></h3>
                
                <table class="wlpt-attribute-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Attribute', 'list-post-tags-shortcode' ); ?></th>
                            <th><?php esc_html_e( 'Values', 'list-post-tags-shortcode' ); ?></th>
                            <th><?php esc_html_e( 'Default', 'list-post-tags-shortcode' ); ?></th>
                            <th><?php esc_html_e( 'Description', 'list-post-tags-shortcode' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>format</code></td>
                            <td><code>ul</code>, <code>inline</code>, <code>comma</code></td>
                            <td><code>ul</code></td>
                            <td><?php esc_html_e( 'Display format', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>orderby</code></td>
                            <td><code>name</code>, <code>count</code>, <code>slug</code>, <code>term_group</code></td>
                            <td><code>name</code></td>
                            <td><?php esc_html_e( 'Sort criteria', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>order</code></td>
                            <td><code>ASC</code>, <code>DESC</code></td>
                            <td><code>ASC</code></td>
                            <td><?php esc_html_e( 'Sort direction', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>show_count</code></td>
                            <td><code>true</code>, <code>false</code></td>
                            <td><code>false</code></td>
                            <td><?php esc_html_e( 'Display post count', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>exclude</code></td>
                            <td><?php esc_html_e( 'Comma-separated IDs', 'list-post-tags-shortcode' ); ?></td>
                            <td>-</td>
                            <td><?php esc_html_e( 'Tags to exclude', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>hide_empty</code></td>
                            <td><code>true</code>, <code>false</code></td>
                            <td><code>true</code></td>
                            <td><?php esc_html_e( 'Hide tags with no posts', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>cache</code></td>
                            <td><?php esc_html_e( 'Number (seconds)', 'list-post-tags-shortcode' ); ?></td>
                            <td><code>3600</code></td>
                            <td><?php esc_html_e( 'Cache duration (0 to disable)', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                        <tr>
                            <td><code>class</code></td>
                            <td><?php esc_html_e( 'String', 'list-post-tags-shortcode' ); ?></td>
                            <td>-</td>
                            <td><?php esc_html_e( 'Custom CSS class', 'list-post-tags-shortcode' ); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <h3><?php esc_html_e( 'Styling Your Tags', 'list-post-tags-shortcode' ); ?></h3>
                
                <p><?php esc_html_e( 'The plugin outputs semantic HTML with CSS classes for easy styling. Add this to your theme\'s CSS or use the Customizer:', 'list-post-tags-shortcode' ); ?></p>
                
                <div class="wlpt-example-box">
                    <h4><?php esc_html_e( 'Example CSS', 'list-post-tags-shortcode' ); ?></h4>
                    <code>/* Container */
.wlpt-tags { font-size: 14px; line-height: 1.6; }

/* Links */
.wlpt-tags a { color: #0073aa; text-decoration: none; padding: 4px 8px; }
.wlpt-tags a:hover { color: #005177; text-decoration: underline; }

/* Post count */
.wlpt-count { color: #999; font-size: 0.9em; }

/* Unordered list format */
.wlpt-tags li { margin-bottom: 8px; }</code>
                </div>
            </div>
            
            <div id="plugins" class="wlpt-tab-content">
                <h2><?php esc_html_e( 'More Plugins by Andre Moura', 'list-post-tags-shortcode' ); ?></h2>
                
                <p><?php esc_html_e( 'Check out our other WordPress plugins designed to enhance your website:', 'list-post-tags-shortcode' ); ?></p>
                
                <div class="wlpt-plugin-grid">
                    <?php
                    $plugins = self::get_developer_plugins();
                    foreach ( $plugins as $plugin ) {
                        $plugin_url = sprintf( 'https://wordpress.org/plugins/%s/', esc_attr( $plugin['slug'] ) );
                        $is_current = isset( $plugin['current'] ) && $plugin['current'];
                        $card_class = $is_current ? 'wlpt-plugin-card current' : 'wlpt-plugin-card';
                        ?>
                        <div class="<?php echo esc_attr( $card_class ); ?>">
                            <h3>
                                <a href="<?php echo esc_url( $plugin_url ); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php echo esc_html( $plugin['name'] ); ?>
                                </a>
                            </h3>
                            <p><?php echo esc_html( $plugin['description'] ); ?></p>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                
                <div class="wlpt-info-box" style="margin-top: 30px;">
                    <p>
                        <strong><?php esc_html_e( 'Want to stay updated?', 'list-post-tags-shortcode' ); ?></strong><br>
                        <?php
                        printf(
                            esc_html__( 'Visit %s for more WordPress resources and updates.', 'list-post-tags-shortcode' ),
                            '<a href="https://wordpress.andremoura.com" target="_blank" rel="noopener noreferrer">wordpress.andremoura.com</a>'
                        );
                        ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
}

new WLPT_Admin_Settings();
