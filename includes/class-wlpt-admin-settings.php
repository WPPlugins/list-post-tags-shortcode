<?php
/**
 * Admin settings (documentation) page.
 *
 * @package List_Post_Tags_Shortcode
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Tools > List Post Tags documentation page.
 */
class WLPT_Admin_Settings {

	/**
	 * Other plugins by the same developer.
	 *
	 * @return array[]
	 */
	private static function get_developer_plugins() {
		return array(
			array(
				'name'        => 'List Post Tags Shortcode',
				'slug'        => 'list-post-tags-shortcode',
				'description' => __( 'Display all post tags on your site using a simple shortcode with customizable format, sorting, and caching options.', 'list-post-tags-shortcode' ),
				'current'     => true,
			),
			array(
				'name'        => 'Easy Bulk Date Editor',
				'slug'        => 'easy-bulk-date-editor',
				'description' => __( 'A lightweight admin plugin that allows editors and administrators to bulk edit post publication dates with precision and control.', 'list-post-tags-shortcode' ),
				'current'     => false,
			),
			array(
				'name'        => 'Easy XML Sitemap',
				'slug'        => 'easy-xml-sitemap',
				'description' => __( 'A lightweight and extensible XML sitemap plugin for WordPress.', 'list-post-tags-shortcode' ),
				'current'     => false,
			),
		);
	}

	/**
	 * Hook into WordPress.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Add the page under Tools.
	 */
	public function add_admin_menu() {
		add_management_page(
			__( 'List Post Tags', 'list-post-tags-shortcode' ),
			__( 'List Post Tags', 'list-post-tags-shortcode' ),
			'manage_options',
			'list-post-tags-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Load CSS/JS only on this plugin's page.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( 'tools_page_list-post-tags-settings' !== $hook ) {
			return;
		}

		$base_url = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/';

		wp_enqueue_style( 'wlpt-admin-style', $base_url . 'admin-style.css', array(), WLPT_VERSION );
		wp_enqueue_script( 'wlpt-admin-script', $base_url . 'admin-script.js', array(), WLPT_VERSION, true );
	}

	/**
	 * Render a shortcode example box.
	 *
	 * @param string $title Translated title.
	 * @param string $code  Shortcode or CSS sample (plain text).
	 */
	private function render_example( $title, $code ) {
		?>
		<div class="wlpt-example-box">
			<h4><?php echo esc_html( $title ); ?></h4>
			<code><?php echo esc_html( $code ); ?></code>
		</div>
		<?php
	}

	/**
	 * Render the page.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$css_example = "/* Container */\n.wlpt-tags { font-size: 14px; line-height: 1.6; }\n\n/* Links */\n.wlpt-tags a { color: #0073aa; text-decoration: none; padding: 4px 8px; }\n.wlpt-tags a:hover { color: #005177; text-decoration: underline; }\n\n/* Post count */\n.wlpt-count { color: #999; font-size: 0.9em; }\n\n/* Unordered list format */\n.wlpt-tags li { margin-bottom: 8px; }";
		?>
		<div class="wrap wlpt-admin-wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="wlpt-tabs" role="tablist">
				<a href="#usage" id="wlpt-tab-usage" class="wlpt-tab active" role="tab" aria-selected="true" aria-controls="usage" data-target="usage">
					<?php esc_html_e( 'Usage & Documentation', 'list-post-tags-shortcode' ); ?>
				</a>
				<a href="#plugins" id="wlpt-tab-plugins" class="wlpt-tab" role="tab" aria-selected="false" aria-controls="plugins" data-target="plugins">
					<?php esc_html_e( 'Our Plugins', 'list-post-tags-shortcode' ); ?>
				</a>
			</div>

			<div id="usage" class="wlpt-tab-content active" role="tabpanel" aria-labelledby="wlpt-tab-usage">
				<h2><?php esc_html_e( 'How to Use the Shortcode', 'list-post-tags-shortcode' ); ?></h2>

				<div class="wlpt-info-box">
					<p>
						<strong><?php esc_html_e( 'Basic Usage:', 'list-post-tags-shortcode' ); ?></strong>
						<?php esc_html_e( 'Simply add the shortcode to any page, post, or widget where you want to display your tags.', 'list-post-tags-shortcode' ); ?>
					</p>
				</div>

				<?php $this->render_example( __( 'Basic Shortcode', 'list-post-tags-shortcode' ), '[list_post_tags]' ); ?>

				<h3><?php esc_html_e( 'Advanced Examples', 'list-post-tags-shortcode' ); ?></h3>

				<?php
				$this->render_example( __( 'Inline list with post counts, sorted by popularity', 'list-post-tags-shortcode' ), '[list_post_tags format="inline" show_count="true" orderby="count" order="DESC"]' );
				$this->render_example( __( 'Comma-separated with custom class', 'list-post-tags-shortcode' ), '[list_post_tags format="comma" class="my-custom-tags"]' );
				$this->render_example( __( 'Exclude specific tags and disable caching', 'list-post-tags-shortcode' ), '[list_post_tags exclude="1,5,12" cache="0"]' );
				$this->render_example( __( 'Show all tags including empty ones', 'list-post-tags-shortcode' ), '[list_post_tags hide_empty="false"]' );
				?>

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

				<p><?php esc_html_e( "The plugin outputs semantic HTML with CSS classes for easy styling. Add this to your theme's CSS or use the Customizer:", 'list-post-tags-shortcode' ); ?></p>

				<?php $this->render_example( __( 'Example CSS', 'list-post-tags-shortcode' ), $css_example ); ?>
			</div>

			<div id="plugins" class="wlpt-tab-content" role="tabpanel" aria-labelledby="wlpt-tab-plugins">
				<h2><?php esc_html_e( 'More Plugins by Andre Moura', 'list-post-tags-shortcode' ); ?></h2>

				<p><?php esc_html_e( 'Check out other WordPress plugins by the same developer:', 'list-post-tags-shortcode' ); ?></p>

				<div class="wlpt-plugin-grid">
					<?php foreach ( self::get_developer_plugins() as $plugin ) : ?>
						<?php
						$plugin_url = 'https://wordpress.org/plugins/' . rawurlencode( $plugin['slug'] ) . '/';
						$card_class = ! empty( $plugin['current'] ) ? 'wlpt-plugin-card current' : 'wlpt-plugin-card';
						?>
						<div class="<?php echo esc_attr( $card_class ); ?>">
							<h3>
								<a href="<?php echo esc_url( $plugin_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $plugin['name'] ); ?>
								</a>
								<?php if ( ! empty( $plugin['current'] ) ) : ?>
									<span class="wlpt-badge"><?php esc_html_e( 'Current Plugin', 'list-post-tags-shortcode' ); ?></span>
								<?php endif; ?>
							</h3>
							<p><?php echo esc_html( $plugin['description'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="wlpt-info-box wlpt-info-box--spaced">
					<p>
						<?php
						printf(
							/* translators: %s: link to the developer's website. */
							esc_html__( 'Visit %s for more WordPress resources and updates.', 'list-post-tags-shortcode' ),
							'<a href="' . esc_url( 'https://wordpress.andremoura.com' ) . '" target="_blank" rel="noopener noreferrer">wordpress.andremoura.com</a>'
						);
						?>
					</p>
				</div>
			</div>
		</div>
		<?php
	}
}
